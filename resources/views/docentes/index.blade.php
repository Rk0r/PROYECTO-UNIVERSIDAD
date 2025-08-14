@extends('layouts.app')

@section('title', 'Lista de Docentes')
@section('breadcrumbs', '')

@section('content')
<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="p-4 flex justify-between items-center border-b">
        <h2 class="text-2xl font-semibold">Docentes</h2>
        <a href="{{ route('docentes.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
            Nuevo Docente
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">C.I.</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profesión</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($docentes as $docente)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $docente->nombre }} {{ $docente->apellido }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $docente->ci }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $docente->profesion }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('docentes.show', $docente->id_docente) }}" 
                           class="text-blue-500 hover:text-blue-700 mr-3">Ver</a>
                        <a href="{{ route('docentes.edit', $docente->id_docente) }}" 
                           class="text-green-500 hover:text-green-700 mr-3">Editar</a>
                           <a href="{{ route('docentes.qr', $docente->id_docente) }}"
                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg transition duration-200">
                                    QR
                                </a>
                        <form action="{{ route('docentes.destroy', $docente->id_docente) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" 
                                    onclick="return confirm('¿Está seguro de eliminar este docente?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
   
</div>
@endsection