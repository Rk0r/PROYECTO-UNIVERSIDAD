<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aula extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_aula';
    protected $fillable = ['codigo', 'capacidad'];
    
    public function horarios()
    {
        return $this->hasMany(Horario::class, 'id_aula');
    }
}