<div>
    <h1 class="text-2xl font-bold mb-6">Recherche</h1>

    <div class="flex gap-2 mb-4 border-b border-gray-200">
        @foreach ([
            'anime' => 'Anime',
            'manga' => 'Manga',
            'people' => 'Mangaka',
            'producers' => 'Studios',
        ] as $value => $label)
            <button
                type="button"
                wire:click="$set('category', '{{ $value }}')"
                class="px-4 py-2 text-sm font-medium border-b-2 -mb-px {{ $category === $value ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    <input
        type="search"
        wire:model.live.debounce.400ms="query"
        placeholder="Rechercher..."
        class="w-full max-w-lg px-4 py-2 border border-gray-300 rounded shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
    >

    @if (in_array($category, ['anime', 'manga']))
        <div class="flex flex-wrap gap-3 mt-4">
            @if ($category === 'anime')
                <select wire:model.live="type" class="px-3 py-2 text-sm border border-gray-300 rounded">
                    <option value="">Tous les types</option>
                    <option value="tv">Série TV</option>
                    <option value="movie">Film</option>
                    <option value="ova">OVA</option>
                    <option value="special">Spécial</option>
                    <option value="ona">ONA</option>
                    <option value="music">Musique</option>
                </select>

                <select wire:model.live="status" class="px-3 py-2 text-sm border border-gray-300 rounded">
                    <option value="">Tous les statuts</option>
                    <option value="airing">En cours de diffusion</option>
                    <option value="complete">Terminé</option>
                    <option value="upcoming">À venir</option>
                </select>
            @else
                <select wire:model.live="type" class="px-3 py-2 text-sm border border-gray-300 rounded">
                    <option value="">Tous les types</option>
                    <option value="manga">Manga</option>
                    <option value="novel">Light novel</option>
                    <option value="oneshot">One-shot</option>
                    <option value="doujinshi">Doujinshi</option>
                    <option value="manhwa">Manhwa</option>
                    <option value="manhua">Manhua</option>
                </select>

                <select wire:model.live="status" class="px-3 py-2 text-sm border border-gray-300 rounded">
                    <option value="">Tous les statuts</option>
                    <option value="publishing">En cours de publication</option>
                    <option value="complete">Terminé</option>
                    <option value="hiatus">En pause</option>
                    <option value="discontinued">Abandonné</option>
                    <option value="upcoming">À venir</option>
                </select>
            @endif

            <select wire:model.live="genreId" class="px-3 py-2 text-sm border border-gray-300 rounded">
                <option value="">Tous les genres</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre['mal_id'] }}">{{ $genre['name'] }}</option>
                @endforeach
            </select>

            <select wire:model.live="orderBy" class="px-3 py-2 text-sm border border-gray-300 rounded">
                <option value="">Tri par défaut</option>
                <option value="score">Score</option>
                <option value="popularity">Popularité</option>
                <option value="title">Titre</option>
                <option value="start_date">Date de sortie</option>
            </select>

            <select wire:model.live="sort" class="px-3 py-2 text-sm border border-gray-300 rounded">
                <option value="desc">Décroissant</option>
                <option value="asc">Croissant</option>
            </select>
        </div>
    @endif

    <div wire:loading class="text-sm text-gray-400 mt-4">Recherche en cours...</div>

    @if ($errorMessage)
        <p class="mt-4 text-red-600">{{ $errorMessage }}</p>
    @elseif (empty($results) && trim($query) !== '')
        <p class="mt-4 text-gray-500">Aucun résultat pour cette recherche.</p>
    @endif

    @if (! empty($results))
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mt-6">
            @foreach ($results as $result)
                @switch ($category)
                    @case ('manga')
                        <x-anime-card
                            :mal-id="$result['mal_id']"
                            :image-url="$result['images']['jpg']['image_url'] ?? ''"
                            :title="$result['title']"
                            :score="$result['score'] ?? null"
                            :href="route('manga.show', $result['mal_id'])"
                        />
                        @break
                    @case ('people')
                        <x-anime-card
                            :mal-id="$result['mal_id']"
                            :image-url="$result['images']['jpg']['image_url'] ?? ''"
                            :title="$result['name']"
                            :href="route('mangaka.show', $result['mal_id'])"
                        />
                        @break
                    @case ('producers')
                        <x-anime-card
                            :mal-id="$result['mal_id']"
                            :image-url="$result['images']['jpg']['image_url'] ?? ''"
                            :title="$result['titles'][0]['title'] ?? 'Studio'"
                            :href="route('studio.show', $result['mal_id'])"
                        />
                        @break
                    @default
                        <x-anime-card
                            :mal-id="$result['mal_id']"
                            :image-url="$result['images']['jpg']['image_url'] ?? ''"
                            :title="$result['title']"
                            :score="$result['score'] ?? null"
                        />
                @endswitch
            @endforeach
        </div>

        <div class="flex gap-4 mt-6">
            <button type="button" wire:click="previousPage" @disabled($page <= 1) class="px-4 py-2 text-sm border border-gray-300 rounded disabled:opacity-40">
                Précédent
            </button>
            <button type="button" wire:click="nextPage" @disabled(! $hasNextPage) class="px-4 py-2 text-sm border border-gray-300 rounded disabled:opacity-40">
                Suivant
            </button>
        </div>
    @endif
</div>
