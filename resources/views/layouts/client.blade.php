<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="relative bg-black text-white font-face overflow-y-auto min-h-screen overflow-x-hidden">
    @if (session()->has('success'))
        <div id="toast-success"
            class="fixed top-4 right-4 z-50 flex items-start gap-3 max-w-sm w-full p-4 text-sm text-white bg-gray-900 border border-green-800 rounded-xl shadow-lg animate-fade-in">
            <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-green-700/20 text-green-400 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-green-400">Success</h3>
                <p class="text-white/50 mt-1">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                class="text-white/60 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div id="toast-error"
            class="fixed top-4 right-4 z-50 flex items-start gap-3 max-w-sm w-full p-4 text-sm text-white bg-gray-900 border border-red-700 rounded-xl shadow-lg animate-fade-in">
            <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-red-700/20 text-red-400 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="font-semibold text-red-400">Error</h3>
                <ul class="mt-1 space-y-1 text-white/80 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                class="text-white/60 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
    
    <x-client_navbar />

    @yield('content')

    {{-- @if (!Route::currentRouteName() == 'profile-list')
        <x-footer />
    @endif --}}

    <x-footer />
</body>

</html>
