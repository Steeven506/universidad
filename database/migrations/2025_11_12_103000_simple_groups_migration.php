<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Crear tabla groups si no existe
        if (!Schema::hasTable('groups')) {
            Schema::create('groups', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 100);
                $table->string('codigo', 20)->unique();
                $table->integer('semestre');
                $table->text('descripcion')->nullable();
                $table->boolean('activo')->default(true);
                $table->timestamps();

                $table->index('semestre');
                $table->index('activo');
                $table->index(['semestre', 'activo']);
            });
        }

        // 2. Crear tabla pivot group_user si no existe
        if (!Schema::hasTable('group_user')) {
            Schema::create('group_user', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('group_id');
                $table->unsignedBigInteger('user_id');
                $table->timestamps();

                $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->unique(['group_id', 'user_id'], 'unique_group_user');
                $table->index('group_id');
                $table->index('user_id');
            });
        }

        // 3. Eliminar índice único actual de horarios (de forma segura)
        Schema::table('horarios', function (Blueprint $table) {
            try {
                $table->dropUnique('unique_horario_estudiante');
            } catch (\Exception $e) {
                // Si no existe, continuar
            }
        });

        // 4. Modificar horarios si group_id no existe aún
        if (!Schema::hasColumn('horarios', 'group_id')) {
            DB::statement('SET foreign_key_checks = 0');

            // Eliminar FK y columna estudiante_id si existe
            Schema::table('horarios', function (Blueprint $table) {
                if (Schema::hasColumn('horarios', 'estudiante_id')) {
                    try {
                        $table->dropForeign(['estudiante_id']);
                    } catch (\Exception $e) {}
                    $table->dropColumn('estudiante_id');
                }
            });

            // Agregar columna group_id con FK
            Schema::table('horarios', function (Blueprint $table) {
                $table->unsignedBigInteger('group_id')->after('id');
                $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
                $table->unique(['group_id', 'asignatura_id', 'dia', 'hora_inicio'], 'unique_horario_group');
                $table->index('group_id');
            });

            DB::statement('SET foreign_key_checks = 1');
        }
    }

    public function down(): void
    {
        DB::statement('SET foreign_key_checks = 0');

        Schema::table('horarios', function (Blueprint $table) {
            try {
                $table->dropUnique('unique_horario_group');
            } catch (\Exception $e) {}
            try {
                $table->dropIndex(['group_id']);
            } catch (\Exception $e) {}
            try {
                $table->dropForeign(['group_id']);
            } catch (\Exception $e) {}
            $table->dropColumn('group_id');

            // Restaurar columna estudiante_id
            $table->unsignedBigInteger('estudiante_id')->after('id');
            $table->foreign('estudiante_id')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['estudiante_id', 'asignatura_id', 'dia', 'hora_inicio'], 'unique_horario_estudiante');
        });

        Schema::dropIfExists('group_user');
        Schema::dropIfExists('groups');

        DB::statement('SET foreign_key_checks = 1');
    }
};
