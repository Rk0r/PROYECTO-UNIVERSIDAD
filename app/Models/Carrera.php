<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_carrera';
    protected $fillable = ['nombre'];
    
    public function estudiantes()
    {
        return $this->hasMany(Estudiante::class, 'id_carrera');
    }
    
    public function materias()
    {
        return $this->hasMany(Materia::class, 'id_carrera');
    }
    protected static function boot()
{
    parent::boot();

    static::deleting(function($carrera) {
        if ($carrera->estudiantes()->count() > 0 || $carrera->materias()->count() > 0) {
            return false; // Evita la eliminación si hay relaciones
        }
    });
}
}