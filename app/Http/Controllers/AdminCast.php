<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminCast extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $casts =  $search ? Character::search($search)->paginate(8) : Character::paginate(8);

        return view('admin.cast.index', compact('casts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cast.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'profile_image'     => 'required|image|mimes:jpeg,png,jpg,gif',
            'about'             => 'required|string',
            'birthdate'         => 'required|date',
            'favorite_color'    => 'required|string',
            'hobbies'           => 'required|string',
            'bestfriends'       => 'required|string',
        ]);

        try {
            if ($request->hasFile('profile_image')) {
                $path = $request->file('profile_image')->store('casts', 'public');
            }

            Character::create([
                'name' => $request->name,
                'profile_path' => $path ?? null,
                'about' => $request->about,
                'birthdate' => $request->birthdate,
                'favorite_color' => $request->favorite_color,
                'hobbies' => $request->hobbies,
                'bestfriends' => $request->bestfriends,
                'age' => $request->age
            ]);

            return redirect()->back()
                ->with('success', 'Cast member created successfully.');
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Failed to create cast member. ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $cast = Character::find($id);

        return view('admin.cast.show', compact('cast'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cast = Character::find($id);

        return view('admin.cast.edit', compact('cast'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $request->validate([
            'name'              => 'required|string|max:255',
            'profile_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'profile_path'      => 'required',
            'about'             => 'required|string',
            'birthdate'         => 'required|date',
            'favorite_color'    => 'required|string',
            'hobbies'           => 'required|string',
            'bestfriends'       => 'required|string',
        ]);

        try {
            $cast = Character::find($id);

            if ($request->hasFile('profile_image')) {
                Storage::disk('public')->delete($cast->profile_path);
                $path = $request->file('profile_image')->store('casts', 'public');
            }

            $cast->update([
                'name' => $request->name,
                'profile_path' => $path ?? $request->profile_path,
                'about' => $request->about,
                'birthdate' => $request->birthdate,
                'favorite_color' => $request->favorite_color,
                'hobbies' => $request->hobbies,
                'bestfriends' => $request->bestfriends,
                'age' => $request->age
            ]);

            return redirect()
                ->route('admin.cast_management.index')
                ->with('success', 'Cast update successfully!');
        } catch (\Throwable $th) {
            Log::info($th->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Cast uodate unsuccessfully!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $cast = Character::find($id);
        $cast->delete();

        return redirect()
            ->route('admin.cast_management.index')
            ->with('success', 'Cast removed successfully!');
    }
}
