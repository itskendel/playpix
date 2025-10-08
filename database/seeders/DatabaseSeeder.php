<?php

namespace Database\Seeders;

use App\Models\Character;
use App\Models\LikeVideo;
use App\Models\ListVideo;
use App\Models\Photo;
use App\Models\User;
use App\Models\Video;
use App\Models\View;
use App\Models\Watcher;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password'  => bcrypt('password'),
            'role'  =>  'admin'
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'client@example.com',
            'password'  => bcrypt('password')
        ]);

        User::factory(3)->create();
        Character::factory(55)->create();
        Video::factory(230)->create();
        Photo::factory(500)->create();
        Watcher::factory(10)->create();
        LikeVideo::factory(40)->create();
        ListVideo::factory(40)->create();
        View::factory(1000)->create();
    }
}
