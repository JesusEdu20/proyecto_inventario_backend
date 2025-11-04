<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fecha_vencimiento', function (Blueprint $table) {
            $table->foreignId('lote_id')
                ->primary() // Es 1:1 y PK
                ->constrained('lote')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->date('fecha');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fecha_vencimiento');
    }
};
