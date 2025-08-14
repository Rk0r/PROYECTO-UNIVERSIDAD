@extends('layouts.app')

@section('title', 'Detalle del Docente')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Docente: {{ $docente->nombre }} {{ $docente->apellido }}</h2>
        <div class="flex space-x-2">
            <a href="{{ route('docentes.edit', $docente->id_docente) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Editar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <h3 class="text-lg font-medium mb-2">Información Personal</h3>
            <p><span class="font-semibold">C.I.:</span> {{ $docente->ci }}</p>
            <p><span class="font-semibold">Profesión:</span> {{ $docente->profesion ?? 'No especificado' }}</p>
        </div>
    </div>

    <div class="mb-6">
        <h3 class="text-lg font-medium mb-2">Materias que imparte</h3>
        @if($docente->materias->isEmpty())
            <p class="text-gray-500">No hay materias asignadas.</p>
        @else
            <ul class="divide-y divide-gray-200">
                @foreach($docente->materias as $materia)
                <li class="py-2">
                    <a href="{{ route('materias.show', $materia->id_materia) }}" 
                       class="text-blue-500 hover:text-blue-700">
                        {{ $materia->nombre }} ({{ $materia->carrera->nombre }})
                    </a>
                </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection