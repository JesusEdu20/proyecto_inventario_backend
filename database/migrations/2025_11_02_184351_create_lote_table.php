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
        Schema::create('lote', function (Blueprint $table) {
            $table->id();

            $table->foreignId('producto_id')
                ->constrained('producto')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('tercero_id')
                ->nullable() // proveedor (puede ser NULL) 
                ->constrained('tercero')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->string('codigo_lote', 50)->unique()->nullable();
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lote');
    }
};
