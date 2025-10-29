<x-public-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white">Meet Our Artists</h1>
            <p class="mt-4 text-lg text-gray-400">Choose an artist to see their work and book an appointment.</p>
            <div class="mt-6">
                <a href="{{ route('public.home') }}" class="inline-block bg-primary-600 text-white font-semibold px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors">
                    ← Book Online (Any Artist)
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($artists as $artist)
                <a href="{{ route('public.artist.profile', $artist) }}" class="group block bg-gray-800 rounded-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                    <div class="relative">
                        @if($artist->portfolioImages->first())
                            <img src="{{ Storage::url($artist->portfolioImages->first()->image_path) }}" alt="{{ $artist->name }}" class="w-full h-80 object-cover">
                        @else
                            <div class="w-full h-80 bg-gray-700 flex items-center justify-center">
                                <span class="text-gray-500">No images</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-6">
                            <h2 class="text-3xl font-bold text-white">{{ $artist->name }}</h2>
                            <p class="text-gray-300 group-hover:text-primary-400 transition-colors">View Portfolio &rarr;</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-public-layout>