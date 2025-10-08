<x-app-layout>
    <x-slot name="header">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center text-gray-400">
                <li class="flex items-center text-sm">
                    <a href="{{ route('admin.photo_management.index') }}"
                        class="hover:text-white transition-colors">Photo</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm text-white">
                    Create
                </li>
            </ol>
        </nav>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid lg:grid-cols-2 bg-slate-800 rounded-xl">
            <div class="col-span-1 p-7 lg:p-10 space-y-2">
                <h1 class="text-white text-2xl font-black">ADD NEW PHOTO</h1>
                <p class="text-white/50">Upload new image of casts.</p>
            </div>

            <div class="col-span-1 p-7 lg:p-10">
                <form action="{{ route('admin.photo_management.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST')

                    <div class="grid lg:grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label for="character_id" class="label">Casts</label>
                            <select name="character_id" id="character_id" required autocomplete="off" class="input-text">
                                <option value="" selected disable>Choose one</option>
                                @foreach ($casts as $cast)
                                    <option value="{{ $cast->id }}">{{ $cast->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-span-2">
                            <label for="photo" class="label">Photo</label>
                            <input type="file" id="photo" name="photo" required autocomplete="off" accept="image/*" class="input-file">
                        </div>

                        <div class="col-span-1">
                            <label for="location" class="label">Location</label>
                            <input type="text" id="location" name="location" required autocomplete="off" placeholder="e.g. Caloocan City" class="input-text">
                        </div>
                        
                        <div class="col-span-1">
                            <label for="tags" class="label">tags</label>
                            <input type="text" id="tags" name="tags" required autocomplete="off" placeholder="e.g. funny, memes, etc.." class="input-text">
                            <p class="text-xs text-white/50 italic mt-1">Note: separate by comma</p>
                        </div>

                        <div class="col-span-2">
                            <label for="caption" class="label">Caption</label>
                            <textarea name="caption" id="caption" rows="3" required autocomplete="off" placeholder="Type photo caption" class="resize-none input-text"></textarea>
                        </div>

                        <div class="col-span-2 flex justify-end mt-5 gap-2">
                            <a href="{{ route('admin.photo_management.index') }}" class="btn-black">Cancel</a>
                            <button type="submit" class="btn-blue">Add Photo</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
