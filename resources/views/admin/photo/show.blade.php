<x-app-layout>
    <x-slot name="header">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center text-gray-400">
                <li class="flex items-center text-sm">
                    <a href="{{ route('admin.photo_management.index') }}"
                        class="hover:text-white transition-colors">Photo</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm">
                    <a href="" class="hover:text-white transition-colors">Info</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm text-white">
                    Photo
                </li>
            </ol>
        </nav>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-4">
            <div class="col-span-2 relative rounded-xl overflow-hidden">
                <img src="{{ $photo->image_path }}" alt="" class="w-full h-full rounded-xl object-cover">

                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>

                <div class="absolute bottom-4 left-4 space-y-1 text-shadow">
                    <h1 class="text-white text-xl font-semibold drop-shadow-md">{{ $photo->character->name }}</h1>
                    <p class="text-white/90 text-md italic drop-shadow-md">{{ $photo->caption }}</p>
                    <p class="text-white/80 text-xs drop-shadow-md">Location: {{ $photo->location }}</p>
                    <p class="text-white/80 text-xs drop-shadow-md">Tags: {{ $photo->tags }}</p>
                </div>
            </div>

            <div class="col-span-1 h-fit space-y-4">
                <div>
                    <h1 class="text-white text-md font-medium">RELATED</h1>
                    <p class="text-white/80 text-sm">More photos related to cast.</p>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    @foreach ($photo->related as $related)
                        <div class="relative">
                            <img src="{{ $related->image_path }}" alt=""
                                class="w-full h-full object-cover rounded-md">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                            </div>

                            <div class="absolute bottom-2 left-2">
                                <p class="text-white/80 text-xs line-clamp-2 italic font-medium drop-shadow-md">
                                    {{ $related->caption }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
