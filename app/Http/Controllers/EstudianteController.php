<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Carrera;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    // En EstudianteController.php
public function index()
{
    $query = Estudiante::query()
        ->with(['carrera'])
        ->withCount(['materias', 'inscripciones'])
        ->orderBy(request('sort', 'apellido'), request('direction', 'asc'));

    // Búsqueda
    if ($search = request('search')) {
        $query->where(function($q) use ($search) {
            $q->where('nombre', 'like', "%{$search}%")
              ->orWhere('apellido', 'like', "%{$search}%")
              ->orWhere('ci', 'like', "%{$search}%")
              ->orWhereHas('carrera', function($q) use ($search) {
                  $q->where('nombre', 'like', "%{$search}%");
              });
        });
    }

    // Filtro por carrera
    if ($carrera = request('carrera')) {
        $query->where('id_carrera', $carrera);
    }

    $estudiantes = $query->paginate(10);
    $carreras = Carrera::orderBy('nombre')->get();

    return view('estudiantes.index', compact('estudiantes', 'carreras'));
}

    public function create()
    {
        $carreras = Carrera::orderBy('nombre')->get();
        return view('estudiantes.create', compact('carreras'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nombre' => 'required|string|max:100',
        'apellido' => 'required|string|max:100',
        'ci' => 'required|string|max:20|unique:estudiantes,ci',
        'fecha_nacimiento' => 'required|date',
        'id_carrera' => 'required|exists:carreras,id_carrera'
    ]);

    Estudiante::create($validated);

    return redirect()->route('estudiantes.index')
        ->with('success', 'Estudiante creado exitosamente');
}

    public function show(Estudiante $estudiante)
    {
        return view('estudiantes.show', compact('estudiante'));
    }

    public function edit(Estudiante $estudiante)
    {
        $carreras = Carrera::orderBy('nombre')->get();
        return view('estudiantes.edit', compact('estudiante', 'carreras'));
    }

    public function update(Request $request, Estudiante $estudiante)
{
    $validated = $request->validate([
        'nombre' => 'required|string|max:100',
        'apellido' => 'required|string|max:100',
        'ci' => 'required|string|max:20|unique:estudiantes,ci,'.$estudiante->id_estudiante.',id_estudiante',
        'fecha_nacimiento' => 'required|date',
        'id_carrera' => 'required|exists:carreras,id_carrera'
    ]);

    $estudiante->update($validated);

    return redirect()->route('estudiantes.index')
        ->with('success', 'Estudiante actualizado exitosamente');
}

    public function destroy(Estudiante $estudiante)
    {
        if($estudiante->inscripciones()->exists()) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar el estudiante porque tiene inscripciones registradas');
        }

        $estudiante->delete();

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante eliminado exitosamente');
    }
    public function qr($id)
{
    $estudiante = Estudiante::findOrFail($id);
    $texto = "ID: {$estudiante->id_estudiante}\nNombre: {$estudiante->nombre} {$estudiante->apellido}\nCI: {$estudiante->ci}\nCarrera: {$estudiante->carrera->nombre}";
    return view('estudiantes.qr', compact('estudiante', 'texto'));
}
}