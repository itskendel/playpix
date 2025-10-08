<div class="h-screen content-center">
    <div class="max-w-7xl mx-auto lg:bg-gray-950 lg:p-10 p-4 rounded-xl">
        <div class="grid lg:grid-cols-2 gap-4">
            <div>
                <h1 class="text-4xl text-white font-medium">Watcher</h1>
                <p class="text-sm mt-2 text-white/80">Create a new watcher to personalize settings and keep track of
                    activity your way.</p>
            </div>

            <form wire:submit="save" class="space-y-7 lg:px-10">
                <div>
                    <label for="nickname" class="label">Nickname</label>
                    {{-- Use wire:model.blur to validate only when user leaves the input --}}
                    <input type="text" id="nickname" wire:model.blur="nickname" class="input-text">
                    @error('nickname')
                        <span class="error text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="image" class="label">Profile</label>
                    <input type="file" id="image" wire:model="image" accept="image/*" class="input-file">
                    @error('image')
                        <span class="error text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-5">
                    <a href="{{ route('client.profile_list') }}" class="btn-black" wire:navigate>
                        cancel
                    </a>

                    <button type="submit" class="btn-blue" wire:loading.attr="disabled">
                        {{-- Show a spinner or different text during submission --}}
                        <span wire:loading.remove wire:target="save">
                            save
                        </span>
                        <span wire:loading wire:target="save">
                            saving...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
