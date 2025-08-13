<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('evaluaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes');
            $table->foreignId('seccion_id')->constrained('secciones');
            $table->foreignId('periodo_id')->constrained('periodos');
            $table->foreignId('area_id')->constrained('areas_desarrollo');
            $table->enum('calificacion', ['En progreso', 'Satisfactorio', 'Requiere apoyo']);
            $table->text('observaciones')->nullable();
            $table->date('fecha_evaluacion');
            $table->foreignId('docente_id')->constrained('personas');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('evaluaciones');
    }
};
