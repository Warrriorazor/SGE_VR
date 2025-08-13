<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('representantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('persona_id')->unique()->constrained('personas');
            $table->string('ocupacion')->nullable();
            $table->string('lugar_trabajo')->nullable();
            $table->string('telefono_trabajo')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('representantes');
    }
};
