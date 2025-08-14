@extends('layouts.app')

@section('title', 'Lista de Inscripciones')


@section('content')
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="p-4 flex flex-col md:flex-row justify-between items-center border-b">
        <h2 class="text-2xl font-semibold mb-4 md:mb-0">Inscripciones</h2>
        
        <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2 w-full md:w-auto">
            <a href="{{ route('inscripciones.create') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200 text-center">
                Nueva Inscripción
            </a>
            
            <form method="GET" action="{{ route('inscripciones.index') }}" class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2 w-full">
                <select name="estudiante" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-auto">
                    <option value="">Todos los estudiantes</option>
                    @foreach($estudiantes as $est)
                        <option value="{{ $est->id_estudiante }}" {{ request('estudiante') == $est->id_estudiante ? 'selected' : '' }}>
                            {{ $est->nombre }} {{ $est->apellido }}
                        </option>
                    @endforeach
                </select>
                
                <select name="materia" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-auto">
                    <option value="">Todas las materias</option>
                    @foreach($materias as $mat)
                        <option value="{{ $mat->id_materia }}" {{ request('materia') == $mat->id_materia ? 'selected' : '' }}>
                            {{ $mat->nombre }} ({{ $mat->carrera->nombre }})
                        </option>
                    @endforeach
                </select>
                
                <input type="date" name="fecha" placeholder="Fecha" 
                       value="{{ request('fecha') }}"
                       class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-auto">
                
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    Filtrar
                </button>
                
                @if(request()->has('estudiante') || request()->has('materia') || request()->has('fecha'))
                    <a href="{{ route('inscripciones.index') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200 text-center">
                        Limpiar
                    </a>
                @endif
            </form>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Estudiante
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Materia
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Carrera
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Fecha Inscripción
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($inscripciones as $inscripcion)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 font-medium">
                                    {{ substr($inscripcion->estudiante->nombre, 0, 1) }}{{ substr($inscripcion->estudiante->apellido, 0, 1) }}
                                </span>
                            </div>
                            <div class="ml-4">
                                <div class="font-medium text-gray-900">
                                    <a href="{{ route('estudiantes.show', $inscripcion->estudiante->id_estudiante) }}" 
                                       class="text-blue-500 hover:text-blue-700">
                                        {{ $inscripcion->estudiante->apellido }}, {{ $inscripcion->estudiante->nombre }}
                                    </a>
                                </div>
                                <div class="text-gray-500 text-sm">{{ $inscripcion->estudiante->ci }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('materias.show', $inscripcion->materia->id_materia) }}" 
                           class="text-blue-500 hover:text-blue-700">
                            {{ $inscripcion->materia->nombre }}
                        </a>
                        <div class="text-gray-500 text-sm">Semestre {{ $inscripcion->materia->semestre }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $inscripcion->materia->carrera->nombre }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $inscripcion->fecha_inscripcion->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('inscripciones.show', $inscripcion->id_inscripcion) }}" 
                               class="text-yellow-500 hover:text-yellow-700">ver detalles
                            </a>
                            <a href="{{ route('inscripciones.qr', $inscripcion->id_inscripcion) }}"
                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg transition duration-200">
                                QR
                            </a>
                            <form action="{{ route('inscripciones.destroy', $inscripcion) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700" 
                                        onclick="return confirm('¿Eliminar esta inscripción?')" title="Eliminar">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        No se encontraron inscripciones
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t">
        {{ $inscripciones->appends(request()->query())->links() }}
    </div>
</div>
@endsection