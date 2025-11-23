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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id('id_pedido');
            $table->unsignedBigInteger('id_cliente');
            $table->unsignedBigInteger('id_empleado')->nullable();

            $table->dateTime('fecha_pedido')->useCurrent();
            $table->decimal('area_m2', 10, 2);
            $table->decimal('total_pagar', 12, 2);
            $table->string('qr_image', 500);
            $table->string('comprobante_image', 500)->nullable();

            $table->enum('estado', ['Pendiente', 'Aprobado', 'Rechazado'])->default('Pendiente');
            $table->text('motivo_rechazo')->nullable();
            $table->dateTime('fecha_aprobacion')->nullable();

            $table->foreign('id_cliente')->references('id')->on('clientes');
            $table->foreign('id_empleado')->references('id')->on('empleados');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
