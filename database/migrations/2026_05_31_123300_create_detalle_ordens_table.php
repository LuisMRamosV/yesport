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
        Schema::create('detalles_orden', function (Blueprint $table) {
            $table->id();
            // Relación con la cabecera de la orden
            $table->foreignId('orden_id')->constrained('ordenes')->onDelete('cascade');

            // Relaciones con producto y sus variantes
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('color_id')->nullable()->constrained('colores');
            $table->foreignId('talla_id')->nullable()->constrained('tallas');

            // Datos fijos de la venta
            $table->integer('cantidad');
            $table->decimal('precio_unitario', 10, 2); // Precio congelado del momento de la compra

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalles_orden');
    }
};
