<x-app-layout>
    <x-slot name="header">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center text-gray-400">
                <li class="flex items-center text-sm">
                    <a href="{{ route('admin.video_management.index') }}"
                        class="hover:text-white transition-colors">Video</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm">
                    <a href="#" class="hover:text-white transition-colors">{{ ucfirst($video->name) }}</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm text-white">Info</li>
            </ol>
        </nav>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Responsive grid: 1 column on mobile, 2 on tablet, 3 on desktop --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Video Info --}}
            <div class="col-span-1 md:col-span-2 lg:col-span-3">
                <h1 class="text-2xl sm:text-3xl text-white font-bold break-words">
                    {{ ucfirst($video->name) }}
                </h1>
                <p class="text-sm text-white/50 font-normal mt-1">{{ $video->caption }}</p>
            </div>

            {{-- Main Video Player --}}
            <div class="col-span-1 md:col-span-2">
                <div class="relative w-full h-56 sm:h-72 md:h-96 lg:h-[500px] rounded-lg bg-black overflow-hidden">
                    <video id="videoPlayer" class="w-full h-full object-cover"
                        poster="{{ asset('storage/' . $video->thumbnail_path) }}" controls autoplay>
                        <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>

                {{-- Video Metadata --}}
                <div class="space-y-3 text-sm mt-6">
                    <div class="flex flex-col sm:flex-row sm:items-center">
                        <span class="text-gray-500 w-32 shrink-0">Featuring:</span>
                        <a href="{{ route('admin.cast_management.show', $video->character->id) }}"
                            class="text-white hover:text-red-600">{{ $video->character->name }}</a>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center">
                        <span class="text-gray-500 w-32 shrink-0">Tags:</span>
                        <span class="text-white">{{ $video->tags }}</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center">
                        <span class="text-gray-500 w-32 shrink-0">Captured:</span>
                        <span class="text-white">{{ $video->created_at->format('F d, Y') }}</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center">
                        <span class="text-gray-500 w-32 shrink-0">Location:</span>
                        <span class="text-white">{{ $video->location }}</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center">
                        <span class="text-gray-500 w-32 shrink-0">Views:</span>
                        <span class="text-white">{{ number_format($video->view ?? 0) }}</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center">
                        <span class="text-gray-500 w-32 shrink-0">Likes:</span>
                        <span class="text-white">{{ $video->likeVideos->count() }}</span>
                    </div>
                </div>
            </div>

            {{-- Side Section: Related and More --}}
            <div class="col-span-1 space-y-6">
                {{-- Related Videos --}}
                <div class="bg-slate-800 rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-white mb-3">Related Videos</h2>
                    @forelse($video->related()->take(3)->get() as $related)
                        <a href="{{ route('admin.video_management.show', $related->id) }}"
                            class="flex items-center gap-3 mb-3 hover:bg-slate-700 p-2 rounded transition">
                            <img src="{{ $related->thumbnail_path }}" alt=""
                                class="w-20 h-12 object-cover rounded">
                            <div class="min-w-0">
                                <p class="text-sm text-white font-medium truncate">{{ $related->name }}</p>
                                <span class="text-xs text-gray-400">{{ $related->character->name }}</span>
                            </div>
                        </a>
                    @empty
                        <p class="text-gray-500 text-sm">No related videos found.</p>
                    @endforelse
                </div>

                {{-- More from Cast --}}
                <div class="bg-slate-800 rounded-lg p-4">
                    <h2 class="text-lg font-semibold text-white mb-3">More from {{ $video->character->name }}</h2>
                    @forelse($video->more()->get() as $more)
                        <a href="{{ route('admin.video_management.show', $more->id) }}"
                            class="flex items-center gap-3 mb-3 hover:bg-slate-700 p-2 rounded transition">
                            <img src="{{ $more->thumbnail_path }}" alt=""
                                class="w-20 h-12 object-cover rounded">
                            <div class="min-w-0">
                                <p class="text-sm text-white font-medium truncate">{{ $more->name }}</p>
                                <span class="text-xs text-gray-400">{{ $more->created_at->format('M d, Y') }}</span>
                            </div>
                        </a>
                    @empty
                        <p class="text-gray-500 text-sm">No more videos available.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
