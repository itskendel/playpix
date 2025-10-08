<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Character>
 */
class CharacterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'           => $this->faker->name(),
            'profile_path'   => "https://picsum.photos/640/480?random=" . $this->faker->unique()->numberBetween(1, 1000),   
            'about'          => $this->faker->paragraph(),
            'age'            => random_int(1, 90),
            'birthdate'      => $this->faker->date(),
            'favorite_color' => $this->faker->randomElement(['yellow', 'blue', 'red']),
            'hobbies'        => implode(', ', $this->faker->words(3)),   // string
            'bestfriends'    => implode(', ', $this->faker->words(2)),   // string
        ];
    }
}
