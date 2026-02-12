<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::create('alugueis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('usuario_id')
                  ->constrained('usuarios')
                  ->onDelete('cascade');

            $table->foreignId('carro_id')
                  ->constrained('carros')
                  ->onDelete('cascade');

            $table->date('data_inicio');
            $table->date('data_fim');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alugueis');
    }
};
