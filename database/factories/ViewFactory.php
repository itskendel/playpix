<?php

namespace Database\Factories;

use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\View>
 */
class ViewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'video_id'   => Video::inRandomOrder()->value('id'),
            'view'       => $this->faker->numberBetween(1, 1),
            'created_at' => $this->faker->dateTimeBetween('first day of January this year', 'last day of December this year'),
        ];
    }
}
