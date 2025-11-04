<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rol_permiso', function (Blueprint $table) {
            $table->foreignId('rol_id')
                ->constrained('rol')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('permiso_id')
                ->constrained('permiso')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->primary(['rol_id', 'permiso_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rol_permiso');
    }
};
