@extends('layouts.app')

@section('title', 'Lista de Carreras')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold">Lista de Carreras</h2>
        <a href="{{ route('carreras.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
            Crear Carrera
        </a>
    </div>

    <!-- Barra de búsqueda y ordenamiento -->
    <form method="GET" action="{{ route('carreras.index') }}" class="mb-4">
        <div class="flex flex-col md:flex-row gap-4">
            <input type="text" name="search" placeholder="Buscar por nombre..." 
                   value="{{ request('search') }}"
                   class="flex-grow px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            
            <select name="sort" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="nombre" {{ request('sort') == 'nombre' ? 'selected' : '' }}>Ordenar por nombre</option>
                <option value="estudiantes_count" {{ request('sort') == 'estudiantes_count' ? 'selected' : '' }}>Ordenar por estudiantes</option>
                <option value="materias_count" {{ request('sort') == 'materias_count' ? 'selected' : '' }}>Ordenar por materias</option>
            </select>
            
            <select name="direction" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Descendente</option>
            </select>
            
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                Aplicar
            </button>
        </div>
    </form>

    <!-- Tabla de carreras -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estudiantes</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Materias</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($carreras as $carrera)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('carreras.show', $carrera->id_carrera) }}" class="text-blue-500 hover:text-blue-700">
                            {{ $carrera->nombre }}
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $carrera->estudiantes_count }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $carrera->materias_count }}</td>
                    <td class="px-6 py-4 whitespace-nowrap flex space-x-2">
                        <a href="{{ route('carreras.edit', $carrera->id_carrera) }}" 
                           class="text-yellow-500 hover:text-yellow-700">Editar</a>
                        <a href="{{ route('carreras.qr', $carrera->id_carrera) }}"
                            class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg transition duration-200">
                                QR
                            </a>
                        <form action="{{ route('carreras.destroy', $carrera->id_carrera) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">No se encontraron carreras</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    <div class="mt-4">
        {{ $carreras->links() }}
    </div>
</div>
@endsection