<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    protected $fillable = [
        'nombre',
        'codigo',
        'semestre',
        'descripcion',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Estudiantes que pertenecen a este grupo
     */
    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'group_user', 'group_id', 'user_id')
                    ->whereHas('role', function($query) {
                        $query->where('name', 'estudiante');
                    })
                    ->withTimestamps();
    }

    /**
     * Horarios asignados a este grupo
     */
    public function horarios(): HasMany
    {
        return $this->hasMany(Horario::class);
    }

    /**
     * Obtener el nombre completo del grupo
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->codigo} - {$this->nombre}";
    }

    /**
     * Scope para grupos activos
     */
    public function scopeActive($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para filtrar por semestre
     */
    public function scopeBySemestre($query, $semestre)
    {
        return $query->where('semestre', $semestre);
    }
}
