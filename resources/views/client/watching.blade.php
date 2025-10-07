@extends('layouts.client')

@section('content')
    <style>
        .video-controls {
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .video-container:hover .video-controls {
            opacity: 1;
        }

        .progress-bar::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 16px;
            height: 16px;
            background: #dc2626;
            cursor: pointer;
            border-radius: 50%;
        }

        .progress-bar::-moz-range-thumb {
            width: 16px;
            height: 16px;
            background: #dc2626;
            cursor: pointer;
            border-radius: 50%;
            border: none;
        }
    </style>

    <div class="relative mt-20">
        <!-- Video Player Section -->
        <section class="relative video-container">
            <!-- Video Player -->
            <div class="relative w-full lg:h-[800px] aspect-square bg-black">
                <video id="videoPlayer" class="w-full h-full" poster="{{ $video->thumbnail_path }}">
                    <source src="{{ asset('videos/Recording 2025-10-01 203137.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>

                <!-- Video Controls Overlay -->
                <div class="video-controls absolute inset-0 bg-gradient-to-t from-black/90 via-transparent to-black/50">

                    <!-- Center Play Button -->
                    <div class="absolute inset-0 flex items-center justify-center">
                        <button id="playPauseBtn"
                            class="bg-black/20 hover:bg-black/30 backdrop-blur-sm rounded-full w-20 h-20 flex items-center justify-center transition-all">
                            <svg id="playIcon" class="w-10 h-10" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                            <svg id="pauseIcon" class="w-10 h-10 hidden" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z" />
                            </svg>
                        </button>
                    </div>

                    <!-- Bottom Controls -->
                    <div class="absolute bottom-0 left-0 right-0 p-6">
                        <!-- Progress Bar -->
                        <div class="mb-4">
                            <input type="range" id="progressBar"
                                class="progress-bar w-full h-1 bg-gray-600 rounded-lg appearance-none cursor-pointer"
                                min="0" max="100" value="0">
                        </div>

                        <!-- Control Buttons -->
                        <div class="flex items-center flex-wrap justify-between">
                            <div class="flex items-center gap-4">
                                <button id="playPauseBtnSmall" class="hover:text-gray-300">
                                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z" />
                                    </svg>
                                </button>
                                <button id="rewindBtn" class="hover:text-gray-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0019 16V8a1 1 0 00-1.6-.8l-5.333 4zM4.066 11.2a1 1 0 000 1.6l5.334 4A1 1 0 0011 16V8a1 1 0 00-1.6-.8l-5.334 4z" />
                                    </svg>
                                </button>
                                <button id="forwardBtn" class="hover:text-gray-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11.933 12.8a1 1 0 000-1.6L6.6 7.2A1 1 0 005 8v8a1 1 0 001.6.8l5.333-4zM19.933 12.8a1 1 0 000-1.6l-5.333-4A1 1 0 0013 8v8a1 1 0 001.6.8l5.333-4z" />
                                    </svg>
                                </button>
                                <div class="flex items-center gap-2">
                                    <button id="volumeBtn" class="hover:text-gray-300">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z" />
                                        </svg>
                                    </button>
                                    <input type="range" id="volumeBar"
                                        class="w-20 h-1 bg-gray-600 rounded-lg appearance-none cursor-pointer"
                                        min="0" max="100" value="100">
                                </div>
                                <span id="timeDisplay" class="text-sm">0:00 / 2:34</span>
                            </div>

                            <div class="flex items-center gap-4">
                                <button class="hover:text-gray-300" title="Download">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </button>
                                <button id="fullscreenBtn" class="hover:text-gray-300" title="Fullscreen">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Video Details Section -->
        <div class="max-w-7xl mx-auto px-8 py-12">
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Main Info -->
                <div class="md:col-span-2">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <h2 class="text-3xl font-bold font-heading mb-2">{{ $video->name }}</h2>
                            <div class="flex items-center gap-4 text-gray-400 text-sm mb-4">
                                <span class="text-green-500 font-semibold">{{ $video->view }} views</span>
                                <span>{{ $video->created_at->format('Y') }}</span>
                                <span class="border border-gray-500 px-2 py-0.5 text-xs">HD</span>
                            </div>
                        </div>
                        <div class="flex gap-2">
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

                    <p class="text-gray-300 mb-6 leading-relaxed">
                        {{ $video->caption }}
                    </p>

                    <div class="space-y-3 text-sm">
                        <div class="flex">
                            <span class="text-gray-500 w-32">Featuring:</span>
                            <a href="{{ route('client.cast', $video->character->id) }}"
                                class="text-white hover:text-red-600">{{ $video->character->name }}</a>
                        </div>
                        <div class="flex">
                            <span class="text-gray-500 w-32">Tags:</span>
                            <span class="text-white">{{ $video->tags }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-500 w-32">Captured:</span>
                            <span class="text-white">{{ $video->created_at->format('F d, Y') }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-500 w-32">Location:</span>
                            <span class="text-white">{{ $video->location }}</span>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div>
                    <h3 class="text-xl font-semibold font-heading mb-4">More From {{ $video->character->name }}</h3>
                    <div class="space-y-4">
                        @foreach ($video->more as $more)
                            <a href="{{ route('client.video', $more->id) }}" class="flex gap-3 group">
                                <div class="relative w-32 aspect-video bg-gray-800 rounded overflow-hidden flex-shrink-0">
                                    <img src="{{ $more->thumbnail_path }}" alt=""
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                                    <div
                                        class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-sm mb-1 group-hover:text-gray-300 line-clamp-2">{{ $more->caption }}
                                    </h4>
                                    <p class="text-xs text-gray-400">{{ $more->length }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Memories -->
        <div class="max-w-7xl mx-auto px-8 pb-20">
            <h3 class="text-2xl font-semibold font-heading mb-6">More Like This</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($video->related()->limit(4)->get() as $related)
                    <a href="{{ route('client.video', $related->id) }}" class="group">
                        <div class="relative aspect-video bg-gray-800 rounded overflow-hidden mb-2">
                            <img src="{{ $related->thumbnail_path }}" alt=""
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform" />
                            <div
                                class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                            <span class="absolute bottom-2 right-2 bg-black/70 px-2 py-1 text-xs rounded">{{ $related->length }}</span>
                        </div>
                        <h4 class="font-semibold text-sm">{{ $related->caption }}</h4>
                        <p class="text-xs text-gray-400 mt-1">Featuring: {{ $related->character->name }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        const video = document.getElementById('videoPlayer');
        const playPauseBtn = document.getElementById('playPauseBtn');
        const playPauseBtnSmall = document.getElementById('playPauseBtnSmall');
        const playIcon = document.getElementById('playIcon');
        const pauseIcon = document.getElementById('pauseIcon');
        const progressBar = document.getElementById('progressBar');
        const volumeBar = document.getElementById('volumeBar');
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        const rewindBtn = document.getElementById('rewindBtn');
        const forwardBtn = document.getElementById('forwardBtn');
        const timeDisplay = document.getElementById('timeDisplay');
        const volumeBtn = document.getElementById('volumeBtn');

        // Helper to format time
        function formatTime(seconds) {
            const m = Math.floor(seconds / 60);
            const s = Math.floor(seconds % 60);
            return `${m}:${s.toString().padStart(2, '0')}`;
        }

        // Play/Pause functionality (big button)
        function togglePlayPause() {
            if (video.paused) {
                video.play();
                playIcon.classList.add('hidden');
                pauseIcon.classList.remove('hidden');
                playPauseBtnSmall.innerHTML =
                    `<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z" /></svg>`;
            } else {
                video.pause();
                playIcon.classList.remove('hidden');
                pauseIcon.classList.add('hidden');
                playPauseBtnSmall.innerHTML =
                    `<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z" /></svg>`;
            }
        }
        playPauseBtn.addEventListener('click', togglePlayPause);
        playPauseBtnSmall.addEventListener('click', togglePlayPause);

        // Update play/pause icons on video events
        video.addEventListener('play', () => {
            playIcon.classList.add('hidden');
            pauseIcon.classList.remove('hidden');
            playPauseBtnSmall.innerHTML =
                `<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z" /></svg>`;
        });
        video.addEventListener('pause', () => {
            playIcon.classList.remove('hidden');
            pauseIcon.classList.add('hidden');
            playPauseBtnSmall.innerHTML =
                `<svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z" /></svg>`;
        });

        // Progress bar
        video.addEventListener('timeupdate', () => {
            const progress = (video.currentTime / video.duration) * 100;
            progressBar.value = progress || 0;
            timeDisplay.textContent = `${formatTime(video.currentTime)} / ${formatTime(video.duration)}`;
        });

        progressBar.addEventListener('input', () => {
            const time = (progressBar.value / 100) * video.duration;
            video.currentTime = time;
        });

        // Volume control
        volumeBar.addEventListener('input', () => {
            video.volume = volumeBar.value / 100;
            updateVolumeIcon();
        });

        // Volume button mute/unmute
        function updateVolumeIcon() {
            if (video.muted || video.volume === 0) {
                volumeBtn.innerHTML =
                    `<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z"/><path d="M19 19L5 5" stroke="red" stroke-width="2"/></svg>`;
            } else {
                volumeBtn.innerHTML =
                    `<svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z" /></svg>`;
            }
        }
        volumeBtn.addEventListener('click', () => {
            video.muted = !video.muted;
            updateVolumeIcon();
            if (video.muted) {
                volumeBar.value = 0;
            } else {
                volumeBar.value = video.volume * 100;
            }
        });

        // Rewind and Forward
        rewindBtn.addEventListener('click', () => {
            video.currentTime = Math.max(0, video.currentTime - 10);
        });

        forwardBtn.addEventListener('click', () => {
            video.currentTime = Math.min(video.duration, video.currentTime + 10);
        });

        // Fullscreen
        fullscreenBtn.addEventListener('click', () => {
            if (video.requestFullscreen) {
                video.requestFullscreen();
            } else if (video.webkitRequestFullscreen) {
                video.webkitRequestFullscreen();
            } else if (video.msRequestFullscreen) {
                video.msRequestFullscreen();
            }
        });

        // Set initial time display and progress bar when metadata is loaded
        video.addEventListener('loadedmetadata', () => {
            timeDisplay.textContent = `0:00 / ${formatTime(video.duration)}`;
            progressBar.value = 0;
        });

        // Initialize volume icon
        updateVolumeIcon();
    </script>
@endsection
