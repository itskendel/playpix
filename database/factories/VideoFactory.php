<?php

namespace Database\Factories;

use App\Models\Character;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Video>
 */
class VideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'character_id'      =>  Character::inRandomOrder()->value('id') ?? Character::factory(),
            'name'              =>  $this->faker->word(),
            'caption'           =>  $this->faker->sentence(),
            'video_path'        =>  'https://example.com/videos/' . $this->faker->uuid() . '.mp4',
            'thumbnail_path'    =>  "https://picsum.photos/640/480?random=" . $this->faker->unique()->numberBetween(1, 1000),
            'location'          =>  $this->faker->city(),
            'tags' => implode(', ', $this->faker->randomElements(
                ['most_like', 'most_favourite', 'featured', 'trending'],
                2 
            )),
            'length'              =>    $this->faker->time(),
            'view'                =>    $this->faker->numberBetween(99, 1122)    
        ];
    }
}
