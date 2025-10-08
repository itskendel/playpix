<?php

namespace App\Livewire;

use App\Models\Watcher;
use Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class FormAddProfile extends Component
{
    use WithFileUploads;

    public $nickname;
    public $image;

    protected $rules = [
        'nickname' => 'required|string|max:50',
        'image' => 'nullable|image|max:2048',
    ];

    public function save()
    {
        $this->validate();

        try {
            if ($this->image) {
                $path = $this->image->store('watcher', 'public');
            }

            $watcherData = [
                'user_id'     => Auth::id(),
                'nickname'    => $this->nickname,
                'profile_img' => $path ?? null,
            ];

            Watcher::create($watcherData);

            session()->flash('success', 'New watcher added successfully!');
           
            return redirect()->route('client.profile_list');
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            session()->flash('error', 'Something went wrong while saving the profile.');
        }
    }

    public function render()
    {
        return view('livewire.form-add-profile');
    }
}
