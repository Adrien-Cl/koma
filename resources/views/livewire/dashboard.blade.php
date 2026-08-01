<div>
    <h1 class="text-2xl font-bold mb-6">Ma Liste</h1>

    @if ($loadError)
        <p class="text-red-600 mb-4">{{ $loadError }}</p>
    @endif

    <div class="flex gap-2 border-b border-gray-200 mb-6 overflow-x-auto">
        @foreach ($statuses as $status)
            <button
                type="button"
                wire:click="setTab('{{ $status->value }}')"
                class="px-4 py-2 text-sm font-medium whitespace-nowrap border-b-2 {{ $activeTab === $status->value ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}"
            >
                {{ $status->label() }}
            </button>
        @endforeach
    </div>

    @php $entries = $groupedEntries->get($activeTab, collect()); @endphp

    @if ($entries->isEmpty())
        <p class="text-gray-500">Aucun anime dans cette catégorie.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach ($entries as $entry)
                <x-anime-card
                    :mal-id="$entry['mal_id']"
                    :image-url="$entry['image_url']"
                    :title="$entry['title']"
                    :score="$entry['score']"
                    :episodes-watched="$entry['episodes_watched']"
                    :episodes-total="$entry['episodes_total']"
                />
            @endforeach
        </div>
    @endif
</div>
