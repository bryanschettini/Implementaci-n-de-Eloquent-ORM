<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta el seeding de la base de datos.
     */
    public function run(): void
    {
        // Platillos reales de ejemplo para el restaurante "La Buena Mesa".
        $items = [
            ['name' => 'Ceviche de Camarón', 'description' => 'Camarón fresco marinado en cítricos con toque de chile serrano.', 'price' => 8.50, 'category' => 'entrada'],
            ['name' => 'Carpaccio de Res', 'description' => 'Finas láminas de res con parmesano, alcaparras y aceite de oliva.', 'price' => 9.75, 'category' => 'entrada'],
            ['name' => 'Risotto de Hongos', 'description' => 'Arroz arborio cremoso con mezcla de hongos silvestres.', 'price' => 14.00, 'category' => 'plato_fuerte'],
            ['name' => 'Salmón a la Parrilla', 'description' => 'Salmón fresco con salsa de maracuyá y vegetales salteados.', 'price' => 18.50, 'category' => 'plato_fuerte'],
            ['name' => 'Costillas BBQ Fusión', 'description' => 'Costillas glaseadas con salsa BBQ y toque asiático.', 'price' => 16.00, 'category' => 'plato_fuerte'],
            ['name' => 'Puré de Papa Trufado', 'description' => 'Puré de papa cremoso con aceite de trufa.', 'price' => 4.50, 'category' => 'acompañamiento'],
            ['name' => 'Vegetales Salteados', 'description' => 'Mezcla de vegetales de temporada salteados al wok.', 'price' => 4.00, 'category' => 'acompañamiento'],
            ['name' => 'Volcán de Chocolate', 'description' => 'Bizcocho de chocolate con centro líquido y helado de vainilla.', 'price' => 6.50, 'category' => 'postre'],
            ['name' => 'Cheesecake de Maracuyá', 'description' => 'Cheesecake artesanal con coulis de maracuyá.', 'price' => 6.00, 'category' => 'postre'],
            ['name' => 'Limonada de Coco', 'description' => 'Limonada refrescante con un toque de coco.', 'price' => 3.50, 'category' => 'bebida'],
            ['name' => 'Vino Tinto de la Casa (copa)', 'description' => 'Selección de la casa, copa de 150ml.', 'price' => 5.50, 'category' => 'bebida'],
        ];

        foreach ($items as $item) {
            MenuItem::create($item + ['is_available' => true, 'branch_id' => 1]);
        }

        // Además, genera 10 elementos aleatorios adicionales usando el factory,
        // útil para probar paginación y filtros.
        MenuItem::factory()->count(10)->create();
    }
}
