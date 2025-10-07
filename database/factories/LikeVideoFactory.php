<?php

namespace Database\Factories;

use App\Models\Video;
use App\Models\Watcher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LikeVideo>
 */
class LikeVideoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'watcher_id'        =>  Watcher::inRandomOrder()->value('id'),
            'video_id'          =>  Video::inRandomOrder()->value('id'),
        ];
    }
}
