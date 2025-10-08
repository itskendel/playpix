@extends('layouts.client')

@section('content')
    <div class="max-w-7xl mx-auto lg:py-20 p-2">
        <div class="grid md:grid-cols-3 gap-12 mb-16">
            <!-- Profile Card -->
            <div class="md:col-span-1 relative">
                <div class="bg-gray-900 rounded-lg overflow-hidden shadow-lg">
                    <!-- Profile Image with Overlay -->
                    <div class="relative">
                        <img src="{{ $character->profile_path }}" alt="" class="w-full aspect-square object-cover" />

                        <div class="absolute inset-0 bg-gradient-to-t from-black/100 via-black/30 to-transparent"></div>

                        <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                            @php
                                use Illuminate\Support\Str;
                            @endphp

                            <h3 class="text-2xl font-bold mb-4">
                                {{ Str::before($character->name, ' ') }}'s Profile
                            </h3>

                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between border-b border-white/20 pb-1">
                                    <span class="text-gray-200">Full Name:</span>
                                    <span class="font-semibold">{{ $character->name }}</span>
                                </div>
                                <div class="flex justify-between border-b border-white/20 pb-1">
                                    <span class="text-gray-200">Age:</span>
                                    <span class="font-semibold">{{ $character->age }} years old</span>
                                </div>
                                <div class="flex justify-between border-b border-white/20 pb-1">
                                    <span class="text-gray-200">Birthday:</span>
                                    <span class="font-semibold">{{ $character->birthdate }}</span>
                                </div>
                                <div class="flex justify-between border-b border-white/20 pb-1">
                                    <span class="text-gray-200">Favorite Color:</span>
                                    <span class="font-semibold">{{ $character->favorite_color }}</span>
                                </div>
                                <div class="flex justify-between border-b border-white/20 pb-1">
                                    <span class="text-gray-200 line-clamps-1">Hobbies:</span>
                                    <span class="font-semibold">{{ $character->hobbies }}</span>
                                </div>
                                <div class="flex justify-between border-b border-white/20 pb-1">
                                    <span class="text-gray-200 line-clamps-1">Best Friends:</span>
                                    <span class="font-semibold">{{ $character->bestfriends }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stats below image -->
                    <div class="px-6 pb-6 pt-4 bg-gray-950">
                        <h4 class="font-semibold mb-3 text-white">{{ Str::before($character->name, ' ') }}'s Stats</h4>
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between text-xs mb-1 text-gray-300">
                                    <span>Videos</span>
                                    <span>{{ $character->videos->count() }}</span>
                                </div>
                                <div class="bg-gray-800 h-2 rounded-full overflow-hidden">
                                    <div class="bg-red-600 h-full w-[85%]"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs mb-1 text-gray-300">
                                    <span>Photos</span>
                                    <span>{{ $character->photos->count() }}</span>
                                </div>
                                <div class="bg-gray-800 h-2 rounded-full overflow-hidden">
                                    <div class="bg-pink-500 h-full w-[95%]"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="md:col-span-2">
                <!-- Personality -->
                <div class="mb-10">
                    <h2 class="text-3xl font-bold font-heading mb-6">About</h2>
                    <p class="text-gray-300 leading-relaxed mb-4">
                        {{ $character->about }}
                    </p>
                </div>

                <div class="">
                    <h2 class="text-3xl font-bold font-heading mb-6">Photos</h2>

                    <div class="flex flex-wrap gap-4">
                        @foreach ($character->photos()->limit(5)->get() as $photo)
                            <div class="w-1/2 md:w-1/3 lg:w-1/4 p-2">
                                <img src="{{ $photo->image_path }}"
                                    class="w-auto h-48 object-cover rounded-lg shadow-md hover:scale-105 transition" />
                            </div>
                        @endforeach

                        <div class="w-1/2 md:w-1/3 lg:w-1/4 p-2">
                            <a href=""
                                class="relative flex items-center justify-center w-full h-48 rounded-lg shadow-md bg-gradient-to-br from-gray-200 via-gray-300 to-gray-400 text-gray-800 font-semibold text-lg hover:from-gray-300 hover:to-gray-500 transition">
                                <span class="z-10">+ More</span>
                                <div class="absolute inset-0 bg-black/20 rounded-lg"></div>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="mb-16">
            <h2 class="text-3xl font-bold font-heading mb-6">Videos</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($character->videos as $video)
                    <a href="/watching/{{ $video->id }}" class="group">
                        <div class="relative aspect-video bg-gray-800 rounded overflow-hidden mb-2">
                            <img src="{{ $video->thumbnail_path }}" alt=""
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                            <div
                                class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <div class="bg-white/90 rounded-full w-14 h-14 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                </div>
                            </div>
                            <span class="absolute bottom-2 right-2 bg-black/70 px-2 py-1 text-xs rounded">{{ $video->length }}</span>
                        </div>
                        <h4 class="font-semibold text-sm">{{ $video->caption }}</h4>
                        <p class="text-xs text-gray-400">{{ $video->created_at->format('F d, Y') }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
