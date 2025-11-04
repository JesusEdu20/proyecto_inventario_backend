<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documento_detalle', function (Blueprint $table) {
            $table->id();

            $table->foreignId('documento_id')
                ->constrained('documento_comercial')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('lote_id')
                ->constrained('lote')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->decimal('cantidad', 10, 2);
            $table->decimal('precio_unitario', 15, 2);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documento_detalle');
    }
};
