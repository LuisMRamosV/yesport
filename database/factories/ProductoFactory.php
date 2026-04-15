<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $prefijosCodigo = ['PROD', 'ITEM', 'SKU', 'ART'];
        $adjetivos = ['Premium', 'Clásico', 'Nuevo', 'Pro', 'Eco', 'Plus'];
        $productos = ['Laptop', 'Camisa', 'Teclado', 'Zapatos', 'Audífonos', 'Monitor', 'Mochila'];

        $precioMin = 10;
        $precioMax = 1500;

        $stockBajo = rand(0, 10);
        $stockMedio = rand(11, 50);
        $stockAlto = rand(51, 200);

        $stock = $this->faker->randomElement([
            $stockBajo,
            $stockMedio,
            $stockAlto
        ]);

        $nombreProducto = $this->faker->randomElement($productos);
        $adjetivo = $this->faker->randomElement($adjetivos);

        $codigo = sprintf(
            '%s-%04d',
            $this->faker->randomElement($prefijosCodigo),
            $this->faker->unique()->numberBetween(1, 9999)
        );

        $precioCompra = $this->faker->randomFloat(2, $precioMin, $precioMax);

        $descripcionCorta = "$nombreProducto $adjetivo de alta calidad";
        $descripcionLarga = $this->faker->paragraphs(rand(2, 4), true);

        // =========================
        // Retorno del factory
        // =========================

        return [
            'categoria_id' => Categoria::inRandomOrder()->first()->id ?? Categoria::factory(),

            'nombre' => "$nombreProducto $adjetivo",
            'codigo' => $codigo,

            'descripcion_corta' => $descripcionCorta,
            'descripcion_larga' => $descripcionLarga,

            'precio_compra' => $precioCompra,
            'stock' => $stock,

            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
