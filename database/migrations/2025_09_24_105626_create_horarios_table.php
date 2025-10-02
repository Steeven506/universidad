<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id(); // id (PK)

            // Foreign Keys
            $table->unsignedBigInteger('estudiante_id');
            $table->unsignedBigInteger('docente_id');
            $table->unsignedBigInteger('asignatura_id');

            $table->string('dia', 20);
            $table->time('hora_inicio');
            $table->time('hora_fin')->nullable();
            $table->timestamps();

            // Relaciones
            $table->foreign('estudiante_id')->references('id')->on('estudiantes')->onDelete('cascade');
            $table->foreign('docente_id')->references('id')->on('docentes')->onDelete('cascade');
            $table->foreign('asignatura_id')->references('id')->on('asignaturas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};
