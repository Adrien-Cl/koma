<x-layouts::app :title="$producer['titles'][0]['title'] ?? 'Studio'">
    <div class="flex flex-col md:flex-row gap-8">
        <img
            src="{{ $producer['images']['jpg']['image_url'] ?? '' }}"
            alt="{{ $producer['titles'][0]['title'] ?? 'Studio' }}"
            class="w-full md:w-64 rounded shadow-sm"
        >

        <div class="flex-1">
            <h1 class="text-2xl font-bold mb-2">{{ $producer['titles'][0]['title'] ?? 'Studio' }}</h1>

            @if ($producer['established'] ?? null)
                <p class="text-sm text-gray-600 mb-4">Fondé le {{ \Illuminate\Support\Carbon::parse($producer['established'])->translatedFormat('d M Y') }}</p>
            @endif

            <p class="text-gray-700 leading-relaxed mb-6">
                {{ $producer['about'] ?? 'Aucune description disponible.' }}
            </p>
        </div>
    </div>

    @if (! empty($producedAnime))
        <h2 class="text-xl font-bold mt-8 mb-4">Anime produits par ce studio</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach ($producedAnime as $anime)
                <x-anime-card
                    :mal-id="$anime['mal_id']"
                    :image-url="$anime['images']['jpg']['image_url'] ?? ''"
                    :title="$anime['title']"
                    :score="$anime['score'] ?? null"
                />
            @endforeach
        </div>
    @endif
</x-layouts::app>
