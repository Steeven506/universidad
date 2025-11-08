<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignatura extends Model
{
    protected $table = 'asignaturas';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'nombre_asignatura',
        'creditos',
    ];

    public function horarios()
    {
        return $this->hasMany(Horario::class, 'asignatura_id');
    }

    public function docentes()
    {
        return $this->belongsToMany(Docente::class, 'horarios', 'asignatura_id', 'docente_id')
                    ->distinct();
    }
}


