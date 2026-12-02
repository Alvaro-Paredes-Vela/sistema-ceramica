<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->string('libelula_id_transaccion', 100)->nullable()->index()->after('metodo_pago');
            $table->string('libelula_url', 1000)->nullable()->after('libelula_id_transaccion');
            $table->string('factura_url', 1000)->nullable()->after('libelula_url');
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn(['libelula_id_transaccion', 'libelula_url', 'factura_url']);
        });
    }
};
