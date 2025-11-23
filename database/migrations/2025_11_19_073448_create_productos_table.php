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
        Schema::create('productos', function (Blueprint $table) {
            $table->id('id_producto');
            $table->string('nombre', 200);
            $table->decimal('precio_caja', 12, 2);
            $table->integer('piezas_por_caja')->default(6);
            $table->string('imagen', 500)->nullable();
            $table->boolean('activo')->default(true);

            $table->unsignedBigInteger('id_categoria');
            $table->unsignedBigInteger('id_tipo_ceramica');
            $table->unsignedBigInteger('id_medida');

            $table->foreign('id_categoria')->references('id_categoria')->on('categorias');
            $table->foreign('id_tipo_ceramica')->references('id_tipo_ceramica')->on('tipo_ceramicas');
            $table->foreign('id_medida')->references('id_medida')->on('medidas');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
