@extends('layouts.app')

@section('title', 'Detalle de Inscripción')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Inscripción #{{ $inscripcion->id_inscripcion }}</h2>
        <div class="flex space-x-2">
            <form action="{{ route('inscripciones.destroy', $inscripcion) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200" 
                        onclick="return confirm('¿Eliminar esta inscripción?')">
                    Eliminar
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <h3 class="text-lg font-medium mb-2">Estudiante</h3>
            <p>
                <a href="{{ route('estudiantes.show', $inscripcion->id_estudiante) }}" 
                   class="text-blue-500 hover:text-blue-700">
                    {{ $inscripcion->estudiante->nombre }} {{ $inscripcion->estudiante->apellido }}
                </a>
            </p>
            <p><span class="font-semibold">Carrera:</span> {{ $inscripcion->estudiante->carrera->nombre }}</p>
        </div>

        <div>
            <h3 class="text-lg font-medium mb-2">Materia</h3>
            <p>
                <a href="{{ route('materias.show', $inscripcion->id_materia) }}" 
                   class="text-blue-500 hover:text-blue-700">
                    {{ $inscripcion->materia->nombre }}
                </a>
            </p>
            <p><span class="font-semibold">Semestre:</span> {{ $inscripcion->materia->semestre }}</p>
        </div>
    </div>

    <div class="mb-4">
        <p><span class="font-semibold">Fecha de Inscripción:</span> {{ $inscripcion->fecha_inscripcion->format('d/m/Y') }}</p>
    </div>
</div>
@endsection