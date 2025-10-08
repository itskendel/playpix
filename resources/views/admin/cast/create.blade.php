<x-app-layout>
    <x-slot name="header">
        <nav aria-label="breadcrumb">
            <ol class="flex items-center text-gray-400">
                <li class="flex items-center text-sm">
                    <a href="{{ route('admin.cast_management.index') }}"
                        class="hover:text-white transition-colors">Cast</a>
                    <span class="mx-2">/</span>
                </li>
                <li class="flex items-center text-sm text-white">
                    Create
                </li>
            </ol>
        </nav>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('admin.cast_management.store') }}" method="POST" enctype="multipart/form-data"
            class="space-y-8">
            @csrf
            @method('POST')

            <div class="bg-gray-800 rounded-xl p-6 lg:p-10">
                <!-- Header Section -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-white mb-2">Cast Information</h1>
                    <p class="text-gray-400 text-sm">Fill in the details about the cast member. All fields marked with
                        an asterisk (*) are required.</p>
                </div>

                <!-- Form Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        <!-- Profile Image -->
                        <div>
                            <div class="flex items-center justify-between">
                                <label class="label" for="profile_image">
                                    Profile Image
                                    @error('profile_image')
                                        <span class="text-red-500 text-xs ml-1">({{ $message }})</span>
                                    @enderror
                                </label>
                            </div>
                            <div class="relative">
                                <input type="file" name="profile_image" accept="image/*"
                                    class="input-file @error('profile_image') border-red-500 @enderror"
                                    autocomplete="off">
                            </div>
                        </div>

                        <!-- Name -->
                        <div>
                            <label for="name" class="label flex items-center gap-1">
                                Name
                                @error('name')
                                    <span class="text-red-500 text-xs">({{ $message }})</span>
                                @enderror
                            </label>
                            <input type="text" id="name" name="name" placeholder="Enter cast member's name"
                                class="input-text @error('name') border-red-500 @enderror" autocomplete="off">
                        </div>

                        <!-- Birthdate and Age -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="birthdate" class="label flex items-center gap-1">
                                    Birthdate
                                    @error('birthdate')
                                        <span class="text-red-500 text-xs">({{ $message }})</span>
                                    @enderror
                                </label>
                                <input type="date" id="birthdate" name="birthdate"
                                    class="input-text @error('birthdate') border-red-500 @enderror" autocomplete="off">
                            </div>
                            <div>
                                <label for="age" class="label">Age</label>
                                <input type="text" id="age" name="age" value="0" readonly
                                    class="input-text bg-gray-700 cursor-not-allowed" autocomplete="off">
                            </div>
                        </div>

                        <!-- Favorite Colors -->
                        <div>
                            <label for="favorite_color" class="label flex items-center gap-1">
                                Favorite Colors
                                @error('favorite_color')
                                    <span class="text-red-500 text-xs">({{ $message }})</span>
                                @enderror
                            </label>
                            <input type="text" id="favorite_color" name="favorite_color"
                                placeholder="E.g., Blue, Red, Green"
                                class="input-text @error('favorite_color') border-red-500 @enderror" autocomplete="off">
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- Hobbies -->
                        <div>
                            <label for="hobbies" class="label flex items-center gap-1">
                                Hobbies
                                @error('hobbies')
                                    <span class="text-red-500 text-xs">({{ $message }})</span>
                                @enderror
                            </label>
                            <input type="text" id="hobbies" name="hobbies"
                                placeholder="E.g., Reading, Swimming, Photography"
                                class="input-text @error('hobbies') border-red-500 @enderror" autocomplete="off">
                        </div>

                        <!-- Best Friends -->
                        <div>
                            <label for="bestfriends" class="label flex items-center gap-1">
                                Best Friends
                                @error('bestfriends')
                                    <span class="text-red-500 text-xs">({{ $message }})</span>
                                @enderror
                            </label>
                            <input type="text" id="bestfriends" name="bestfriends"
                                placeholder="Enter best friends names"
                                class="input-text @error('bestfriends') border-red-500 @enderror" autocomplete="off">
                        </div>

                        <!-- About -->
                        <div>
                            <label for="about" class="label flex items-center gap-1">
                                About
                                @error('about')
                                    <span class="text-red-500 text-xs">({{ $message }})</span>
                                @enderror
                            </label>
                            <textarea id="about" name="about" rows="5" placeholder="Write a brief description about the cast member..."
                                class="input-text resize-none @error('about') border-red-500 @enderror" autocomplete="off"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Submit Button Section -->
                <div class="mt-8 pt-4 border-t border-gray-700 flex justify-end gap-4">
                    <a href="{{ route('admin.cast_management.index') }}" class="btn-black">
                        Cancel
                    </a>

                    <button type="submit" class="btn-blue">
                        Create Cast Member
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Age calculation
        const birthdateInput = document.getElementById('birthdate');
        const ageInput = document.getElementById('age');

        birthdateInput.addEventListener('change', function() {
            const birthdate = new Date(this.value);
            const today = new Date();
            let age = today.getFullYear() - birthdate.getFullYear();
            const monthDiff = today.getMonth() - birthdate.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthdate.getDate())) {
                age--;
            }

            ageInput.value = age;
        });
    </script>
</x-app-layout>
