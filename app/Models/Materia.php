<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_materia';
    protected $fillable = [
        'nombre',
        'descripcion',
        'id_carrera',
        'semestre'
    ];
    
    public function carrera()
    {
        return $this->belongsTo(Carrera::class, 'id_carrera');
    }
    
    public function docentes()
    {
        return $this->belongsToMany(Docente::class, 'docente_materia', 'id_materia', 'id_docente');
    }
    
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'id_materia');
    }
    
    public function estudiantes()
    {
        return $this->belongsToMany(Estudiante::class, 'inscripciones', 'id_materia', 'id_estudiante')
            ->withPivot('fecha_inscripcion');
    }
    // Agregar validación de semestre
        protected static function boot()
        {
            parent::boot();

            static::saving(function($materia) {
                if ($materia->semestre < 1 || $materia->semestre > 10) {
                    throw new \Exception('El semestre debe estar entre 1 y 10');
                }
            });
        }
}