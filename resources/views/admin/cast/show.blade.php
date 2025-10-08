<x-app-layout>
    <x-slot name="header">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center text-gray-400">
                <li class="flex items-center text-sm">
                    <a href="{{ route('admin.cast_management.index') }}"
                        class="hover:text-white transition-colors">Cast</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm">
                    <span class="hover:text-white transition-colors">Info</span>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm text-white">
                    {{ $cast->name }}
                </li>
            </ol>
        </nav>
    </x-slot>

    <div class="mt-6 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-10">
            <!-- Cast Info -->
            <div class="rounded-xl grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Profile -->
                <div class="relative rounded-lg overflow-hidden shadow-md">
                    <img src="{{ $cast->profile_path }}" class="w-full h-full object-cover brightness-75"
                        alt="{{ $cast->name }}">

                    <div class="absolute inset-0 bg-black/40 flex flex-col justify-end p-5">
                        <h1 class="text-2xl font-bold text-white">{{ $cast->name }}</h1>
                        <p class="text-gray-300 text-sm">Videos: {{ $cast->videos->count() }}</p>
                        <p class="text-gray-300 text-sm">Photos: {{ $cast->photos->count() }}</p>
                    </div>
                </div>

                <!-- Details -->
                <div class="space-y-4">
                    <h1 class="text-2xl font-bold text-white mb-3">Cast Information</h1>

                    <div>
                        <h2 class="text-gray-400 text-xs uppercase tracking-wide">Name</h2>
                        <p class="text-white font-semibold text-lg">{{ $cast->name }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h2 class="text-gray-400 text-xs uppercase tracking-wide">Birthdate</h2>
                            <p class="text-white">
                                {{ $cast->birthdate ? \Carbon\Carbon::parse($cast->birthdate)->format('F d, Y') : 'N/A' }}
                            </p>
                        </div>

                        <div>
                            <h2 class="text-gray-400 text-xs uppercase tracking-wide">Age</h2>
                            <p class="text-white">{{ $cast->age ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-gray-400 text-xs uppercase tracking-wide">Favorite Color</h2>
                        <p class="text-white">{{ $cast->favorite_color ?: 'N/A' }}</p>
                    </div>

                    <div>
                        <h2 class="text-gray-400 text-xs uppercase tracking-wide">Hobbies</h2>
                        <p class="text-white">{{ $cast->hobbies ?: 'N/A' }}</p>
                    </div>

                    <div>
                        <h2 class="text-gray-400 text-xs uppercase tracking-wide">Best Friends</h2>
                        <p class="text-white">{{ $cast->bestfriends ?: 'N/A' }}</p>
                    </div>

                    @if ($cast->about)
                        <div>
                            <h2 class="text-gray-400 text-xs uppercase tracking-wide mb-1">About</h2>
                            <p class="text-gray-300 text-sm leading-relaxed bg-gray-700/60 p-3 rounded-lg">
                                {{ $cast->about }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Photos Section -->
            <div class="space-y-4">
                <h1 class="text-white text-xl font-bold">Photos</h1>

                @if ($cast->photos->isEmpty())
                    <p class="text-gray-400 text-sm">No photos available.</p>
                @else
                    <div class="flex gap-3 overflow-x-auto scrollbar-hide">
                        @foreach ($cast->photos as $photo)
                            <div class="relative flex-shrink-0 w-48 h-72 rounded-lg overflow-hidden group">
                                <img src="{{ $photo->image_path }}"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500"
                                    alt="{{ $photo->caption ?? 'Cast Photo' }}">
                                <div
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-end p-2">
                                    <p class="text-white text-xs truncate">{{ $photo->caption ?? 'Untitled' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Videos Section -->
            <div class="space-y-4">
                <h1 class="text-white text-xl font-bold">Videos</h1>

                @if ($cast->videos->isEmpty())
                    <p class="text-gray-400 text-sm">No videos available.</p>
                @else
                    <div class="flex gap-3 overflow-x-auto scrollbar-hide">
                        @foreach ($cast->videos as $video)
                            <a href="" class="relative flex-shrink-0 w-64 h-40 rounded-lg overflow-hidden group">
                                <img src="{{ $video->thumbnail_path ?? '/images/default-thumbnail.jpg' }}"
                                    class="w-full h-full object-cover brightness-75 group-hover:brightness-50 transition"
                                    alt="{{ $video->name }}">
                                <div
                                    class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                                        class="w-10 h-10 text-white">
                                        <path
                                            d="M4.5 5.653c0-1.426 1.54-2.33 2.778-1.62l11.54 6.347a1.875 1.875 0 010 3.24L7.278 19.967A1.875 1.875 0 014.5 18.347V5.653z" />
                                    </svg>
                                </div>
                                <div class="absolute bottom-0 left-0 w-full bg-black/50 p-2">
                                    <p class="text-white text-sm font-medium truncate">{{ $video->name }}</p>
                                    <p class="text-gray-300 text-xs">
                                        {{ $video->length }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
