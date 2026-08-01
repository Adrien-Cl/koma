<?php

namespace App\Http\Livewire;

use App\Enums\AnimeStatus;
use App\Http\Requests\StoreAnimeEntryRequest;
use App\Services\AnimeEntryService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * "Ajouter à ma liste" bouton/sélecteur affiché sur la fiche anime.
 *
 * Rules from StoreAnimeEntryRequest are reused via $this->validate() rather
 * than duplicated, since Livewire component actions aren't bound to an
 * Illuminate\Http\Request instance a FormRequest can hook into directly.
 */
class AnimeListButton extends Component
{
    public int $malId;

    public ?string $currentStatus = null;

    public function mount(int $malId): void
    {
        $this->malId = $malId;

        if (Auth::check()) {
            $entry = app(AnimeEntryService::class)->findForUser(Auth::user(), $malId);
            $this->currentStatus = $entry?->status->value;
        }
    }

    public function updateStatus(string $status): void
    {
        abort_unless(Auth::check(), 403);

        $this->validate(
            ['status' => (new StoreAnimeEntryRequest)->rules()['status']],
            [],
            ['status' => 'status'],
        );

        app(AnimeEntryService::class)->createOrUpdateEntry(Auth::user(), $this->malId, [
            'status' => $status,
        ]);

        $this->currentStatus = $status;
    }

    public function removeFromList(): void
    {
        abort_unless(Auth::check(), 403);

        app(AnimeEntryService::class)->deleteEntry(Auth::user(), $this->malId);
        $this->currentStatus = null;
    }

    public function render()
    {
        return view('livewire.anime-list-button', ['statuses' => AnimeStatus::cases()]);
    }
}
