<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_estudiante';
    protected $fillable = [
        'nombre', 
        'apellido', 
        'ci', 
        'fecha_nacimiento', 
        'id_carrera'
    ];
    protected $casts = [
    'fecha_nacimiento' => 'date',
];
    public function inscripciones()
{
    return $this->hasMany(Inscripcion::class, 'id_estudiante');
}
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'id_carrera');
    }
    
    public function materias()
    {
        return $this->belongsToMany(Materia::class, 'inscripciones', 'id_estudiante', 'id_materia')
            ->withPivot('fecha_inscripcion');
    }
}