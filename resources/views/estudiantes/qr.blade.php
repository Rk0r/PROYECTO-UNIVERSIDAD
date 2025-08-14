@extends('layouts.app')

@section('title', 'Código QR Estudiante')

@section('content')
<div class="bg-white shadow rounded-lg p-6 text-center">
    <h2 class="text-xl font-semibold mb-4">Código QR de {{ $estudiante->nombre }} {{ $estudiante->apellido }}</h2>
    <div class="flex justify-center mb-4">
        {!! QrCode::size(200)->generate($texto) !!}
    </div>
    <pre class="bg-gray-100 p-4 rounded text-left text-sm">{{ $texto }}</pre>
    <a href="{{ route('estudiantes.index') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">Volver</a>
</div>
@endsection