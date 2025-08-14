@extends('layouts.app')

@section('title', 'Crear Aula')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-semibold mb-4">Registrar Nueva Aula</h2>
    
    <form action="{{ route('aulas.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="codigo" class="block text-gray-700 font-medium mb-2">Código</label>
                <input type="text" id="codigo" name="codigo" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required maxlength="10">
                @error('codigo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="capacidad" class="block text-gray-700 font-medium mb-2">Capacidad</label>
                <input type="number" id="capacidad" name="capacidad" min="1"
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
                @error('capacidad')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Guardar Aula
            </button>
        </div>
    </form>
</div>
@endsection