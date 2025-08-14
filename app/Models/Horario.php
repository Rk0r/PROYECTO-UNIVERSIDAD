<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_horario';
    protected $fillable = [
        'id_materia',
        'id_aula',
        'dia_semana',
        'hora_inicio',
        'hora_fin'
    ];
    
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'id_materia');
    }
    
    public function aula()
    {
        return $this->belongsTo(Aula::class, 'id_aula');
    }
    // Agregar validación de horas
protected static function boot()
{
    parent::boot();

    static::saving(function($horario) {
        if ($horario->hora_inicio >= $horario->hora_fin) {
            throw new \Exception('La hora de inicio debe ser anterior a la hora de fin');
        }
    });
}
}