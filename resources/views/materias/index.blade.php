@extends('layouts.app')

@section('title', 'Lista de Materias')
@section('breadcrumbs', '')

@section('content')
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="p-4 flex flex-col md:flex-row justify-between items-center border-b">
        <h2 class="text-2xl font-semibold mb-4 md:mb-0">Materias</h2>
        
        <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2 w-full md:w-auto">
            <a href="{{ route('materias.create') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200 text-center">
                Nueva Materia
            </a>
            
            <form method="GET" action="{{ route('materias.index') }}" class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2 w-full">
                <input type="text" name="search" placeholder="Buscar por nombre o descripción" 
                       value="{{ request('search') }}"
                       class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
                
                <select name="carrera" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-auto">
                    <option value="">Todas las carreras</option>
                    @foreach($carreras as $carrera)
                        <option value="{{ $carrera->id_carrera }}" {{ request('carrera') == $carrera->id_carrera ? 'selected' : '' }}>
                            {{ $carrera->nombre }}
                        </option>
                    @endforeach
                </select>
                
                <select name="semestre" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-auto">
                    <option value="">Todos los semestres</option>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ request('semestre') == $i ? 'selected' : '' }}>
                            Semestre {{ $i }}
                        </option>
                    @endfor
                </select>
                
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    Filtrar
                </button>
                
                @if(request()->has('search') || request()->has('carrera') || request()->has('semestre'))
                    <a href="{{ route('materias.index') }}" 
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
                        <a href="{{ route('materias.index', ['sort' => 'nombre', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', ...request()->except('sort', 'direction')]) }}">
                            Nombre
                            @if(request('sort') == 'nombre')
                                @if(request('direction') == 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Carrera
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Semestre
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Docentes
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Estudiantes
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($materias as $materia)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-medium text-gray-900">
                            <a href="{{ route('materias.show', $materia->id_materia) }}" class="text-blue-500 hover:text-blue-700">
                                {{ $materia->nombre }}
                            </a>
                        </div>
                        <div class="text-gray-500 text-sm line-clamp-1">{{ $materia->descripcion }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $materia->carrera->nombre }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                            {{ $materia->semestre }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                              {{ $materia->docentes_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $materia->docentes_count }} docente(s)
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                              {{ $materia->estudiantes_count > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $materia->estudiantes_count }} estudiante(s)
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('materias.show', $materia->id_materia) }}" 
                               class="text-yellow-500 hover:text-yellow-700">ver detalles
                            </a>
                            <a href="{{ route('materias.edit', $materia->id_materia) }}" 
                               
                                 class="text-yellow-500 hover:text-yellow-700">Editar
                            </a>
                            <a href="{{ route('materias.qr', $materia->id_materia) }}"
                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg transition duration-200">
                                    QR
                                </a>
                            <form action="{{ route('materias.destroy', $materia->id_materia) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700" 
                                        onclick="return confirm('¿Eliminar esta materia? También se eliminarán sus horarios e inscripciones')" title="Eliminar">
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
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        No se encontraron materias
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t">
        {{ $materias->appends(request()->query())->links() }}
    </div>
</div>
@endsection