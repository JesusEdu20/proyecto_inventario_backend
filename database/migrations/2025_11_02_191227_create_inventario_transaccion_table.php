<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('inventario_transaccion', function (Blueprint $table) {
        $table->id();

        $table->foreignId('almacen_id')
              ->constrained('almacen')
              ->onUpdate('cascade')
              ->onDelete('restrict');

        $table->foreignId('lote_id')
              ->constrained('lote')
              ->onUpdate('cascade')
              ->onDelete('cascade');

        $table->decimal('cantidad', 10, 2);

        $table->foreignId('motivo_transaccion_id')
              ->constrained('motivo_transaccion')
              ->onUpdate('cascade')
              ->onDelete('restrict');

        $table->timestamp('creado_en')->useCurrent();
        $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario_transaccion');
    }
};
