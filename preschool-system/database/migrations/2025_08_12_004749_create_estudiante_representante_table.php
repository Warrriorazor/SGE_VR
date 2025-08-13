<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('estudiante_representante', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes');
            $table->foreignId('representante_id')->constrained('representantes');
            $table->enum('tipo_relacion', ['Padre', 'Madre', 'Tutor', 'Otro']);
            $table->timestamps();
            $table->unique(['estudiante_id', 'representante_id', 'tipo_relacion'], 'idx_est_rep_unico');

        });
    }
    public function down(): void {
        Schema::dropIfExists('estudiante_representante');
    }
};
