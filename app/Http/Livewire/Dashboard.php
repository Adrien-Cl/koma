<?php

namespace App\Http\Livewire;

use App\Enums\AnimeStatus;
use App\Models\AnimeEntry;
use App\Services\AnimeEntryService;
use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * "Ma Liste" page — the user's anime list grouped by status.
 *
 * Only the user-owned fields (status, score, episodes_watched) come from
 * AnimeEntryService/the database; title, image and total episode count are
 * fetched live from JikanService::getAnimeById at render time — Jikan stays
 * the source of truth for anime metadata, never duplicated into the DB.
 */
#[Layout('layouts::app')]
class Dashboard extends Component
{
    public string $activeTab = AnimeStatus::Watching->value;

    public ?string $loadError = null;

    public function setTab(string $status): void
    {
        $this->activeTab = $status;
    }

    public function render()
    {
        return view('livewire.dashboard', [
            'statuses' => AnimeStatus::cases(),
            'groupedEntries' => $this->groupedEntries(),
        ]);
    }

    private function groupedEntries(): Collection
    {
        $entries = app(AnimeEntryService::class)->getForUser(Auth::user());

        return $entries
            ->map(fn (AnimeEntry $entry) => $this->enrich($entry))
            ->filter()
            ->groupBy(fn (array $entry) => $entry['status']);
    }

    private function enrich(AnimeEntry $entry): ?array
    {
        try {
            $response = app(JikanService::class)->getAnimeById($entry->mal_id);
            $anime = $response['data'] ?? [];
        } catch (RequestException $e) {
            Log::error('Jikan anime fetch failed for watchlist entry', ['mal_id' => $entry->mal_id, 'exception' => $e]);
            $this->loadError = 'Certains titres de votre liste sont momentanément indisponibles.';

            return null;
        }

        return [
            'mal_id' => $entry->mal_id,
            'status' => $entry->status->value,
            'score' => $entry->score,
            'episodes_watched' => $entry->episodes_watched,
            'episodes_total' => $anime['episodes'] ?? null,
            'title' => $anime['title'] ?? '?',
            'image_url' => $anime['images']['jpg']['image_url'] ?? '',
        ];
    }
}
