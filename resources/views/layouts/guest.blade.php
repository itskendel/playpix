<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="h-screen content-center bg-black text-white relative">
        <x-client_navbar />

        <div class="max-w-7xl grid lg:grid-cols-2 gap-4 bg-slate-950 px-4 py-7 lg:p-10 rounded-xl mx-auto">
            <div>
                @switch(Route::currentRouteName())
                    @case('login')
                        <h1 class="text-3xl text-white font-extrabold">Welcome</h1>
                        <p class="text-gray-400 text-sm">Sign in to continue your journey.</p>
                    @break

                    @case('register')
                        <h1 class="text-xl text-white font-extrabold">Create Your Account</h1>
                        <p class="text-gray-400 text-sm">Join us and unlock exclusive features.</p>
                    @break

                    @case('password.request')
                        <h1 class="text-xl text-white font-extrabold">Forgot Password?</h1>
                        <p class="text-gray-400 text-sm">No worries! We’ll help you reset it quickly.</p>
                    @break

                    @case('password.reset')
                        <h1 class="text-xl text-white font-extrabold">Reset Your Password</h1>
                        <p class="text-gray-400 text-sm">Enter your new credentials to get back in.</p>
                    @break

                    @default
                        <h1 class="text-xl text-white font-extrabold">Welcome</h1>
                        <p class="text-gray-400 text-sm">Explore and manage your account easily.</p>
                @endswitch
            </div>

            <div class="flex flex-col lg:items-end lg:justify-end">
                <div class="w-full sm:max-w-md px-6 py-4 overflow-hidden sm:rounded-lg">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <x-footer />
    </div>
</body>

</html>
