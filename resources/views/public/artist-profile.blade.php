<x-public-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white">{{ $artist->name }}</h1>
            <p class="mt-4 text-lg text-gray-400 max-w-2xl mx-auto">{{ $artist->bio }}</p>
            <a href="{{ route('public.booking.form', $artist) }}" class="mt-8 inline-block bg-primary-600 text-white font-semibold px-8 py-3 rounded-lg hover:bg-primary-700 transition-colors">
                Book an Appointment
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @forelse($artist->portfolioImages as $image)
                <div>
                    <img src="{{ Storage::url($image->image_path) }}" alt="{{ $image->title }}" class="rounded-lg aspect-square object-cover w-full h-full">
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500">This artist's portfolio is empty.</p>
            @endforelse
        </div>
    </div>
</x-public-layout>