<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Photo;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminPhoto extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $photos = Photo::query()
            ->when($search, function ($query, $search) {
                $query->whereHas('character', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                    ->orWhere('caption', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            })
            ->orderByDesc('created_at')
            ->paginate(7)
            ->withQueryString();

        return view('admin.photo.index', compact('photos', 'search'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $casts = Character::all();

        return view('admin.photo.create', compact('casts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'character_id'      =>  'required|exists:characters,id',
            'photo'             =>  'required|image',
            'location'          =>  'required',
            'tags'              =>  'required',
            'caption'           =>  'required'
        ]);

        try {
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('photos', 'public');
            } else {
                throw new Exception('Empty photo. Submit again.');
            }

            Photo::create([
                'character_id'      =>  $request->character_id,
                'image_path'        =>  $path,
                'location'          =>  $request->location,
                'tags'              =>  $request->tags,
                'caption'           =>  $request->caption
            ]);

            return redirect()
                ->route('admin.photo_management.index')
                ->with('success', 'Storing photo successfull.');
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return redirect()
                ->back()
                ->with(['error' => 'Storing photo unsucessfull. Error: ' . $th->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $photo = Photo::find($id);

        return view('admin.photo.show', compact('photo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $casts = Character::all();
        $photo = Photo::find($id);

        return view('admin.photo.edit', compact('casts', 'photo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'character_id'      =>  'required|exists:characters,id',
            'photo'             =>  'nullable|image',
            'location'          =>  'required',
            'tags'              =>  'required',
            'caption'           =>  'required'
        ]);

        try {
            $photo = Photo::find($id);

            if ($request->hasFile('photo')) {
                Storage::disk('public')->delete($photo->image_path);
                $path = $request->file('photo')->store('photos', 'public');
                $photo->update(['image_path' => $path]);
            }

            $photo->update([
                'character_id'      =>  $request->character_id,
                'location'          =>  $request->location,
                'tags'              =>  $request->tags,
                'caption'           =>  $request->caption
            ]);

            return redirect()
                ->route('admin.photo_management.index')
                ->with('success', 'Photo has been updated.');
        } catch (\Throwable $th) {
            Log::error($th->getMessage());

            return redirect()
                ->back()
                ->with(['error' => 'Error: ' . $th->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            Photo::find($id)->delete();

            return redirect()
                ->back()
                ->with('success', 'Photo has been removed.');
        } catch (\Throwable $th) {
            Log::error($th->getMessage());

            return redirect()
                ->back()
                ->with(['error' => 'Something went wrong. Try again.']);
        }
    }
}
