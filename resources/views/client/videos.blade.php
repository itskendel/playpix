@extends('layouts.client')

@section('content')
    <!-- Hero Section -->
    <div class="flex flex-nowrap gap-2 overflow-x-auto h-screen scrollbar-hide snap-x snap-mandatory">=
        @foreach ($videos as $video)
            <section class="relative h-full w-screen flex-shrink-0 snap-center">
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/70 to-transparent z-10"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent z-10"></div>

                <img src="{{ $video->thumbnail_path }}" alt="" class="w-full h-full object-cover" />

                <div class="absolute inset-0 z-20 flex items-center px-8 md:px-16">
                    <div class="max-w-xl">
                        <h2 class="text-5xl md:text-5xl font-bold font-heading mb-4">{{ $video->caption }}</h2>
                        <p class="text-sm mb-6">{{ $video->character->name }}'s featured video</p>

                        <div class="flex gap-4">
                            <a href="{{ route('client.video', $video->id) }}"
                                class="bg-red-800 text-white px-8 py-3 rounded text-sm font-medium hover:bg-red-900 transition flex items-center gap-2">
                                WATCH
                            </a>

                            <a href="{{ route('client.list_video', $video->id) }}"
                                class="bg-white/10 hover:bg-white/20 p-3 rounded-full transition" title="Add to My List">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                            </a>

                            <a href="{{ route('client.like_video', $video->id) }}"
                                class="bg-white/10 hover:bg-white/20 p-3 rounded-full transition" title="Like">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="absolute lg:bottom-40 bottom-10 left-1/2 transform -translate-x-1/2 z-30 animate-bounce">
                    <svg class="w-8 h-8 text-white opacity-80" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
            </section>
        @endforeach
    </div>

    <!-- Content Rows -->
    <div class="px-8 md:px-16 lg:-mt-40 relative z-30 space-y-12 pb-20">
        @foreach ($characters as $cast)
            <div class="memory-row">
                <h3 class="text-2xl font-semibold mb-4 font-heading">{{ $cast->name }}</h3>
                <div class="flex no-wrap gap-4 overflow-x-auto scrollbar-hide pb-4">

                    @foreach ($cast->videos as $video)
                        <a href="{{ route('client.video', $video->id) }}"
                            class="min-w-[200px] md:min-w-[300px] aspect-video bg-gray-800 rounded hover:scale-105 transition-transform cursor-pointer relative group">
                            <img src="{{ $video->thumbnail_path }}" alt=""
                                class="w-full h-full object-cover rounded" />
                            <div
                                class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                            <div class="absolute bottom-2 right-2 bg-black/70 px-2 py-1 rounded text-xs">{{ $video->length }}</div>
                        </a>
                    @endforeach

                </div>
            </div>
        @endforeach
    </div>
@endsection
