<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Video extends Model
{
    /** @use HasFactory<\Database\Factories\VideoFactory> */
    use HasFactory, Searchable;

    protected $fillable = [
        'character_id',
        'name',
        'caption',
        'video_path',
        'thumbnail_path',
        'location',
        'tags',
        'view',
        'length'
    ];

    public function toSearchableArray()
    {
        return $this->only(['name', 'caption', 'location', 'tags']);
    }

    public function character()
    {
        return $this->belongsTo(Character::class);
    }

    public static function featured()
    {
        return self::where('tags', 'like', '%featured%')->get();
    }

    public function likeVideos()
    {
        return $this->hasMany(LikeVideo::class);
    }

    public function listVideos()
    {
        return $this->hasMany(ListVideo::class);
    }

    public function video_views()
    {
        return $this->hasMany(View::class);
    }

    public function more()
    {
        return $this->character
            ->videos()
            ->where('id', '!=', $this->id) // exclude current video
            ->inRandomOrder()
            ->take(3);
    }

    public function related()
    {
        $tags = explode(',', $this->tags);

        return Video::where('id', '!=', $this->id)
            ->where(function ($query) use ($tags) {
                foreach ($tags as $tag) {
                    $query->orWhere('tags', 'like', '%' . trim($tag) . '%');
                }
            });
    }

    public static function topVideos($limit = 3)
    {
        return self::orderByDesc('view')
            ->take($limit)
            ->get(['name', 'view']);
    }

    public static function viewOverall()
    {
        return View::selectRaw('MONTH(created_at) as month, SUM(view) as total_views')
            ->whereNotNull('video_id')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total_views', 'month')
            ->mapWithKeys(function ($views, $month) {
                return [(int) $month => (int) $views ?? 0];
            });
    }
}
