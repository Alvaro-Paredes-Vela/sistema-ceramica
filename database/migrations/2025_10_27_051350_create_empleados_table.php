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
        Schema::create('empleados', function (Blueprint $table) {
            $table->id(); // id: clave primaria, auto-incremental
            $table->string('login'); // login del empleado
            $table->string('password'); // contraseña del empleado
            $table->string('nombre'); // nombre del empleado
            $table->string('paterno'); // apellido paterno
            $table->string('materno'); // apellido materno
            $table->decimal('sueldo', 8, 2); // sueldo con 2 decimales (ej. 1500.00)
            $table->date('fechaIngreso'); // fecha de ingreso (ej. 2023-10-01)
            $table->date('fechaNacimiento'); // fecha de nacimiento
            $table->enum('sexo', ['M', 'F', 'Otro']); // sexo (M: masculino, F: femenino, Otro)
            $table->string('cargo'); // cargo del empleado (ej. Vendedor, Gerente)
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
