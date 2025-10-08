<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Character extends Model
{
    /** @use HasFactory<\Database\Factories\CharacterFactory> */
    use HasFactory, Searchable;

    protected $fillable = [
        'name',
        'profile_path',
        'about',
        'age',
        'birthdate',
        'favorite_color',
        'hobbies',
        'bestfriends'
    ];

    public function toSearchableArray()
    {
        return $this->only(['name']);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public static function topCharacters($limit = 3)
    {
        return self::withSum('videos', 'view')
            ->orderByDesc('videos_sum_view')
            ->take($limit)
            ->get(['id', 'name']);
    }
}
