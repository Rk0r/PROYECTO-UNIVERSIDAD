<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use App\Models\Carrera;
use App\Models\Docente;
use App\Models\Aula;
use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MateriaController extends Controller
{
    public function index()
{
    $query = Materia::query()
        ->with(['carrera'])
        ->withCount(['docentes', 'estudiantes'])
        ->orderBy(request('sort', 'nombre'), request('direction', 'asc'));

    // Búsqueda
    if ($search = request('search')) {
        $query->where(function($q) use ($search) {
            $q->where('nombre', 'like', "%{$search}%")
              ->orWhere('descripcion', 'like', "%{$search}%");
        });
    }

    // Filtros
    if ($carrera = request('carrera')) {
        $query->where('id_carrera', $carrera);
    }

    if ($semestre = request('semestre')) {
        $query->where('semestre', $semestre);
    }

    $materias = $query->paginate(10);
    $carreras = Carrera::orderBy('nombre')->get();

    return view('materias.index', compact('materias', 'carreras'));
}

    public function create()
    {
        $carreras = Carrera::orderBy('nombre')->get();
        $docentes = Docente::orderBy('apellido')->get();
        $aulas = Aula::orderBy('codigo')->get();
        $diasSemana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        
        return view('materias.create', compact('carreras', 'docentes', 'aulas', 'diasSemana'));
    }

    public function store(Request $request)
    {
        
            $validated = $request->validate([
        'nombre' => 'required|string|max:100',
        'descripcion' => 'nullable|string',
        'id_carrera' => 'required|exists:carreras,id_carrera',
        'semestre' => 'required|integer|min:1|max:10',
        'docentes' => 'required|array',
        'docentes.*' => 'exists:docentes,id_docente',
        'dia_semana' => 'required|string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
        'id_aula' => 'required|exists:aulas,id_aula',
        'hora_inicio' => 'required|date_format:H:i',
        'hora_fin' => 'required|date_format:H:i|after:hora_inicio'
        ]);

        DB::transaction(function () use ($validated) {
            // Crear la materia
            $materia = Materia::create([
                'nombre' => $validated['nombre'],
                'descripcion' => $validated['descripcion'],
                'id_carrera' => $validated['id_carrera'],
                'semestre' => $validated['semestre']
            ]);

            // Asignar docentes (relación muchos a muchos)
            $materia->docentes()->sync($validated['docentes']);

            // Crear horario
            Horario::create([
                'id_materia' => $materia->id_materia,
                'id_aula' => $validated['id_aula'],
                'dia_semana' => $validated['dia_semana'],
                'hora_inicio' => $validated['hora_inicio'],
                'hora_fin' => $validated['hora_fin']
            ]);
        });

        return redirect()->route('materias.index')
            ->with('success', 'Materia creada exitosamente');
    }

    public function show(Materia $materia)
    {
        $materia->load(['carrera', 'docentes', 'horarios.aula']);
        return view('materias.show', compact('materia'));
    }

   public function edit(Materia $materia)
{
    $materia->load(['docentes', 'horarios.aula']);
    $carreras = Carrera::orderBy('nombre')->get();
    $docentes = Docente::orderBy('apellido')->get();
    $aulas = Aula::orderBy('codigo')->get();
    $diasSemana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
    
    return view('materias.edit', compact('materia', 'carreras', 'docentes', 'aulas', 'diasSemana'));
}
    public function update(Request $request, Materia $materia)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'id_carrera' => 'required|exists:carrera,id_carrera',
            'semestre' => 'required|integer|min:1|max:10',
            'docentes' => 'required|array',
            'docentes.*' => 'exists:docente,id_docente',
            'dia_semana' => 'required|string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
            'id_aula' => 'required|exists:aula,id_aula',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio'
        ]);

        DB::transaction(function () use ($validated, $materia) {
            // Actualizar la materia
            $materia->update([
                'nombre' => $validated['nombre'],
                'descripcion' => $validated['descripcion'],
                'id_carrera' => $validated['id_carrera'],
                'semestre' => $validated['semestre']
            ]);

            // Actualizar docentes
            $materia->docentes()->sync($validated['docentes']);

            // Actualizar horario (asumimos una materia tiene un solo horario)
            if($materia->horarios->isNotEmpty()) {
                $materia->horarios()->first()->update([
                    'id_aula' => $validated['id_aula'],
                    'dia_semana' => $validated['dia_semana'],
                    'hora_inicio' => $validated['hora_inicio'],
                    'hora_fin' => $validated['hora_fin']
                ]);
            }
        });

        return redirect()->route('materias.index')
            ->with('success', 'Materia actualizada exitosamente');
    }

    public function destroy(Materia $materia)
    {
        if($materia->inscripciones()->exists()) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar la materia porque tiene estudiantes inscritos');
        }

        DB::transaction(function () use ($materia) {
            // Eliminar relaciones primero
            $materia->docentes()->detach();
            $materia->horarios()->delete();
            
            // Luego eliminar la materia
            $materia->delete();
        });

        return redirect()->route('materias.index')
            ->with('success', 'Materia eliminada exitosamente');
    }
   public function qr($id)
{
    $materia = Materia::findOrFail($id);
    $docente = $materia->docente ? "{$materia->docente->nombre} {$materia->docente->apellido}" : "Sin docente";
    $aula = $materia->aula ? $materia->aula->nombre : "Sin aula";
    $texto = "ID: {$materia->id_materia}\nNombre: {$materia->nombre}\nSemestre: {$materia->semestre}\nDocente: {$docente}\nAula: {$aula}";
    return view('materias.qr', compact('materia', 'texto'));
}
}