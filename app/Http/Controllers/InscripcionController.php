<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Estudiante;
use App\Models\Materia;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class InscripcionController extends Controller
{
    public function index()
{
    $inscripciones = Inscripcion::with(['estudiante', 'materia'])->paginate(10);
    $estudiantes = Estudiante::orderBy('apellido')->get();
    $materias = Materia::orderBy('nombre')->get();

    return view('inscripciones.index', compact('inscripciones', 'estudiantes', 'materias'));
}

    public function create()
    {
        $estudiantes = Estudiante::orderBy('apellido')->get();
        $materias = Materia::orderBy('nombre')->get();
        
        return view('inscripciones.create', compact('estudiantes', 'materias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        'id_estudiante' => 'required|exists:estudiantes,id_estudiante',
        'id_materia' => 'required|exists:materias,id_materia',
        'fecha_inscripcion' => 'sometimes|date'
    ]);

        // Verificar que el estudiante no esté ya inscrito en la materia
        $existeInscripcion = Inscripcion::where('id_estudiante', $validated['id_estudiante'])
            ->where('id_materia', $validated['id_materia'])
            ->exists();
            
        if($existeInscripcion) {
            return redirect()->back()
                ->with('error', 'El estudiante ya está inscrito en esta materia');
        }

        // Crear la inscripción con fecha actual si no se especifica
        $inscripcionData = [
            'id_estudiante' => $validated['id_estudiante'],
            'id_materia' => $validated['id_materia'],
            'fecha_inscripcion' => $validated['fecha_inscripcion'] ?? now()->toDateString()
        ];

        Inscripcion::create($inscripcionData);

        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción creada exitosamente');
    }

    public function show(Inscripcion $inscripcion)
    {
        $inscripcion->load(['estudiante.carrera', 'materia']);
        return view('inscripciones.show', compact('inscripcion'));
    }

    public function destroy(Inscripcion $inscripcion)
    {
        $inscripcion->delete();

        return redirect()->route('inscripciones.index')
            ->with('success', 'Inscripción eliminada exitosamente');
    }
    public function qr($id)
{
    $inscripcion = Inscripcion::with(['estudiante', 'materia'])->findOrFail($id);
    $texto = "ID: {$inscripcion->id_inscripcion}\nEstudiante: {$inscripcion->estudiante->nombre} {$inscripcion->estudiante->apellido}\nCI: {$inscripcion->estudiante->ci}\nMateria: {$inscripcion->materia->nombre}\nSemestre: {$inscripcion->materia->semestre}\nFecha: " . ($inscripcion->fecha_inscripcion ? \Carbon\Carbon::parse($inscripcion->fecha_inscripcion)->format('d/m/Y') : 'Sin fecha');
    return view('inscripciones.qr', compact('inscripcion', 'texto'));
}
}