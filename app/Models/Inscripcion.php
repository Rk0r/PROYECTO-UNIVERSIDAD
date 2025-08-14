<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    use HasFactory;
    protected $table = 'inscripciones'; 
    protected $primaryKey = 'id_inscripcion';
    protected $fillable = [
        'id_estudiante',
        'id_materia',
        'fecha_inscripcion'
    ];
    // Agregar casts para fecha
    protected $casts = [
    'fecha_inscripcion' => 'date',
     ];
// Agregar configuración de clave primaria incrementing
 public $incrementing = true;
    
    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class, 'id_estudiante');
    }
    
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'id_materia');
    }
}