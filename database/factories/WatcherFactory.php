<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Watcher>
 */
class WatcherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'           =>  User::inRandomOrder()->value('id'),
            'nickname'          =>  $this->faker->name(),
            'profile_img'     =>  "https://picsum.photos/640/480?random=" . $this->faker->unique()->numberBetween(1, 1000),
        ];
    }
}
