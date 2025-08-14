<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class AulaController extends Controller
{
   public function index()
{
    $aulas = Aula::orderBy('codigo')->paginate(10); // Cambia get() por paginate(10)
    return view('aulas.index', compact('aulas'));
}

    public function create()
    {
        return view('aulas.create');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'codigo' => 'required|string|max:10|unique:aulas,codigo',
        'capacidad' => 'required|integer|min:1'
    ]);

    Aula::create($validated);

    return redirect()->route('aulas.index')
        ->with('success', 'Aula creada exitosamente');
}

    public function show(Aula $aula)
    {
        $aula->load('horarios.materia');
        return view('aulas.show', compact('aula'));
    }

    public function edit(Aula $aula)
    {
        return view('aulas.edit', compact('aula'));
    }

    public function update(Request $request, Aula $aula)
    {
        $validated = $request->validate([
            'codigo' => 'required|string|max:10|unique:aulas,codigo,'.$aula->id_aula.',id_aula',
            'capacidad' => 'required|integer|min:1'
        ]);

        $aula->update($validated);

        return redirect()->route('aulas.index')
            ->with('success', 'Aula actualizada exitosamente');
    }

    public function destroy(Aula $aula)
    {
        if($aula->horarios()->exists()) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar el aula porque está asignada a horarios');
        }

        $aula->delete();

        return redirect()->route('aulas.index')
            ->with('success', 'Aula eliminada exitosamente');
    }
    public function qr($id)
{
    $aula = Aula::findOrFail($id);
    $texto = "ID: {$aula->id_aula}\nCódigo: {$aula->codigo}\nNombre: {$aula->nombre}\nCapacidad: {$aula->capacidad}";
    return view('aulas.qr', compact('aula', 'texto'));
}
}