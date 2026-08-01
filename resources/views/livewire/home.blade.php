<div>
    {{-- Hero --}}
    <div class="text-center py-10 mb-10 bg-white rounded shadow-sm">
        <h1 class="text-3xl font-bold mb-2">Découvre ton prochain anime</h1>
        <p class="text-gray-500 mb-6">Anime du jour, saison en cours, tendances — tout au même endroit.</p>

        <form wire:submit="goToSearch" class="max-w-lg mx-auto flex gap-2 px-4">
            <input
                type="search"
                wire:model="heroQuery"
                placeholder="Rechercher un anime..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded hover:bg-indigo-700">
                Rechercher
            </button>
        </form>
    </div>

    {{-- Mini-calendrier du jour --}}
    <section class="mb-10">
        <h2 class="text-xl font-bold mb-4">Sort aujourd'hui — {{ now()->translatedFormat('l d F') }}</h2>

        @if ($scheduleError)
            <p class="text-red-600">{{ $scheduleError }}</p>
        @elseif (empty($schedule))
            <p class="text-gray-500">Aucun anime ne sort aujourd'hui.</p>
        @else
            <div class="flex gap-4 overflow-x-auto pb-2">
                @foreach (array_slice($schedule, 0, 12) as $anime)
                    <div class="w-40 flex-shrink-0 relative">
                        @if ($anime['broadcast_time_local'] ?? null)
                            <span class="absolute top-1 left-1 z-10 bg-black/70 text-white text-xs font-medium px-2 py-0.5 rounded">
                                {{ $anime['broadcast_time_local'] }}
                            </span>
                        @endif
                        <x-anime-card
                            :mal-id="$anime['mal_id']"
                            :image-url="$anime['images']['jpg']['image_url'] ?? ''"
                            :title="$anime['title']"
                            :score="$anime['score'] ?? null"
                        />
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    @auth
        {{-- Aperçu de ma liste --}}
        <section class="mb-10">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-bold">Ma liste — en cours</h2>
                <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-700">Voir toute ma liste</a>
            </div>

            @if ($myListError)
                <p class="text-red-600">{{ $myListError }}</p>
            @elseif (empty($myList))
                <p class="text-gray-500">Aucun anime en cours dans votre liste pour le moment.</p>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach ($myList as $anime)
                        <x-anime-card
                            :mal-id="$anime['mal_id']"
                            :image-url="$anime['image_url']"
                            :title="$anime['title']"
                            :score="$anime['score']"
                            :episodes-watched="$anime['episodes_watched']"
                            :episodes-total="$anime['episodes_total']"
                        />
                    @endforeach
                </div>
            @endif
        </section>
    @endauth

    {{-- Saison en cours --}}
    <section class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold">Saison en cours</h2>
            <a href="{{ route('search', ['order_by' => 'start_date', 'sort' => 'desc']) }}" class="text-sm text-indigo-600 hover:text-indigo-700">Voir plus</a>
        </div>

        @if ($seasonError)
            <p class="text-red-600">{{ $seasonError }}</p>
        @elseif (empty($season))
            <p class="text-gray-500">Aucune donnée de saison disponible.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach (array_slice($season, 0, 12) as $anime)
                    <x-anime-card
                        :mal-id="$anime['mal_id']"
                        :image-url="$anime['images']['jpg']['image_url'] ?? ''"
                        :title="$anime['title']"
                        :score="$anime['score'] ?? null"
                    />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Top / populaire --}}
    <section class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold">Top populaire</h2>
            <a href="{{ route('search', ['order_by' => 'popularity', 'sort' => 'desc']) }}" class="text-sm text-indigo-600 hover:text-indigo-700">Voir plus</a>
        </div>

        @if ($topError)
            <p class="text-red-600">{{ $topError }}</p>
        @elseif (empty($topAnime))
            <p class="text-gray-500">Aucune donnée disponible.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach (array_slice($topAnime, 0, 12) as $anime)
                    <x-anime-card
                        :mal-id="$anime['mal_id']"
                        :image-url="$anime['images']['jpg']['image_url'] ?? ''"
                        :title="$anime['title']"
                        :score="$anime['score'] ?? null"
                    />
                @endforeach
            </div>
        @endif
    </section>
</div>
