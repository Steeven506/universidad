<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    protected $table = 'docentes';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['nombre', 'apellido', 'especialidad', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function horarios()
    {
        return $this->hasMany(Horario::class, 'docente_id');
    }

    /**
     * Asignaturas que este docente puede dictar
     */
    public function asignaturas()
    {
        return $this->belongsToMany(Asignatura::class, 'asignatura_docente', 'docente_id', 'asignatura_id')
                    ->withTimestamps();
    }
    
    /**
     * Get the docente's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
