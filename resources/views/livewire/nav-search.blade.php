<div class="relative w-full max-w-xs">
    <input
        type="search"
        wire:model.live.debounce.400ms="query"
        wire:keydown.enter="goToFullSearch"
        placeholder="Rechercher anime, manga..."
        class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
    >

    @if (mb_strlen(trim($query)) >= 2)
        <div class="absolute z-20 mt-1 w-full sm:w-96 bg-white border border-gray-200 rounded shadow-lg max-h-96 overflow-y-auto right-0">
            @if ($errorMessage)
                <p class="p-3 text-sm text-red-600">{{ $errorMessage }}</p>
            @elseif (empty($animeResults) && empty($mangaResults))
                <p class="p-3 text-sm text-gray-500">Aucun résultat.</p>
            @else
                @if (! empty($animeResults))
                    <p class="px-3 pt-3 pb-1 text-xs font-semibold text-gray-400 uppercase">Anime</p>
                    @foreach ($animeResults as $result)
                        <a href="{{ route('anime.show', $result['mal_id']) }}" wire:navigate class="flex items-center gap-2 px-3 py-2 hover:bg-gray-50">
                            <img src="{{ $result['images']['jpg']['image_url'] ?? '' }}" alt="" class="w-8 h-10 object-cover rounded">
                            <span class="text-sm truncate">{{ $result['title'] }}</span>
                        </a>
                    @endforeach
                @endif

                @if (! empty($mangaResults))
                    <p class="px-3 pt-3 pb-1 text-xs font-semibold text-gray-400 uppercase">Manga</p>
                    @foreach ($mangaResults as $result)
                        <a href="{{ route('manga.show', $result['mal_id']) }}" wire:navigate class="flex items-center gap-2 px-3 py-2 hover:bg-gray-50">
                            <img src="{{ $result['images']['jpg']['image_url'] ?? '' }}" alt="" class="w-8 h-10 object-cover rounded">
                            <span class="text-sm truncate">{{ $result['title'] }}</span>
                        </a>
                    @endforeach
                @endif

                <button
                    type="button"
                    wire:click="goToFullSearch"
                    class="w-full text-left px-3 py-2 text-sm text-indigo-600 font-medium border-t border-gray-100 hover:bg-gray-50"
                >
                    Voir tous les résultats pour « {{ $query }} »
                </button>
            @endif
        </div>
    @endif
</div>
