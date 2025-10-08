<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Video;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminVideo extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $videos = $search ? Video::search($search)->paginate(7) : Video::paginate(7);;

        return view('admin.video.index', compact('videos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $casts = Character::all();

        return view('admin.video.create', compact('casts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cast_id' => 'required|exists:characters,id',
            'name' => 'required|string|max:255',
            'caption' => 'required|string|max:1000',
            'location' => 'required|string',
            'tags' => 'required|string|max:255',
            'length' => 'required|string',
            'video' => 'required|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-matroska',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png'
        ]);

        try {
            if (!$request->hasFile('video') || !$request->hasFile('thumbnail')) {
                throw new Exception('Video and thumbnail files are required.');
            }

            $video_path = $request->file('video')->store('videos', 'public');
            $thumbnail_path = $request->file('thumbnail')->store('thumbnails', 'public');

            if (!$video_path || !$thumbnail_path) {
                throw new Exception('File upload failed.');
            }

            Video::create([
                'character_id'      => $request->cast_id,
                'name'              => $request->name,
                'caption'           => $request->caption,
                'location'          => $request->location,
                'tags'              => $request->tags,
                'length'            => $request->length,
                'video_path'        => $video_path,
                'thumbnail_path'    => $thumbnail_path,
                'view'              => 0
            ]);

            return redirect()
                ->route('admin.video_management.index')
                ->with('success', 'Video uploaded successfully!');
        } catch (\Throwable $th) {
            Log::error('Video Upload Error: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Failed to upload video. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $video = Video::find($id);

        return view('admin.video.show', compact('video'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $casts = Character::all();
        $video = Video::find($id);

        return view('admin.video.edit', compact('casts', 'video'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'cast_id'       => 'required|exists:characters,id',
            'name'          => 'required|string|max:255',
            'caption'       => 'required|string|max:1000',
            'location'      => 'required|string',
            'tags'          => 'required|string|max:255',
            'length'        => 'nullable|string',
            'video'         => 'nullable|mimetypes:video/mp4,video/quicktime,video/x-msvideo,video/x-matroska',
            'thumbnail'     => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        try {
            $video = Video::findOrFail($id);

            // Update base fields first
            $video->update([
                'character_id'  => $request->cast_id,
                'name'          => $request->name,
                'caption'       => $request->caption,
                'location'      => $request->location,
                'tags'          => $request->tags,
            ]);

            // Handle new video upload
            if ($request->hasFile('video')) {
                if ($video->video_path && Storage::disk('public')->exists($video->video_path)) {
                    Storage::disk('public')->delete($video->video_path);
                }

                $video_path = $request->file('video')->store('videos', 'public');
                $video->update(
                    [
                        'video_path'    => $video_path,
                        'length'        => $request->length,
                    ]
                );
            }

            // Handle new thumbnail upload
            if ($request->hasFile('thumbnail')) {
                if ($video->thumbnail_path && Storage::disk('public')->exists($video->thumbnail_path)) {
                    Storage::disk('public')->delete($video->thumbnail_path);
                }

                $thumbnail_path = $request->file('thumbnail')->store('thumbnails', 'public');
                $video->update(['thumbnail_path' => $thumbnail_path]);
            }

            return redirect()
                ->route('admin.video_management.index')
                ->with('success', 'Video updated successfully');
        } catch (\Throwable $th) {
            Log::error('Video update failed: ' . $th->getMessage());

            return back()
                ->with('error', 'Video update failed. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $video = Video::find($id);
        $video->delete();

        return redirect()->back()->with('success', 'Video removed successfully!');
    }
}
