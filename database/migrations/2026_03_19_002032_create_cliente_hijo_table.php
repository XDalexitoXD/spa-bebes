<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cliente_hijo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')
                  ->constrained('clientes')
                  ->onDelete('cascade');
            $table->foreignId('hijo_id')
                  ->constrained('hijos')
                  ->onDelete('cascade');
            $table->string('relacion')->nullable();
            $table->timestamps();

            $table->unique(['cliente_id', 'hijo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cliente_hijo');
    }
};
