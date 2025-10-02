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
}


