<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Edit Artist: {{ $artist->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Existing Edit Artist Form --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('artists.update', $artist) }}">
                        @csrf
                        @method('PUT') {{-- Important for updates --}}

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $artist->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email Address -->
                        <div class="mt-4">
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $artist->email)" required />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Phone -->
                        <div class="mt-4">
                            <x-input-label for="phone" :value="__('Phone Number')" />
                            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone', $artist->phone)" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>
                        
                        <!-- Commission Rate -->
                        <div class="mt-4">
                            <x-input-label for="commission_rate" :value="__('Commission Rate (%)')" />
                            <x-text-input id="commission_rate" class="block mt-1 w-full" type="number" step="0.01" name="commission_rate" :value="old('commission_rate', $artist->commission_rate)" required />
                            <x-input-error :messages="$errors->get('commission_rate')" class="mt-2" />
                        </div>

                        <!-- Status -->
                        <div class="mt-4">
                            <x-input-label for="is_active" :value="__('Status')" />
                            <select name="is_active" id="is_active" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="1" @selected(old('is_active', $artist->is_active))>Active</option>
                                <option value="0" @selected(!old('is_active', $artist->is_active))>Inactive</option>
                            </select>
                        </div>

                        <!-- Bio -->
                        <div class="mt-4">
                            <x-input-label for="bio" :value="__('Bio / Notes')" />
                            <textarea id="bio" name="bio" rows="4" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('bio', $artist->bio) }}</textarea>
                            <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-6 space-x-4">
                            <a href="{{ route('artists.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Cancel</a>
                            <x-primary-button>
                                {{ __('Update Artist') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Portfolio Gallery Section --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Portfolio Gallery</h3>
                    
                    <!-- Image Upload Form -->
                    <form action="{{ route('portfolio.store', $artist) }}" method="POST" enctype="multipart/form-data" class="mb-6 p-4 border rounded-lg dark:border-gray-700">
                        @csrf
                        <h4 class="font-semibold mb-2">Upload New Image</h4>
                        <div class="flex items-center gap-4">
                            <div class="flex-grow">
                                <x-input-label for="image" value="Image File" class="sr-only" />
                                <input type="file" name="image" id="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" required>
                            </div>
                            <div>
                                <x-input-label for="title" value="Title (Optional)" class="sr-only" />
                                <x-text-input type="text" name="title" id="title" placeholder="Image Title" />
                            </div>
                            <x-primary-button>Upload</x-primary-button>
                        </div>
                    </form>
                    
                    <!-- Existing Images -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @forelse ($artist->portfolioImages as $image)
                            <div class="relative group">
                                <img src="{{ Storage::url($image->image_path) }}" alt="{{ $image->title }}" class="rounded-lg aspect-square object-cover">
                                <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <form action="{{ route('portfolio.destroy', $image) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-white p-2 bg-red-600 rounded-full hover:bg-red-700" title="Delete Image">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="col-span-full text-gray-500">This artist has no images in their portfolio yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>