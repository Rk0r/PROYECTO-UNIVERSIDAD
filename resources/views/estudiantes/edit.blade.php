@extends('layouts.app')

@section('title', 'Editar Estudiante')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Editar Estudiante: {{ $estudiante->nombre }} {{ $estudiante->apellido }}</h2>
        
        <div class="flex items-center space-x-2">
            <span class="text-sm font-medium {{ $estudiante->inscripciones_count > 0 ? 'text-green-600' : 'text-gray-500' }}">
                {{ $estudiante->inscripciones_count }} materia(s) inscrita(s)
            </span>
        </div>
    </div>
    
    <form action="{{ route('estudiantes.update', $estudiante->id_estudiante) }}" method="POST" id="estudianteForm">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="nombre" class="block text-gray-700 font-medium mb-2">Nombre *</label>
                <input type="text" id="nombre" name="nombre" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required maxlength="100" value="{{ old('nombre', $estudiante->nombre) }}">
                @error('nombre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="apellido" class="block text-gray-700 font-medium mb-2">Apellido *</label>
                <input type="text" id="apellido" name="apellido" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required maxlength="100" value="{{ old('apellido', $estudiante->apellido) }}">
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
                       required maxlength="20" value="{{ old('ci', $estudiante->ci) }}">
                <p id="ciError" class="text-red-500 text-sm mt-1 hidden">Este CI ya está registrado</p>
                @error('ci')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="fecha_nacimiento" class="block text-gray-700 font-medium mb-2">Fecha Nacimiento *</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" 
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required value="{{ old('fecha_nacimiento', $estudiante->fecha_nacimiento->format('Y-m-d')) }}">
                @error('fecha_nacimiento')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="mb-6">
            <label for="id_carrera" class="block text-gray-700 font-medium mb-2">Carrera *</label>
            <select id="id_carrera" name="id_carrera" 
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                <option value="">Seleccione una carrera</option>
                @foreach($carreras as $carrera)
                    <option value="{{ $carrera->id_carrera }}" 
                        {{ old('id_carrera', $estudiante->id_carrera) == $carrera->id_carrera ? 'selected' : '' }}>
                        {{ $carrera->nombre }}
                    </option>
                @endforeach
            </select>
            @error('id_carrera')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="border-t pt-4 mb-6">
            <h3 class="text-lg font-medium mb-3">Materias Inscritas</h3>
            
            @if($estudiante->materias->isEmpty())
                <p class="text-gray-500">No tiene materias inscritas</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Materia</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semestre</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Inscripción</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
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
                                <td class="px-6 py-4 whitespace-nowrap">  {{ $materia->semestre }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                {{ $materia->pivot->fecha_inscripcion ? \Carbon\Carbon::parse($materia->pivot->fecha_inscripcion)->format('d/m/Y') : 'Sin fecha' }}
                                            </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form action="{{ route('inscripciones.destroy', ['inscripcion' => $materia->pivot->id_inscripcion]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700" 
                                                onclick="return confirm('¿Eliminar esta inscripción?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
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
        
        <div class="flex justify-end space-x-2">
            <a href="{{ route('estudiantes.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Cancelar
            </a>
            <button type="submit" id="submitBtn"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Actualizar Estudiante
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
    const estudianteId = {{ $estudiante->id_estudiante }};
    
    if (ci.length > 0) {
        fetch(`/api/verificar-ci-estudiante?ci=${ci}&exclude=${estudianteId}`)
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