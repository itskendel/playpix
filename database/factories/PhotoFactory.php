<?php

namespace Database\Factories;

use App\Models\Character;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'character_id' => Character::inRandomOrder()->value('id') ?? Character::factory(),
            'caption'      => $this->faker->sentence(),
            'image_path'   => "https://picsum.photos/640/480?random=" . $this->faker->unique()->numberBetween(1, 1000),
            'location'     => $this->faker->city(),
            'tags'         => implode(', ', $this->faker->words(3)),
            'view'         =>    $this->faker->numberBetween(99, 1122)
        ];
    }
}
