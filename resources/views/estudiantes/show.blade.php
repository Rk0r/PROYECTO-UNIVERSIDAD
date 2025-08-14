@extends('layouts.app')

@section('title', 'Detalle del Estudiante')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Estudiante: {{ $estudiante->nombre }} {{ $estudiante->apellido }}</h2>
        <div class="flex space-x-2">
            <a href="{{ route('estudiantes.edit', $estudiante->id_estudiante) }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Editar
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <h3 class="text-lg font-medium mb-2">Información Personal</h3>
            <p><span class="font-semibold">C.I.:</span> {{ $estudiante->ci }}</p>
            <p><span class="font-semibold">Fecha Nacimiento:</span> {{ $estudiante->fecha_nacimiento->format('d/m/Y') }}</p>
            <p><span class="font-semibold">Edad:</span> {{ $estudiante->fecha_nacimiento->age }} años</p>
        </div>

        <div>
            <h3 class="text-lg font-medium mb-2">Información Académica</h3>
            <p><span class="font-semibold">Carrera:</span> 
                <a href="{{ route('carreras.show', $estudiante->id_carrera) }}" 
                   class="text-blue-500 hover:text-blue-700">
                    {{ $estudiante->carrera->nombre }}
                </a>
            </p>
        </div>
    </div>

    <div class="mb-6">
        <h3 class="text-lg font-medium mb-2">Materias Inscritas</h3>
        @if($estudiante->materias->isEmpty())
            <p class="text-gray-500">No hay materias inscritas.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Materia</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semestre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Inscripción</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($estudiante->materias as $materia)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('materias.show', $materia->id_materia) }}" 
                                   class="text-blue-500 hover:text-blue-700">
                                    {{ $materia->nombre }}
                                </a>
                            </td>
                            <<td class="px-6 py-4 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($materia->pivot->fecha_inscripcion)->format('d/m/Y') }}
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