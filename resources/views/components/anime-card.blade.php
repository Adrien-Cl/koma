@props([
    'malId',
    'imageUrl',
    'title',
    'score' => null,
    'episodesWatched' => null,
    'episodesTotal' => null,
    'href' => null,
])

<a href="{{ $href ?? route('anime.show', $malId) }}" class="block bg-white rounded shadow-sm hover:shadow-md transition overflow-hidden">
    <img src="{{ $imageUrl }}" alt="{{ $title }}" class="w-full h-48 object-cover">
    <div class="p-3">
        <p class="text-sm font-semibold truncate">{{ $title }}</p>
        @if (! is_null($episodesWatched))
            <p class="text-xs text-gray-500">
                Épisodes {{ $episodesWatched }}/{{ $episodesTotal ?? '?' }}
            </p>
        @endif
        @if ($score)
            <p class="text-xs text-indigo-600 font-medium">★ {{ $score }}/10</p>
        @endif
    </div>
</a>
