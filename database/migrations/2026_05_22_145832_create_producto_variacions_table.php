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
        Schema::create('producto_variaciones', function (Blueprint $table) {
            $table->id();

            // Llaves foráneas apuntando a sus respectivas tablas
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->foreignId('color_id')->constrained('colores')->onDelete('cascade');
            $table->foreignId('talla_id')->constrained('tallas')->onDelete('cascade');
            
            $table->integer('stock')->default(0); // El inventario real por combinación
            $table->integer('stock_min')->default(5); // Para alertas de bajo stock
            $table->decimal('precio_variacion', 10, 2)->nullable(); // Por si varía el precio

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_variaciones');
    }
};
