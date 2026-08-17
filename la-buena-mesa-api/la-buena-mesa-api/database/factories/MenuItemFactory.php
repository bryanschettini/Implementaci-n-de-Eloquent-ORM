<?php

namespace Database\Factories;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    protected $model = MenuItem::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ucfirst($this->faker->words(3, true)),
            'description' => $this->faker->sentence(12),
            'price' => $this->faker->randomFloat(2, 3, 45),
            'category' => $this->faker->randomElement(MenuItem::CATEGORIES),
            'is_available' => $this->faker->boolean(85),
            'image_url' => $this->faker->imageUrl(640, 480, 'food'),
            'branch_id' => 1,
        ];
    }
}
