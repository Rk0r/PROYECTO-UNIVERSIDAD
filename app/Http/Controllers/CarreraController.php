<?php

namespace App\Http\Controllers;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Carrera;
use Illuminate\Http\Request;

class CarreraController extends Controller
{
    public function index()
{
    $query = Carrera::query()
        ->withCount(['estudiantes', 'materias'])
        ->orderBy(request('sort', 'nombre'), request('direction', 'asc'));

    if ($search = request('search')) {
        $query->where('nombre', 'like', "%{$search}%");
    }

    $carreras = $query->paginate(10);
    
    return view('carreras.index', compact('carreras'));
}

    public function create()
    {
        return view('carreras.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:carreras,nombre'
        ]);

        Carrera::create($validated);

        return redirect()->route('carreras.index')
            ->with('success', 'Carrera creada exitosamente');
    }

    public function show(Carrera $carrera)
    {
        return view('carreras.show', compact('carrera'));
    }

    public function edit(Carrera $carrera)
    {
        return view('carreras.edit', compact('carrera'));
    }

    public function update(Request $request, Carrera $carrera)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100|unique:carrera,nombre,'.$carrera->id_carrera.',id_carrera'
        ]);

        $carrera->update($validated);

        return redirect()->route('carreras.index')
            ->with('success', 'Carrera actualizada exitosamente');
    }

    public function destroy(Carrera $carrera)
    {
        // Verificar si hay estudiantes o materias asociadas
        if($carrera->estudiantes()->exists() || $carrera->materias()->exists()) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar la carrera porque tiene estudiantes o materias asociadas');
        }

        $carrera->delete();

        return redirect()->route('carreras.index')
            ->with('success', 'Carrera eliminada exitosamente');
    }
    public function qr($id)
{
    $carrera = Carrera::findOrFail($id);
    $texto = "ID: {$carrera->id_carrera}\nNombre: {$carrera->nombre}\nDescripción: {$carrera->descripcion}";
    return view('carreras.qr', compact('carrera', 'texto'));
}
}