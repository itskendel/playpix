<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Photo;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Client extends Controller
{
    public function showProfile()
    {
        $user = Auth::user() ?? User::whereHas('watchers')->first();
        $watchers = $user->watchers()->get();

        return view('client.whos_watching', compact('watchers'));
    }

    public function selectProfile($profile_id)
    {
        session(['active_profile' => $profile_id]);

        return redirect()->route('client.videos');
    }

    public function showVideos()
    {
        $characters = Character::whereHas('videos')->get();
        $videos = Video::featured();

        return view('client.videos', compact('characters', 'videos'));
    }

    public function showVideo($id)
    {
        $video = Video::find($id);
        $video->increment('view');
        $video->video_views()->create([
            'view'  =>  1
        ]);

        return view('client.watching', compact('video'));
    }

    public function showPhotos()
    {
        $characters = Character::whereHas('photos')->get();

        return view('client.photos', compact('characters'));
    }

    public function showCast($id)
    {
        $character = Character::find($id);

        return view('client.character', compact('character'));
    }

    public function likeVideo($id)
    {
        try {
            $video = Video::find($id);
            $video->likeVideos()->create([
                'watcher_id' => session('active_profile')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return redirect()->back();
        }

        return redirect()->back();
    }

    public function listVideo($id)
    {
        try {
            $video = Video::find($id);
            $video->listVideos()->create([
                'watcher_id' => session('active_profile')
            ]);
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return redirect()->back();
        }

        return redirect()->back();
    }
}
