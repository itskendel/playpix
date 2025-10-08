<x-app-layout>
    <x-slot name="header">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center text-gray-400">
                <li class="flex items-center text-sm">
                    <a href="{{ route('admin.photo_management.index') }}"
                        class="hover:text-white transition-colors">Photo</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm text-white">
                    Index
                </li>
            </ol>
        </nav>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Table header --}}
        <div class="w-full flex justify-between items-center mb-6 mt-4">
            <div>
                <h3 class="text-xl font-bold text-white">Photo Management</h3>
                <p class="text-gray-400 mt-1">Manage casts photo.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-full max-w-sm min-w-[200px] relative">
                    <div class="relative">
                        <form action="">
                            <input type="text" name="search" value="{{ request('search') ?? '' }}"
                                autocomplete="off" class="input-text text-sm"
                                placeholder="Search caption, location.." />
                        </form>

                        <button
                            class="absolute h-8 w-8 right-1 top-1 my-auto px-2 flex items-center hover:text-red-600 text-gray-400 rounded"
                            type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </button>
                    </div>
                </div>
                <a href="{{ route('admin.photo_management.create') }}" class="btn-blue">
                    add photo
                </a>
            </div>
        </div>

        {{-- Table content --}}
        <div class="relative flex flex-col w-full h-full text-gray-200 bg-gray-800 shadow-lg rounded-lg overflow-auto">
            <table class="w-full text-left table-auto text-nowrap">
                <thead>
                    <tr>
                        <th class="p-4 border-b border-gray-700 bg-gray-900">
                            <p class="block text-sm font-medium text-gray-400 uppercase tracking-wider">
                                Cast
                            </p>
                        </th>
                        <th class="p-4 border-b border-gray-700 bg-gray-900">
                            <p class="block text-sm font-medium text-gray-400 uppercase tracking-wider">
                                Photo
                            </p>
                        </th>
                        <th class="p-4 border-b border-gray-700 bg-gray-900">
                            <p class="block text-sm font-medium text-gray-400 uppercase tracking-wider">
                                Caption
                            </p>
                        </th>
                        <th class="p-4 border-b border-gray-700 bg-gray-900">
                            <p class="block text-sm font-medium text-gray-400 uppercase tracking-wider">
                                location
                            </p>
                        </th>
                        <th class="p-4 border-b border-gray-700 bg-gray-900">
                            <p class="block text-sm font-medium text-gray-400 uppercase tracking-wider">
                                Added Date
                            </p>
                        </th>
                        <th class="p-4 border-b border-gray-700 bg-gray-900">
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($photos as $photo)
                        <tr class="hover:bg-gray-700/50 border-b border-gray-700 transition duration-150">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <p class="block font-medium text-sm text-white">{{ $photo->character->name }}</p>
                                </div>
                            </td>
                            <td class="p-4">
                                <img src="{{ $photo->image_path }}" class="w-10 h-10 rounded-lg object-cover" />
                            </td>
                            <td class="p-4">
                                <p class="text-sm text-gray-300">{{ $photo->caption }}</p>
                            </td>
                            <td class="p-4">
                                <p class="text-sm text-gray-300">{{ $photo->location }}</p>
                            </td>
                            <td class="p-4">
                                <p class="text-sm text-gray-300">{{ $photo->created_at->format('y-m-d') }}</p>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center justify-around gap-2">
                                    <a href="{{ route('admin.photo_management.show', $photo->id) }}"
                                        class="text-gray-400 hover:text-blue-500 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"
                                            class="w-5 h-5">
                                            <path fill-rule="evenodd"
                                                d="M12 2.25a9.75 9.75 0 100 19.5A9.75 9.75 0 0012 2.25zM12 9a.75.75 0 100-1.5A.75.75 0 0012 9zm-.75 2.25a.75.75 0 011.5 0v6a.75.75 0 01-1.5 0v-6z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('admin.photo_management.edit', $photo->id) }}"
                                        class="text-gray-400 hover:text-red-500 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="w-5 h-5">
                                            <path
                                                d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z" />
                                        </svg>
                                    </a>
                                    <button x-data
                                        x-on:click="$dispatch('open-modal', 'delete_photo-{{ $photo->id }}')"
                                        class="text-gray-400 hover:text-red-500 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="w-5 h-5">
                                            <path fill-rule="evenodd"
                                                d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>

                                    <x-modal name="delete_photo-{{ $photo->id }}" :show="false" maxWidth="md">
                                        <div class="p-6">
                                            <h2 class="text-xl font-bold text-white mb-2">Confirm Delete</h2>
                                            <p class="text-white/60 text-sm mb-6">Are you sure you want to permanently
                                                delete this photo?</p>

                                            <div class="flex justify-end gap-3">
                                                <button type="button"
                                                    x-on:click="$dispatch('close-modal', 'delete_photo-{{ $photo->id }}')"
                                                    class="btn-black">
                                                    Cancel
                                                </button>

                                                <form
                                                    action="{{ route('admin.photo_management.destroy', $photo->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-red">
                                                        Yes, Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </x-modal>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if ($photos->hasPages())
                <div class="p-4">
                    {{ $photos->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
