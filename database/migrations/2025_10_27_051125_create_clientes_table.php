<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {

            $table->id(); // id: clave primaria, auto-incremental
            $table->string('nombre'); // nombre del cliente
            $table->string('paterno'); // apellido paterno
            $table->string('materno'); // apellido materno
            $table->string('correo'); // email del cliente
            $table->string('telefono'); // teléfono del cliente
            $table->string('direccion'); // dirección del cliente
            $table->string('foto')->nullable(); // ruta de la foto del cliente (opcional)
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
