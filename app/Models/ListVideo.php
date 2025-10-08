<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListVideo extends Model
{
    /** @use HasFactory<\Database\Factories\ListVideoFactory> */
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
