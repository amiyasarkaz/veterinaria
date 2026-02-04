<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animales', function (Blueprint $table) {
            $table->id('id_animal');
            $table->string('nombre');
            $table->enum('tipo', ['perro', 'gato', 'ardilla', 'conejo', 'oveja']);
            $table->decimal('peso', 5, 2);
            $table->string('enfermedad')->nullable();
            $table->longText('comentarios')->nullable();
            $table->unsignedBigInteger('id_persona');
            $table->foreign('id_persona')
                  ->references('id_persona')->on('duenos')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animales');
    }
};
