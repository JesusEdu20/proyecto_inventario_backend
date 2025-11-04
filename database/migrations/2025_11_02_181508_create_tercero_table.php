<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tercero', function (Blueprint $table) {
            $table->id(); 
            $table->string('documento', 9);
            $table->enum('prefijo', ['J', 'V', 'G', 'E']);
            $table->string('nombre', 100);
            $table->enum('tipo', ['proveedor', 'cliente'])->default('cliente');
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
            
            $table->unique(['prefijo', 'documento']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tercero');
    }
};
