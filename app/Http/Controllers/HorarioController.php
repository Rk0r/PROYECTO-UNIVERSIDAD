<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Materia;
use App\Models\Aula;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::with(['materia', 'aula'])
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();
            
        return view('horarios.index', compact('horarios'));
    }

    public function edit(Horario $horario)
    {
        $aulas = Aula::orderBy('codigo')->get();
        $diasSemana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        
        return view('horarios.edit', compact('horario', 'aulas', 'diasSemana'));
    }

    public function update(Request $request, Horario $horario)
    {
        $validated = $request->validate([
            'id_aula' => 'required|exists:aula,id_aula',
            'dia_semana' => 'required|string|in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio'
        ]);

        $horario->update($validated);

        return redirect()->route('materias.show', $horario->id_materia)
            ->with('success', 'Horario actualizado exitosamente');
    }

    public function destroy(Horario $horario)
    {
        $idMateria = $horario->id_materia;
        $horario->delete();

        return redirect()->route('materias.show', $idMateria)
            ->with('success', 'Horario eliminado exitosamente');
    }
}
