<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventario_stock', function (Blueprint $table) {
            $table->foreignId('almacen_id')
                ->constrained('almacen')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('lote_id')
                ->constrained('lote')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->decimal('stock', 10, 2)->default(0.0);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();

            
            $table->primary(['almacen_id', 'lote_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario_stock');
    }
};
