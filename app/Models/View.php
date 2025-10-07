<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class View extends Model
{
    /** @use HasFactory<\Database\Factories\ViewFactory> */
    use HasFactory;

    protected $fillable = [
        'video_id',
        'photo_id',
        'view'
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }
}
