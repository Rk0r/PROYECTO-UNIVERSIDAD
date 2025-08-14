<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo y menú principal -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="text-xl font-bold text-blue-600">
                    Sistema Universitario
                </a>
            </div>

            <!-- Items de navegación -->
            <div class="flex space-x-4">
                <a href="{{ route('materias.index') }}" 
                   class="px-3 py-2 text-sm font-medium hover:text-blue-600 {{ request()->routeIs('materias.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                    Materias
                </a>
                <a href="{{ route('estudiantes.index') }}" 
                   class="px-3 py-2 text-sm font-medium hover:text-blue-600 {{ request()->routeIs('estudiantes.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                    Estudiantes
                </a>
                <a href="{{ route('docentes.index') }}" 
                   class="px-3 py-2 text-sm font-medium hover:text-blue-600 {{ request()->routeIs('docentes.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                    Docentes
                </a>
                <a href="{{ route('aulas.index') }}" 
                   class="px-3 py-2 text-sm font-medium hover:text-blue-600 {{ request()->routeIs('aulas.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                    Aulas
                </a>
                <a href="{{ route('carreras.index') }}" 
                   class="px-3 py-2 text-sm font-medium hover:text-blue-600 {{ request()->routeIs('carreras.*') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-700' }}">
                    Carreras
                </a>
                <a href="{{ route('inscripciones.index') }}" class="text-blue-600 hover:text-blue-800 px-4 py-2 block">
                    Inscripciones
                </a>
            </div>
        </div>
    </div>
</nav>