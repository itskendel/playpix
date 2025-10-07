@extends('layouts.client')

@section('content')
    <div class="container mx-auto px-4 py-8 mt-10">
        <h1 class="text-3xl font-bold mb-6 text-white">Cast</h1>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($characters as $cast)
                <div class="overflow-hidden rounded bg-slate-950">
                    <div>
                        <a href="{{ route('client.cast', $cast->id) }}"
                            class="min-w-[200px] md:min-w-[300px] min-h-20 bg-gray-800 rounded hover:scale-105 transition-transform cursor-pointer relative group">
                            <img src="{{ $cast->profile_path }}" alt="" class="w-full h-full object-cover" />

                            <div
                                class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity">
                                View
                            </div>

                            <div class="absolute bottom-2 right-2 bg-black/70 px-2 py-1 rounded text-xs">
                                {{ $cast->photos->count() . '+' }}
                            </div>
                        </a>
                    </div>

                    <div class="space-y-2 px-4 py-4">
                        <h1 class="text-base text-white font-bold">{{ $cast->name }}</h1>
                        <p class="text-xs text-white/60 line-clamp-2">{{ $cast->about }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
