<x-layouts::app :title="$manga['title'] ?? 'Manga'">
    <div class="flex flex-col md:flex-row gap-8">
        <img
            src="{{ $manga['images']['jpg']['large_image_url'] ?? $manga['images']['jpg']['image_url'] ?? '' }}"
            alt="{{ $manga['title'] }}"
            class="w-full md:w-64 rounded shadow-sm"
        >

        <div class="flex-1">
            <h1 class="text-2xl font-bold mb-2">{{ $manga['title'] }}</h1>

            <div class="flex gap-4 text-sm text-gray-600 mb-4">
                @if ($manga['score'] ?? null)
                    <span class="text-indigo-600 font-medium">★ {{ $manga['score'] }}/10</span>
                @endif
                <span>Chapitres : {{ $manga['chapters'] ?? '?' }}</span>
                <span>Tomes : {{ $manga['volumes'] ?? '?' }}</span>
            </div>

            @if (! empty($manga['authors']))
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach ($manga['authors'] as $author)
                        <a href="{{ route('mangaka.show', $author['mal_id']) }}" class="text-sm text-indigo-600 hover:underline">
                            {{ $author['name'] }}
                        </a>
                    @endforeach
                </div>
            @endif

            <p class="text-gray-700 leading-relaxed mb-6">
                {{ $manga['synopsis'] ?? 'Aucun synopsis disponible.' }}
            </p>
        </div>
    </div>
</x-layouts::app>
