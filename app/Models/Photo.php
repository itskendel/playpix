<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Photo extends Model
{
    /** @use HasFactory<\Database\Factories\PhotoFactory> */
    use HasFactory, Searchable;

    protected $fillable = [
        'character_id',
        'caption',
        'image_path',
        'location',
        'tags',
        'view'
    ];

    public function toSearchableArray()
    {
        return $this->only(['caption', 'location', 'tags']);
    }

    public function character()
    {
        return $this->belongsTo(Character::class);
    }

    public function related()
    {
        return $this->character
            ->photos()
            ->where('id', '!=', $this->id) // exclude current video
            ->inRandomOrder()
            ->take(8);
    }

    public static function topPhotos($limit = 3)
    {
        return self::with('character:id,name')
            ->orderByDesc('view')
            ->take($limit)
            ->get(['id', 'character_id', 'caption', 'image_path', 'view']);
    }
}
