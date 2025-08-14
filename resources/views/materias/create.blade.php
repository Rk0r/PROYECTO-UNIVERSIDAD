@extends('layouts.app')

@section('title', 'Crear Materia')


@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-2xl font-semibold mb-4">Crear Nueva Materia</h2>
    
    <form action="{{ route('materias.store') }}" method="POST">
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
        
        <div class="mb-4">
            <label for="descripcion" class="block text-gray-700 font-medium mb-2">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3"
                      class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            @error('descripcion')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="id_carrera" class="block text-gray-700 font-medium mb-2">Carrera</label>
                <select id="id_carrera" name="id_carrera" 
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    <option value="">Seleccione una carrera</option>
                    @foreach($carreras as $carrera)
                        <option value="{{ $carrera->id_carrera }}">{{ $carrera->nombre }}</option>
                    @endforeach
                </select>
                @error('id_carrera')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="semestre" class="block text-gray-700 font-medium mb-2">Semestre</label>
                <select id="semestre" name="semestre" 
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
                @error('semestre')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Docentes</label>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                @foreach($docentes as $docente)
                <div class="flex items-center">
                    <input type="checkbox" id="docente_{{ $docente->id_docente }}" 
                           name="docentes[]" value="{{ $docente->id_docente }}"
                           class="mr-2">
                    <label for="docente_{{ $docente->id_docente }}">
                        {{ $docente->nombre }} {{ $docente->apellido }}
                    </label>
                </div>
                @endforeach
            </div>
            @error('docentes')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="border-t pt-4 mb-4">
            <h3 class="text-lg font-medium mb-3">Horario</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label for="dia_semana" class="block text-gray-700 font-medium mb-2">Día</label>
                    <select id="dia_semana" name="dia_semana" 
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        <option value="">Seleccione un día</option>
                        <option value="Lunes">Lunes</option>
                        <option value="Martes">Martes</option>
                        <option value="Miércoles">Miércoles</option>
                        <option value="Jueves">Jueves</option>
                        <option value="Viernes">Viernes</option>
                        <option value="Sábado">Sábado</option>
                    </select>
                    @error('dia_semana')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="hora_inicio" class="block text-gray-700 font-medium mb-2">Hora Inicio</label>
                    <input type="time" id="hora_inicio" name="hora_inicio" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('hora_inicio')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="hora_fin" class="block text-gray-700 font-medium mb-2">Hora Fin</label>
                    <input type="time" id="hora_fin" name="hora_fin" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           required>
                    @error('hora_fin')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mb-4">
                <label for="id_aula" class="block text-gray-700 font-medium mb-2">Aula</label>
                <select id="id_aula" name="id_aula" 
                        class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    <option value="">Seleccione un aula</option>
                    @foreach($aulas as $aula)
                        <option value="{{ $aula->id_aula }}">{{ $aula->codigo }} (Capacidad: {{ $aula->capacidad }})</option>
                    @endforeach
                </select>
                @error('id_aula')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Guardar Materia
            </button>
        </div>
    </form>
</div>
@endsection