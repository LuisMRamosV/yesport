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
        
        Schema::create('ordenes', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('usuario_id')->constrained('users')->onDelete('cascade');
            $table->string('codigo_pedido')->unique();
            $table->decimal('total', 10, 2);
            $table->string('estado')->default('PENDIENTE');

            $table->string('nombre_receptor');
            $table->string('telefono');
            $table->string('direccion');
            $table->string('ciudad');
            $table->text('notas_envio')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        
        Schema::dropIfExists('ordenes');
    }
};
