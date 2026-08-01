<x-layouts::app :title="$anime['title'] ?? 'Anime'">
    <div class="flex flex-col md:flex-row gap-8">
        <img
            src="{{ $anime['images']['jpg']['large_image_url'] ?? $anime['images']['jpg']['image_url'] ?? '' }}"
            alt="{{ $anime['title'] }}"
            class="w-full md:w-64 rounded shadow-sm"
        >

        <div class="flex-1">
            <h1 class="text-2xl font-bold mb-2">{{ $anime['title'] }}</h1>

            <div class="flex gap-4 text-sm text-gray-600 mb-4">
                @if ($anime['score'] ?? null)
                    <span class="text-indigo-600 font-medium">★ {{ $anime['score'] }}/10</span>
                @endif
                <span>Épisodes : {{ $anime['episodes'] ?? '?' }}</span>
            </div>

            <p class="text-gray-700 leading-relaxed mb-6">
                {{ $anime['synopsis'] ?? 'Aucun synopsis disponible.' }}
            </p>

            @livewire('anime-list-button', ['malId' => $anime['mal_id']])
        </div>
    </div>
</x-layouts::app>
