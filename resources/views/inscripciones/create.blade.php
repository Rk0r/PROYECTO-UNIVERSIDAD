@extends('layouts.app')

@section('title', 'Crear Inscripción')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-semibold mb-4">Nueva Inscripción</h2>
    
    <form action="{{ route('inscripciones.store') }}" method="POST" id="inscripcionForm">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="id_estudiante" class="block text-gray-700 font-medium mb-2">Estudiante *</label>
                <select id="id_estudiante" name="id_estudiante" 
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    <option value="">Seleccione un estudiante</option>
                    @foreach($estudiantes as $estudiante)
                        <option value="{{ $estudiante->id_estudiante }}" {{ old('id_estudiante') == $estudiante->id_estudiante ? 'selected' : '' }}>
                            {{ $estudiante->apellido }}, {{ $estudiante->nombre }} ({{ $estudiante->ci }})
                        </option>
                    @endforeach
                </select>
                @error('id_estudiante')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="id_materia" class="block text-gray-700 font-medium mb-2">Materia *</label>
                <select id="id_materia" name="id_materia" 
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    <option value="">Seleccione una materia</option>
                    @foreach($materias as $materia)
                        <option value="{{ $materia->id_materia }}" {{ old('id_materia') == $materia->id_materia ? 'selected' : '' }}>
                            {{ $materia->nombre }} ({{ $materia->carrera->nombre }} - Sem. {{ $materia->semestre }})
                        </option>
                    @endforeach
                </select>
                @error('id_materia')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="mb-4">
            <label for="fecha_inscripcion" class="block text-gray-700 font-medium mb-2">Fecha de Inscripción</label>
            <input type="date" id="fecha_inscripcion" name="fecha_inscripcion" 
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   value="{{ old('fecha_inscripcion', now()->toDateString()) }}">
            @error('fecha_inscripcion')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        
        
        <div class="flex justify-end space-x-2">
            <a href="{{ route('inscripciones.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Cancelar
            </a>
            <button type="submit" id="submitBtn"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Registrar Inscripción
            </button>
        </div>
    </form>
</div>

<script>
// Cargar información del estudiante seleccionado
document.getElementById('id_estudiante').addEventListener('change', function() {
    const estudianteId = this.value;
    const infoDiv = document.getElementById('infoEstudiante');
    
    if (estudianteId) {
        fetch(`/api/estudiantes/${estudianteId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('carreraEstudiante').textContent = data.carrera || 'No asignada';
                document.getElementById('materiasEstudiante').textContent = data.materias_count;
                infoDiv.classList.remove('hidden');
                
                // Verificar si ya está inscrito en la materia seleccionada
                const materiaId = document.getElementById('id_materia').value;
                if (materiaId) {
                    verificarInscripcionExistente(estudianteId, materiaId);
                }
            });
    } else {
        infoDiv.classList.add('hidden');
    }
});

// Cargar información de la materia seleccionada
document.getElementById('id_materia').addEventListener('change', function() {
    const materiaId = this.value;
    const infoDiv = document.getElementById('infoMateria');
    
    if (materiaId) {
        fetch(`/api/materias/${materiaId}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('docentesMateria').textContent = data.docentes.join(', ') || 'No asignados';
                document.getElementById('horariosMateria').textContent = data.horarios || 'No definidos';
                infoDiv.classList.remove('hidden');
                
                // Verificar si el estudiante ya está inscrito
                const estudianteId = document.getElementById('id_estudiante').value;
                if (estudianteId) {
                    verificarInscripcionExistente(estudianteId, materiaId);
                }
            });
    } else {
        infoDiv.classList.add('hidden');
    }
});

// Verificar si ya existe la inscripción
function verificarInscripcionExistente(estudianteId, materiaId) {
    fetch(`/api/verificar-inscripcion?estudiante=${estudianteId}&materia=${materiaId}`)
        .then(response => response.json())
        .then(data => {
            if (data.existe) {
                alert('Este estudiante ya está inscrito en esta materia');
                document.getElementById('submitBtn').disabled = true;
                document.getElementById('submitBtn').classList.remove('bg-blue-500', 'hover:bg-blue-600');
                document.getElementById('submitBtn').classList.add('bg-gray-400', 'cursor-not-allowed');
            } else {
                document.getElementById('submitBtn').disabled = false;
                document.getElementById('submitBtn').classList.add('bg-blue-500', 'hover:bg-blue-600');
                document.getElementById('submitBtn').classList.remove('bg-gray-400', 'cursor-not-allowed');
            }
        });
}
</script>
@endsection