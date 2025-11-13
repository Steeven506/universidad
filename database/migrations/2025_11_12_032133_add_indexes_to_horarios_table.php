<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('horarios', function (Blueprint $table) {
            // Agregar índices para mejorar el rendimiento de consultas
            $table->index('estudiante_id', 'idx_horarios_estudiante');
            $table->index('docente_id', 'idx_horarios_docente');
            $table->index('dia', 'idx_horarios_dia');
            $table->index(['dia', 'hora_inicio'], 'idx_horarios_dia_hora');
            
            // Agregar índice único compuesto para prevenir duplicados
            $table->unique(['estudiante_id', 'asignatura_id', 'dia', 'hora_inicio'], 'unique_horario_estudiante');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('horarios', function (Blueprint $table) {
            // Eliminar índices
            $table->dropIndex('idx_horarios_estudiante');
            $table->dropIndex('idx_horarios_docente');
            $table->dropIndex('idx_horarios_dia');
            $table->dropIndex('idx_horarios_dia_hora');
            $table->dropUnique('unique_horario_estudiante');
        });
    }
};
