<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;
    protected $table = 'docentes'; 
    protected $primaryKey = 'id_docente';
    protected $fillable = [
        'nombre', 
        'apellido', 
        'ci', 
        'profesion'
    ];
    
    public function materias()
    {
        return $this->belongsToMany(Materia::class, 'docente_materia', 'id_docente', 'id_materia');
    }
    // Agregar validación de CI única

}