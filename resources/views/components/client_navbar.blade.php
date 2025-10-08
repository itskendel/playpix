<nav
    class="fixed top-0 w-full z-40 px-8 py-4 flex items-center justify-between bg-gradient-to-b from-black to-transparent">
    <div class="flex items-center gap-8">
        <h1 class="text-3xl font-bold font-heading text-red-600">PLAYPIX</h1>
        {{-- @if (session()->has('active_profile'))
            <ul class="hidden md:flex gap-6 text-sm">
                <li><a href="" class="hover:text-gray-300 transition">Home</a></li>
                <li><a href="{{ route('client.videos') }}" class="hover:text-gray-300 transition">Videos</a></li>
                <li><a href="{{ route('client.photos') }}" class="hover:text-gray-300 transition">Gallery</a></li>
            </ul>
        @endif --}}
        <ul class="hidden md:flex gap-6 text-sm">
            <li><a href="" class="hover:text-gray-300 transition">Home</a></li>
            <li><a href="{{ route('client.videos') }}" class="hover:text-gray-300 transition">Videos</a></li>
            <li><a href="{{ route('client.photos') }}" class="hover:text-gray-300 transition">Gallery</a></li>
        </ul>
    </div>

    @if (Auth::check())
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="hover:text-gray-300 text-sm transition">
                Sign out
            </button>
        </form>
    @endif
</nav>
