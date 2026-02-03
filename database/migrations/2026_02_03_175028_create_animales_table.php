<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animales', function (Blueprint $table) {
            $table->id('id_animal');
            $table->string('nombre');
            $table->enum('tipo', ['perro', 'gato', 'hamster', 'conejo']);
            $table->decimal('peso', 8, 2);
            $table->string('enfermedad')->nullable();
            $table->text('comentarios')->nullable();
            $table->unsignedBigInteger('dueno_id')->nullable();
            $table->timestamps();

            // Si se elimina el dueño, se eliminan sus animales (CASCADE)
            $table->foreign('dueno_id')
                  ->references('id_persona')
                  ->on('duenos')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animales');
    }
};