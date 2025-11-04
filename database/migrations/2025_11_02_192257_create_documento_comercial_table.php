<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documento_comercial', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo', ['compra', 'venta']);

            $table->foreignId('tercero_id')
                ->constrained('tercero')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->string('numero_documento', 50);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['tipo', 'numero_documento']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documento_comercial');
    }
};
