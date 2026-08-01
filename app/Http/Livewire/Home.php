<?php

namespace App\Http\Livewire;

use App\Enums\AnimeStatus;
use App\Services\AnimeEntryService;
use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Page d'accueil de découverte — recherche mise en avant, anime du jour,
 * saison en cours et top populaire, alimentés par JikanService.
 *
 * Chaque section a son propre message d'erreur : une panne Jikan sur une
 * section ne doit pas faire disparaître les deux autres.
 */
#[Layout('layouts::app')]
class Home extends Component
{
    public string $heroQuery = '';

    public array $schedule = [];

    public ?string $scheduleError = null;

    public array $season = [];

    public ?string $seasonError = null;

    public array $topAnime = [];

    public ?string $topError = null;

    public array $myList = [];

    public ?string $myListError = null;

    public function mount(): void
    {
        $this->loadSchedule();
        $this->loadSeason();
        $this->loadTop();
        $this->loadMyList();
    }

    public function goToSearch(): void
    {
        $this->redirectRoute('search', ['query' => $this->heroQuery], navigate: true);
    }

    public function render()
    {
        return view('livewire.home');
    }

    private function loadSchedule(): void
    {
        $day = strtolower(now()->format('l'));

        try {
            $response = app(JikanService::class)->getScheduleForDay($day);
            $this->schedule = $this->withLocalBroadcastTime($response['data'] ?? []);
        } catch (RequestException $e) {
            Log::error('Jikan schedule fetch failed', ['day' => $day, 'exception' => $e]);
            $this->scheduleError = 'Le programme du jour est momentanément indisponible.';
        }
    }

    /**
     * Jikan gives broadcast times in JST (e.g. "23:30", timezone "Asia/Tokyo").
     * Converts each entry's broadcast time to Europe/Paris and sorts the list
     * chronologically so the homepage widget reads as a real "today" calendar.
     * Entries without a broadcast time are pushed to the end, unsorted.
     */
    private function withLocalBroadcastTime(array $schedule): array
    {
        $withTime = [];
        $withoutTime = [];

        foreach ($schedule as $anime) {
            $time = $anime['broadcast']['time'] ?? null;
            $timezone = $anime['broadcast']['timezone'] ?? 'Asia/Tokyo';

            if (! $time) {
                $anime['broadcast_time_local'] = null;
                $withoutTime[] = $anime;

                continue;
            }

            $local = Carbon::createFromFormat('H:i', $time, $timezone)->setTimezone('Europe/Paris');
            $anime['broadcast_time_local'] = $local->format('H:i');
            $anime['broadcast_sort_key'] = $local->format('Hi');
            $withTime[] = $anime;
        }

        usort($withTime, fn (array $a, array $b) => $a['broadcast_sort_key'] <=> $b['broadcast_sort_key']);

        return [...$withTime, ...$withoutTime];
    }

    private function loadMyList(): void
    {
        if (! Auth::check()) {
            return;
        }

        $entries = app(AnimeEntryService::class)->getForUserByStatus(Auth::user(), AnimeStatus::Watching, 6);

        $this->myList = $entries->map(function ($entry) {
            try {
                $anime = app(JikanService::class)->getAnimeById($entry->mal_id)['data'] ?? [];
            } catch (RequestException $e) {
                Log::error('Jikan anime fetch failed for homepage list preview', ['mal_id' => $entry->mal_id, 'exception' => $e]);
                $this->myListError = 'Certains titres de votre liste sont momentanément indisponibles.';

                return null;
            }

            return [
                'mal_id' => $entry->mal_id,
                'title' => $anime['title'] ?? '?',
                'image_url' => $anime['images']['jpg']['image_url'] ?? '',
                'score' => $anime['score'] ?? null,
                'episodes_watched' => $entry->episodes_watched,
                'episodes_total' => $anime['episodes'] ?? null,
            ];
        })->filter()->all();
    }

    private function loadSeason(): void
    {
        try {
            $response = app(JikanService::class)->getCurrentSeason();
            $this->season = $response['data'] ?? [];
        } catch (RequestException $e) {
            Log::error('Jikan current season fetch failed', ['exception' => $e]);
            $this->seasonError = 'La saison en cours est momentanément indisponible.';
        }
    }

    private function loadTop(): void
    {
        try {
            $response = app(JikanService::class)->getTopAnime('bypopularity');
            $this->topAnime = $response['data'] ?? [];
        } catch (RequestException $e) {
            Log::error('Jikan top anime fetch failed', ['exception' => $e]);
            $this->topError = 'Le classement populaire est momentanément indisponible.';
        }
    }
}
