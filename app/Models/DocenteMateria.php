<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocenteMateria extends Model
{
    use HasFactory;

    protected $table = 'docente_materia';
    public $incrementing = false;
    protected $primaryKey = ['id_docente', 'id_materia'];
    protected $fillable = ['id_docente', 'id_materia'];
    
    public function docente()
    {
        return $this->belongsTo(Docente::class, 'id_docente');
    }
    
    public function materia()
    {
        return $this->belongsTo(Materia::class, 'id_materia');
    }
}