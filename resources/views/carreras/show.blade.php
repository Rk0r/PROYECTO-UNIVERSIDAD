@extends('layouts.app')

@section('title', 'Detalle de Carrera')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Carrera: {{ $carrera->nombre }}</h2>
        <div class="flex space-x-2">
            <a href="{{ route('carreras.edit', $carrera->id_carrera) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Editar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <h3 class="text-lg font-medium mb-2">Estudiantes Inscritos</h3>
            @if($carrera->estudiantes->isEmpty())
                <p class="text-gray-500">No hay estudiantes inscritos en esta carrera.</p>
            @else
                <ul class="divide-y divide-gray-200">
                    @foreach($carrera->estudiantes as $estudiante)
                    <li class="py-2">
                        <a href="{{ route('estudiantes.show', $estudiante->id_estudiante) }}" 
                           class="text-blue-500 hover:text-blue-700">
                            {{ $estudiante->nombre }} {{ $estudiante->apellido }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <h3 class="text-lg font-medium mb-2">Materias</h3>
            @if($carrera->materias->isEmpty())
                <p class="text-gray-500">No hay materias registradas para esta carrera.</p>
            @else
                <ul class="divide-y divide-gray-200">
                    @foreach($carrera->materias as $materia)
                    <li class="py-2">
                        <a href="{{ route('materias.show', $materia->id_materia) }}" 
                           class="text-blue-500 hover:text-blue-700">
                            {{ $materia->nombre }} (Semestre {{ $materia->semestre }})
                        </a>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection