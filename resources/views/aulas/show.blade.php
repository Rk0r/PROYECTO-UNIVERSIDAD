@extends('layouts.app')

@section('title', 'Detalle del Aula')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Aula: {{ $aula->codigo }}</h2>
        <div class="flex space-x-2">
            <a href="{{ route('aulas.edit', $aula->id_aula) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Editar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <h3 class="text-lg font-medium mb-2">Información Básica</h3>
            <p><span class="font-semibold">Código:</span> {{ $aula->codigo }}</p>
            <p><span class="font-semibold">Capacidad:</span> {{ $aula->capacidad }} alumnos</p>
        </div>
    </div>

    <div class="mb-6">
        <h3 class="text-lg font-medium mb-2">Horarios Asignados</h3>
        @if($aula->horarios->isEmpty())
            <p class="text-gray-500">No hay horarios asignados a este aula.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Materia</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Día</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Docente</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($aula->horarios as $horario)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('materias.show', $horario->materia->id_materia) }}" 
                                   class="text-blue-500 hover:text-blue-700">
                                    {{ $horario->materia->nombre }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $horario->dia_semana }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $horario->hora_inicio }} - {{ $horario->hora_fin }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @foreach($horario->materia->docentes as $docente)
                                    <a href="{{ route('docentes.show', $docente->id_docente) }}" 
                                       class="text-blue-500 hover:text-blue-700 block">
                                        {{ $docente->nombre }} {{ $docente->apellido }}
                                    </a>
                                @endforeach
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection