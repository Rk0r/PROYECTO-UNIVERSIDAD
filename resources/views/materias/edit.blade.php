@extends('layouts.app')

@section('title', 'Editar Materia')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Editar Materia: {{ $materia->nombre }}</h2>
        
        <div class="flex items-center space-x-2">
            <span class="text-sm font-medium {{ $materia->estudiantes_count > 0 ? 'text-green-600' : 'text-gray-500' }}">
                {{ $materia->estudiantes_count }} estudiante(s) inscrito(s)
            </span>
        </div>
    </div>
    
    <form action="{{ route('materias.update', $materia->id_materia) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="nombre" class="block text-gray-700 font-medium mb-2">Nombre *</label>
            <input type="text" id="nombre" name="nombre" 
                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   required maxlength="100" value="{{ old('nombre', $materia->nombre) }}">
            @error('nombre')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label for="descripcion" class="block text-gray-700 font-medium mb-2">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3"
                      class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('descripcion', $materia->descripcion) }}</textarea>
            @error('descripcion')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="id_carrera" class="block text-gray-700 font-medium mb-2">Carrera *</label>
                <select id="id_carrera" name="id_carrera" 
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    <option value="">Seleccione una carrera</option>
                    @foreach($carreras as $carrera)
                        <option value="{{ $carrera->id_carrera }}" 
                            {{ old('id_carrera', $materia->id_carrera) == $carrera->id_carrera ? 'selected' : '' }}>
                            {{ $carrera->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('id_carrera')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="semestre" class="block text-gray-700 font-medium mb-2">Semestre *</label>
                <select id="semestre" name="semestre" 
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ old('semestre', $materia->semestre) == $i ? 'selected' : '' }}>
                            Semestre {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('semestre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Docentes *</label>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                @foreach($docentes as $docente)
                <div class="flex items-center">
                    <input type="checkbox" id="docente_{{ $docente->id_docente }}" 
                           name="docentes[]" value="{{ $docente->id_docente }}"
                           class="mr-2" {{ in_array($docente->id_docente, old('docentes', $materia->docentes->pluck('id_docente')->toArray())) ? 'checked' : '' }}>
                    <label for="docente_{{ $docente->id_docente }}">
                        {{ $docente->nombre }} {{ $docente->apellido }}
                        @if($docente->profesion)
                            <span class="text-gray-500 text-sm">({{ $docente->profesion }})</span>
                        @endif
                    </label>
                </div>
                @endforeach
            </div>
            @error('docentes')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="border-t pt-4 mb-4">
            <h3 class="text-lg font-medium mb-3">Horarios</h3>
            
            @if($materia->horarios->isEmpty())
                <p class="text-gray-500 mb-4">No hay horarios asignados</p>
            @else
                <div class="overflow-x-auto mb-4">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Día</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Horario</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aula</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($materia->horarios as $horario)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $horario->dia_semana }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $horario->hora_inicio }} - {{ $horario->hora_fin }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('aulas.show', $horario->aula->id_aula) }}" 
                                       class="text-blue-500 hover:text-blue-700">
                                        {{ $horario->aula->codigo }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('horarios.edit', $horario->id_horario) }}" 
                                       class="text-green-500 hover:text-green-700 mr-2">Editar</a>
                                    <form action="{{ route('horarios.destroy', $horario->id_horario) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700" 
                                                onclick="return confirm('¿Eliminar este horario?')">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
            
            <div class="bg-blue-50 p-4 rounded-lg">
                <h4 class="font-medium text-blue-800 mb-2">Agregar Nuevo Horario</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="dia_semana" class="block text-gray-700 font-medium mb-2">Día *</label>
                        <select id="dia_semana" name="dia_semana" 
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccione un día</option>
                            <option value="Lunes">Lunes</option>
                            <option value="Martes">Martes</option>
                            <option value="Miércoles">Miércoles</option>
                            <option value="Jueves">Jueves</option>
                            <option value="Viernes">Viernes</option>
                            <option value="Sábado">Sábado</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="hora_inicio" class="block text-gray-700 font-medium mb-2">Hora Inicio *</label>
                        <input type="time" id="hora_inicio" name="hora_inicio" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label for="hora_fin" class="block text-gray-700 font-medium mb-2">Hora Fin *</label>
                        <input type="time" id="hora_fin" name="hora_fin" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="id_aula" class="block text-gray-700 font-medium mb-2">Aula *</label>
                    <select id="id_aula" name="id_aula" 
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Seleccione un aula</option>
                        @foreach($aulas as $aula)
                            <option value="{{ $aula->id_aula }}">
                                {{ $aula->codigo }} (Capacidad: {{ $aula->capacidad }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <button type="button" id="agregarHorario" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    Agregar Horario
                </button>
            </div>
        </div>
        
        <div class="flex justify-end space-x-2">
            <a href="{{ route('materias.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Cancelar
            </a>
            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Actualizar Materia
            </button>
        </div>
    </form>
</div>

<script>
// Script para agregar horarios dinámicamente
document.getElementById('agregarHorario').addEventListener('click', function() {
    const dia = document.getElementById('dia_semana').value;
    const horaInicio = document.getElementById('hora_inicio').value;
    const horaFin = document.getElementById('hora_fin').value;
    const aula = document.getElementById('id_aula').value;
    
    if (!dia || !horaInicio || !horaFin || !aula) {
        alert('Por favor complete todos los campos del horario');
        return;
    }
    
    if (horaInicio >= horaFin) {
        alert('La hora de inicio debe ser anterior a la hora de fin');
        return;
    }
    
    // Aquí podrías agregar lógica para enviar el horario al servidor
    // o validar superposición de horarios
    
    alert('Horario agregado correctamente (implementar lógica de guardado)');
    // Limpiar campos después de agregar
    document.getElementById('dia_semana').value = '';
    document.getElementById('hora_inicio').value = '';
    document.getElementById('hora_fin').value = '';
    document.getElementById('id_aula').value = '';
});
</script>
@endsection