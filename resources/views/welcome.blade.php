<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ env('APP_NAME') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black text-white overflow-hidden">
    <main class="relative">
        <header
            class="fixed top-0 left-0 flex items-center lg:justify-around justify-between gap-2 w-full bg-black p-4">
            <h1 class="text-5xl font-extrabold tracking-tight font-mono text-red-600">
                PLAYPIX
            </h1>

            <nav class="inline-flex gap-2">
                <a href="" class="text-xs text-white font-medium bg-red-600 hover:bg-red-700 px-4 py-2 rounded">Sign
                    up</a>
            </nav>
        </header>

        <section class="h-screen content-center">
            <div class="text-center space-y-8">
                <div class="space-y-4">
                    <h1 class="text-5xl text-white font-extrabold font-sans ">Browse photos</h1>
                    <h1 class="text-5xl text-white font-extrabold font-sans ">Watch videos</h1>
                    <h1 class="text-5xl text-white font-extrabold font-sans ">All free, all the time</h1>
                </div>

                <p class="text-sm text-white/60">Access unlimited videos and photos anytime, completely free</p>

                <div class="flex items-center justify-center h-16 space-x-2">
                    <input type="email"
                        class="h-full w-96 px-4 bg-black/80 border border-gray-600 text-white placeholder-gray-400 rounded-l-md"
                        placeholder="Email address">
                    <a href="" class="h-full px-7 bg-red-600 hover:bg-red-700 text-white text-lg font-medium rounded-r-md">
                        Get Started
                    </a>
                </div>
            </div>
        </section>
    </main>
</body>

</html>
