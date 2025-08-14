@extends('layouts.app')

@section('title', 'Crear Carrera')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-semibold mb-4">Crear Nueva Carrera</h2>
    
    <form action="{{ route('carreras.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label for="nombre" class="block text-gray-700 font-medium mb-2">Nombre</label>
            <input type="text" id="nombre" name="nombre" 
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required maxlength="100">
            @error('nombre')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-end">
            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Guardar Carrera
            </button>
        </div>
    </form>
</div>
@endsection