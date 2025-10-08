<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Watcher extends Model
{
    /** @use HasFactory<\Database\Factories\WatcherFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nickname',
        'profile_img',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function listVideos()
    {
        return $this->hasMany(ListVideo::class);
    }

    public function likeVideos()
    {
        return $this->hasMany(LikeVideo::class);
    }
}
