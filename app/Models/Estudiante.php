<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['nombre', 'apellido', 'semestre'];

    public function horarios()
    {
        return $this->hasMany(Horario::class, 'estudiante_id');
    }
}
