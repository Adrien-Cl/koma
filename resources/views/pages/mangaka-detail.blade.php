<x-layouts::app :title="$person['name'] ?? 'Mangaka'">
    <div class="flex flex-col md:flex-row gap-8">
        <img
            src="{{ $person['images']['jpg']['image_url'] ?? '' }}"
            alt="{{ $person['name'] }}"
            class="w-full md:w-64 rounded shadow-sm"
        >

        <div class="flex-1">
            <h1 class="text-2xl font-bold mb-2">{{ $person['name'] }}</h1>

            @if ($person['birthday'] ?? null)
                <p class="text-sm text-gray-600 mb-4">Né(e) le {{ \Illuminate\Support\Carbon::parse($person['birthday'])->translatedFormat('d M Y') }}</p>
            @endif

            <p class="text-gray-700 leading-relaxed mb-6">
                {{ $person['about'] ?? 'Aucune biographie disponible.' }}
            </p>
        </div>
    </div>

    @if (! empty($person['manga']))
        <h2 class="text-xl font-bold mt-8 mb-4">Œuvres manga</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach ($person['manga'] as $credit)
                <x-anime-card
                    :mal-id="$credit['manga']['mal_id']"
                    :image-url="$credit['manga']['images']['jpg']['image_url'] ?? ''"
                    :title="$credit['manga']['title']"
                    :href="route('manga.show', $credit['manga']['mal_id'])"
                />
            @endforeach
        </div>
    @endif

    @if (! empty($person['anime']))
        <h2 class="text-xl font-bold mt-8 mb-4">Œuvres anime</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach ($person['anime'] as $credit)
                <x-anime-card
                    :mal-id="$credit['anime']['mal_id']"
                    :image-url="$credit['anime']['images']['jpg']['image_url'] ?? ''"
                    :title="$credit['anime']['title']"
                />
            @endforeach
        </div>
    @endif
</x-layouts::app>
