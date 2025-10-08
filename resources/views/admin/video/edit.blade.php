<x-app-layout>
    <x-slot name="header">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center text-gray-400">
                <li class="flex items-center text-sm">
                    <a href="{{ route('admin.video_management.index') }}" class="hover:text-white transition-colors">Videos</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm text-white">
                    Edit
                </li>
            </ol>
        </nav>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <form action="{{ route('admin.video_management.update', $video->id) }}" method="POST" enctype="multipart/form-data" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="bg-gray-800 rounded-xl p-6 lg:px-10">
                <!-- Header -->
                <div class="mb-5">
                    <h1 class="text-2xl font-bold text-white mb-2">Update Video</h1>
                    <p class="text-gray-400 text-sm">
                        Fill out the details below to add a new video. All fields marked with an asterisk () are required.
                    </p>
                </div>

                <!-- Form Grid -->
                <div class="grid lg:grid-cols-2 gap-3">
                    <div class="col-span-2">
                        <label for="name" class="label">Title </label>
                        <input type="text" id="name" name="name" class="input-text" value="{{ $video->name }}" placeholder="{{ $video->name }}" required autocomplete="off">
                    </div>

                    <div class="col-span-2">
                        <label for="cast_id" class="label">Cast </label>
                        <select name="cast_id" id="cast_id" class="input-text" required autocomplete="off">
                            @foreach ($casts as $cast)
                                <option value="{{ $cast->id }}" {{ $video->character_id == $cast->id ? 'selected' : '' }}>{{ $cast->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-span-1">
                        <label for="tags" class="label">Tags </label>
                        <input type="text" id="tags" name="tags" class="input-text" value="{{ $video->tags }}" placeholder="{{ $video->tags }}" required autocomplete="off">
                        <p class="italic text-white/50 text-xs mt-1">Separate tags by commas</p>
                    </div>

                    <div class="col-span-1">
                        <label for="location" class="label">Location </label>
                        <input type="text" id="location" name="location" class="input-text" value="{{ $video->location }}" placeholder="{{ $video->location }}" required autocomplete="off">
                    </div>

                    <div class="col-span-2">
                        <label for="video" class="label">Video File (optional) </label>
                        <input type="file" id="video" name="video" accept="video/*" class="input-file relative" autocomplete="off">
                    </div>

                    <div class="col-span-2">
                        <label for="thumbnail" class="label">Thumbnail (optional) </label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="input-file relative" autocomplete="off">
                    </div>

                    <div class="col-span-2">
                        <label for="caption" class="label">Caption </label>
                        <textarea name="caption" id="caption" rows="2" class="input-text resize-none" placeholder="{{ $video->caption }}" required autocomplete="off">{{ $video->caption }}</textarea>
                    </div>

                    <input type="hidden" id="length" name="length">

                    <script>
                        document.getElementById('video').addEventListener('change', function(event) {
                            const file = event.target.files[0];
                            if (!file) return;

                            const videoElement = document.createElement('video');
                            videoElement.preload = 'metadata';

                            videoElement.onloadedmetadata = function() {
                                window.URL.revokeObjectURL(videoElement.src);

                                const duration = videoElement.duration;
                                const hours = Math.floor(duration / 3600);
                                const minutes = Math.floor((duration % 3600) / 60);
                                const seconds = Math.floor(duration % 60);

                                const formatted = [
                                    hours.toString().padStart(2, '0'),
                                    minutes.toString().padStart(2, '0'),
                                    seconds.toString().padStart(2, '0')
                                ].join(':');

                                document.getElementById('length').value = formatted;
                            };

                            videoElement.src = URL.createObjectURL(file);
                        });
                    </script>
                </div>

                <!-- Submit Button Section -->
                <div class="mt-8 pt-4 border-t border-gray-700 flex justify-end gap-2">
                    <a href="{{ route('admin.video_management.index') }}" class="btn-black">
                        Cancel
                    </a>
                    <button type="submit" class="btn-blue">
                        Update Video
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
