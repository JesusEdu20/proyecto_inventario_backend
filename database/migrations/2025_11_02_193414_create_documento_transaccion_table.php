<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documento_transaccion', function (Blueprint $table) {
            $table->foreignId('transaccion_id')
                ->primary()
                ->constrained('inventario_transaccion')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('documento_id')
                ->constrained('documento_comercial')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documento_transaccion');
    }
};
