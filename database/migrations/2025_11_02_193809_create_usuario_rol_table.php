<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_rol', function (Blueprint $table) {
            // Usamos 'user_id' para coincidir con la tabla 'users' de Laravel
            $table->foreignId('user_id')
                ->constrained('users') // Apunta a 'users'
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreignId('rol_id')
                ->constrained('rol')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->primary(['user_id', 'rol_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario_rol');
    }
};
