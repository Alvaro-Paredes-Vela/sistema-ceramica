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
        Schema::create('inventarios', function (Blueprint $table) {
            $table->unsignedBigInteger('id_producto')->primary();
            $table->integer('stock_actual')->default(0);
            $table->integer('total_vendido')->default(0);
            $table->integer('stock_minimo')->default(10);
            $table->dateTime('ultima_actualizacion')->useCurrent();

            $table->foreign('id_producto')->references('id_producto')->on('productos');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};
