<div>
    @auth
        <div class="flex items-center gap-2">
            <select
                wire:change="updateStatus($event.target.value)"
                class="px-3 py-2 text-sm border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
                <option value="" @selected(! $currentStatus) disabled>Ajouter à ma liste</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($currentStatus === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>

            @if ($currentStatus)
                <button
                    type="button"
                    wire:click="removeFromList"
                    wire:confirm="Retirer cet anime de votre liste ?"
                    class="text-sm text-red-600 hover:underline"
                >
                    Retirer
                </button>
            @endif
        </div>
    @else
        <a
            href="{{ route('login') }}"
            class="inline-block px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700"
        >
            Connectez-vous pour ajouter à votre liste
        </a>
    @endauth
</div>
