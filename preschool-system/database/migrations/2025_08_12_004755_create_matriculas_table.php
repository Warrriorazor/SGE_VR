<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes');
            $table->foreignId('seccion_id')->constrained('secciones');
            $table->foreignId('periodo_id')->constrained('periodos');
            $table->date('fecha');
            $table->enum('estado', ['Activo', 'Retirado', 'Graduado']);
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->unique(['estudiante_id', 'periodo_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('matriculas');
    }
};
