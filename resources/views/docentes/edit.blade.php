@extends('layouts.app')

@section('title', 'Editar Docente')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-semibold mb-4">Editar Docente: {{ $docente->nombre }} {{ $docente->apellido }}</h2>
    
    <form action="{{ route('docentes.update', $docente->id_docente) }}" method="POST" id="docenteForm">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="nombre" class="block text-gray-700 font-medium mb-2">Nombre *</label>
                <input type="text" id="nombre" name="nombre" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required maxlength="100" value="{{ old('nombre', $docente->nombre) }}">
                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="apellido" class="block text-gray-700 font-medium mb-2">Apellido *</label>
                <input type="text" id="apellido" name="apellido" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required maxlength="100" value="{{ old('apellido', $docente->apellido) }}">
                @error('apellido')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="ci" class="block text-gray-700 font-medium mb-2">C.I. *</label>
                <input type="text" id="ci" name="ci" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required maxlength="20" value="{{ old('ci', $docente->ci) }}">
                <p id="ciError" class="text-red-500 text-sm mt-1 hidden">Este CI ya está registrado</p>
                @error('ci')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="profesion" class="block text-gray-700 font-medium mb-2">Profesión/Especialidad</label>
                <input type="text" id="profesion" name="profesion" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       maxlength="100" value="{{ old('profesion', $docente->profesion) }}">
                @error('profesion')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="mb-6">
            <h3 class="text-lg font-medium mb-2">Materias Asignadas</h3>
            @if($docente->materias->isEmpty())
                <p class="text-gray-500">No tiene materias asignadas</p>
            @else
                <ul class="divide-y divide-gray-200">
                    @foreach($docente->materias as $materia)
                    <li class="py-2">
                        {{ $materia->nombre }} ({{ $materia->carrera->nombre }})
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
        
        <div class="flex justify-end space-x-2">
            <a href="{{ route('docentes.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Cancelar
            </a>
            <button type="submit" id="submitBtn"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Actualizar Docente
            </button>
        </div>
    </form>
</div>

<script>
// Validación de CI único en tiempo real (excluyendo el actual)
document.getElementById('ci').addEventListener('blur', function() {
    const ci = this.value;
    const ciError = document.getElementById('ciError');
    const submitBtn = document.getElementById('submitBtn');
    const docenteId = {{ $docente->id_docente }};
    
    if (ci.length > 0) {
        fetch(`/api/verificar-ci-docente?ci=${ci}&exclude=${docenteId}`)
            .then(response => response.json())
            .then(data => {
                if (data.existe) {
                    ciError.classList.remove('hidden');
                    submitBtn.disabled = true;
                    submitBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                    submitBtn.classList.add('bg-gray-400', 'cursor-not-allowed');
                } else {
                    ciError.classList.add('hidden');
                    submitBtn.disabled = false;
                    submitBtn.classList.add('bg-blue-500', 'hover:bg-blue-600');
                    submitBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
                }
            });
    }
});
</script>
@endsection