<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LikeVideo extends Model
{
    /** @use HasFactory<\Database\Factories\LikeVideoFactory> */
    use HasFactory;

    protected $fillable = [
        'watcher_id',
        'video_id',
    ];

    public function watcher()
    {
        return $this->belongsTo(Watcher::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
