<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class DocenteController extends Controller
{
    public function index()
    {
        $docentes = Docente::orderBy('apellido')->get();
        return view('docentes.index', compact('docentes'));
    }

    public function create()
    {
        return view('docentes.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nombre' => 'required|string|max:100',
        'apellido' => 'required|string|max:100',
        'ci' => 'required|string|max:20|unique:docentes,ci',
        'profesion' => 'nullable|string|max:100'
    ]);

    Docente::create($validated);

    return redirect()->route('docentes.index')
        ->with('success', 'Docente creado exitosamente');
}

    public function show(Docente $docente)
    {
        return view('docentes.show', compact('docente'));
    }

    public function edit(Docente $docente)
    {
        return view('docentes.edit', compact('docente'));
    }

    public function update(Request $request, Docente $docente)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'ci' => 'required|string|max:20|unique:docentes,ci,'.$docente->id_docente.',id_docente',
            'profesion' => 'nullable|string|max:100'
        ]);

        $docente->update($validated);

        return redirect()->route('docentes.index')
            ->with('success', 'Docente actualizado exitosamente');
    }

    public function destroy(Docente $docente)
    {
        if($docente->materias()->exists()) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar el docente porque está asignado a materias');
        }

        $docente->delete();

        return redirect()->route('docentes.index')
            ->with('success', 'Docente eliminado exitosamente');
    }
    public function qr($id)
{
    $docente = Docente::findOrFail($id);
    $texto = "ID: {$docente->id_docente}\nNombre: {$docente->nombre} {$docente->apellido}\nCI: {$docente->ci}\nCorreo: {$docente->correo}\nTeléfono: {$docente->telefono}";
    return view('docentes.qr', compact('docente', 'texto'));
}
    
}