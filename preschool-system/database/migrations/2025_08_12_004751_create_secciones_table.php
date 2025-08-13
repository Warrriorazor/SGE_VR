<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('secciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nivel_id')->constrained('niveles');
            $table->string('nombre');
            $table->integer('capacidad');
            $table->foreignId('docente_id')->nullable()->constrained('docentes');
            $table->foreignId('periodo_activo_id')->nullable()->constrained('periodos');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('secciones');
    }
};
