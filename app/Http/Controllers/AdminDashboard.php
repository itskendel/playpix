<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Photo;
use App\Models\Video;
use Illuminate\Http\Request;

class AdminDashboard extends Controller
{
    public function index()
    {
        $topCharacters = Character::topCharacters();
        $topVideos = Video::topVideos();
        $topPhotos = Photo::topPhotos();
        $overallViews = Video::viewOverall();

        return view('dashboard', compact('topCharacters', 'topVideos', 'topPhotos', 'overallViews'));
    }
}
