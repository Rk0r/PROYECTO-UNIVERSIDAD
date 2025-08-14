@extends('layouts.app')

@section('title', 'Lista de Estudiantes')


@section('content')
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="p-4 flex flex-col md:flex-row justify-between items-center border-b">
        <h2 class="text-2xl font-semibold mb-4 md:mb-0">Estudiantes</h2>
        
        <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2 w-full md:w-auto">
            <a href="{{ route('estudiantes.create') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200 text-center">
                Nuevo Estudiante
            </a>
            
            <form method="GET" action="{{ route('estudiantes.index') }}" class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2 w-full">
                <input type="text" name="search" placeholder="Buscar por nombre, CI o carrera" 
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
                
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    Buscar
                </button>
                
                @if(request()->has('search') || request()->has('carrera'))
                    <a href="{{ route('estudiantes.index') }}" 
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
                        <a href="{{ route('estudiantes.index', ['sort' => 'apellido', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', ...request()->except('sort', 'direction')]) }}">
                            Nombre Completo
                            @if(request('sort') == 'apellido')
                                @if(request('direction') == 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        C.I.
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <a href="{{ route('estudiantes.index', ['sort' => 'carrera.nombre', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', ...request()->except('sort', 'direction')]) }}">
                            Carrera
                            @if(request('sort') == 'carrera.nombre')
                                @if(request('direction') == 'asc')
                                    ↑
                                @else
                                    ↓
                                @endif
                            @endif
                        </a>
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Materias Inscritas
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Acciones
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($estudiantes as $estudiante)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 font-medium">{{ substr($estudiante->nombre, 0, 1) }}{{ substr($estudiante->apellido, 0, 1) }}</span>
                            </div>
                            <div class="ml-4">
                                <div class="font-medium text-gray-900">{{ $estudiante->apellido }}, {{ $estudiante->nombre }}</div>
                                <div class="text-gray-500 text-sm">{{ $estudiante->fecha_nacimiento->age }} años</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $estudiante->ci }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($estudiante->carrera)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                {{ $estudiante->carrera->nombre }}
                            </span>
                        @else
                            <span class="text-gray-500">No asignada</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                              {{ $estudiante->materias_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $estudiante->materias_count }} materia(s)
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('estudiantes.show', $estudiante->id_estudiante) }}" 
                               class="text-yellow-500 hover:text-yellow-700">ver detalles 
                                
                               
                            </a>
                            <a href="{{ route('estudiantes.edit', $estudiante->id_estudiante) }}" 
                               class="text-yellow-500 hover:text-yellow-700">Editar
                            </a>
                            <a href="{{ route('estudiantes.qr', $estudiante->id_estudiante) }}"
                               class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg transition duration-200">
                                QR
                            </a>
                            <form action="{{ route('estudiantes.destroy', $estudiante->id_estudiante) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700" 
                                        onclick="return confirm('¿Eliminar este estudiante?')" title="Eliminar">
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
                        No se encontraron estudiantes
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t">
        {{ $estudiantes->appends(request()->query())->links() }}
    </div>
</div>
@endsection