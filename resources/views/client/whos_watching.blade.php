@extends('layouts.client')

@section('content')
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.5);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }

        .zoom-in {
            animation: zoomIn 1.5s ease-out;
        }

        .slide-up {
            animation: slideUp 0.6s ease-out backwards;
        }

        .intro-screen {
            position: fixed;
            inset: 0;
            background: black;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .intro-logo {
            font-size: 8rem;
            font-weight: bold;
            background: linear-gradient(to right, #dc2626, #991b1b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>

    <div id="introScreen" class="intro-screen">
        <h1 class="intro-logo font-heading zoom-in">PlayPix</h1>
    </div>

    <!-- Main Content (hidden initially) -->
    <div id="mainContent" class="opacity-0 pointer-events-none transition-opacity duration-700">
        <main class="flex flex-col items-center justify-center min-h-[80vh] px-4 mt-20">
            <h2 class="text-5xl md:text-6xl font-heading mb-12">Who's watching?</h2>

            <!-- Profile Selection Grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-12">
                @foreach ($watchers as $i => $watcher)
                    <a href="{{ route('client.profile_select', $watcher->id) }}"
                        class="group flex flex-col items-center gap-4 cursor-pointer slide-up"
                        style="animation-delay: {{ 0.1 + $i * 0.15 }}s">
                        <div
                            class="w-32 h-32 md:w-40 md:h-40 rounded-lg overflow-hidden border-4 border-transparent group-hover:border-white transition-all duration-300">
                            <img src="{{ $watcher->profile_img }}" alt=""
                                class="w-full h-full object-cover bg-gray-800" />
                        </div>
                        <span
                            class="text-gray-400 group-hover:text-white text-lg md:text-xl transition-colors">{{ $watcher->nickname }}</span>
                    </a>
                @endforeach

                <!-- Add Profile -->
                <a href="#" class="group flex flex-col items-center gap-4 cursor-pointer slide-up"
                    style="animation-delay: {{ 0.1 + count($watchers) * 0.15 }}s">
                    <div
                        class="w-32 h-32 md:w-40 md:h-40 rounded-lg bg-transparent border-4 border-gray-600 group-hover:border-white transition-all duration-300 flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-600 group-hover:text-white transition-colors" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                    </div>
                    <span class="text-gray-400 group-hover:text-white text-lg md:text-xl transition-colors">Add
                        Profile</span>
                </a>
            </div>

            <!-- Manage Profiles Button -->
            <button
                class="px-8 py-3 text-gray-400 border border-gray-600 hover:border-white hover:text-white transition-all text-lg tracking-wider slide-up"
                style="animation-delay: {{ 0.2 + (count($watchers) + 1) * 0.15 }}s">
                MANAGE PROFILES
            </button>
        </main>

        <!-- Footer -->
        <footer class="text-center text-gray-500 text-sm pb-8 mt-12">
            <p>© 2025 PlayPix, Inc.</p>
        </footer>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const introScreen = document.getElementById('introScreen');
            const mainContent = document.getElementById('mainContent');
            // Prevent scroll during intro
            document.body.classList.add('overflow-hidden');

            setTimeout(() => {
                introScreen.style.opacity = '0';
                introScreen.style.transition = 'opacity 0.5s ease-out';

                setTimeout(() => {
                    introScreen.style.display = 'none';
                    mainContent.classList.remove('opacity-0', 'pointer-events-none');
                    mainContent.classList.add('opacity-100');
                    document.body.classList.remove('overflow-hidden');
                }, 500);
            }, 2500);
        });
    </script>
@endsection
