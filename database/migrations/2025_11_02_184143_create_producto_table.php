<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('producto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 250);

            $table->foreignId('unidad_medida_id')
                ->constrained('unidad_medida')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreignId('categoria_producto_id')
                ->constrained('categoria_producto')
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
        Schema::dropIfExists('producto');
    }
};
