@extends('layouts.app')

@section('title', 'Detalle de Materia')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Materia: {{ $materia->nombre }}</h2>
        <div class="flex space-x-2">
            <a href="{{ route('materias.edit', $materia->id_materia) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Editar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <h3 class="text-lg font-medium mb-2">Información Básica</h3>
            <p><span class="font-semibold">Descripción:</span> {{ $materia->descripcion ?? 'No especificado' }}</p>
            <p><span class="font-semibold">Carrera:</span> 
                <a href="{{ route('carreras.show', $materia->id_carrera) }}" 
                   class="text-blue-500 hover:text-blue-700">
                    {{ $materia->carrera->nombre }}
                </a>
            </p>
            <p><span class="font-semibold">Semestre:</span> {{ $materia->semestre }}</p>
        </div>

        <div>
            <h3 class="text-lg font-medium mb-2">Docentes</h3>
            @if($materia->docentes->isEmpty())
                <p class="text-gray-500">No hay docentes asignados.</p>
            @else
                <ul class="divide-y divide-gray-200">
                    @foreach($materia->docentes as $docente)
                    <li class="py-2">
                        <a href="{{ route('docentes.show', $docente->id_docente) }}" 
                           class="text-blue-500 hover:text-blue-700">
                            {{ $docente->nombre }} {{ $docente->apellido }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="mb-6">
        <h3 class="text-lg font-medium mb-2">Horarios</h3>
        @if($materia->horarios->isEmpty())
            <p class="text-gray-500">No hay horarios asignados.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Día</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horario</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aula</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($materia->horarios as $horario)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $horario->dia_semana }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $horario->hora_inicio }} - {{ $horario->hora_fin }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('aulas.show', $horario->id_aula) }}" 
                                   class="text-blue-500 hover:text-blue-700">
                                    {{ $horario->aula->codigo }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('horarios.edit', $horario->id_horario) }}" 
                                   class="text-green-500 hover:text-green-700 mr-2">Editar</a>
                                <form action="{{ route('horarios.destroy', $horario->id_horario) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700" 
                                            onclick="return confirm('¿Eliminar este horario?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mb-6">
        <h3 class="text-lg font-medium mb-2">Estudiantes Inscritos</h3>
        @if($materia->estudiantes->isEmpty())
            <p class="text-gray-500">No hay estudiantes inscritos.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estudiante</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Carrera</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Inscripción</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($materia->estudiantes as $estudiante)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('estudiantes.show', $estudiante->id_estudiante) }}" 
                                   class="text-blue-500 hover:text-blue-700">
                                    {{ $estudiante->nombre }} {{ $estudiante->apellido }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $estudiante->carrera->nombre }}</td>
                           
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection