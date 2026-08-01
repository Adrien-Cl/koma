<?php

namespace App\Http\Livewire;

use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * "Recherche / Découverte" page — live search against JikanService, across
 * anime, manga, mangaka (people) and studios (producers).
 *
 * Query, category and filters are bound to the URL via #[Url] so a search
 * is shareable/bookmarkable and the nav search bar can deep-link here.
 * Advanced filters (type/status/genre/order) only apply to anime and manga —
 * Jikan's /people and /producers endpoints only support a free-text query.
 */
#[Layout('layouts::app')]
class Search extends Component
{
    #[Url]
    public string $category = 'anime';

    #[Url]
    public string $query = '';

    #[Url]
    public string $type = '';

    #[Url]
    public string $status = '';

    #[Url(as: 'genre')]
    public ?int $genreId = null;

    #[Url(as: 'order_by')]
    public string $orderBy = '';

    #[Url]
    public string $sort = 'desc';

    public int $page = 1;

    public array $results = [];

    public array $genres = [];

    public bool $hasNextPage = false;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->loadGenres();

        $hasFilter = $this->type !== '' || $this->status !== '' || $this->genreId !== null || $this->orderBy !== '';

        if (mb_strlen(trim($this->query)) >= 2 || $hasFilter) {
            $this->search();
        }
    }

    /** Switching category clears filters that don't apply to the new category. */
    public function updatedCategory(): void
    {
        $this->type = '';
        $this->status = '';
        $this->genreId = null;
        $this->orderBy = '';
        $this->page = 1;
        $this->loadGenres();
        $this->search();
    }

    /**
     * Livewire lifecycle hook, fired on every wire:model.live change.
     * A short inline length guard is used here instead of a FormRequest:
     * this is a live filter parameter re-evaluated on every keystroke, not
     * a persisted form submission, so FormRequest ceremony isn't warranted.
     */
    public function updatedQuery(): void
    {
        $this->page = 1;
        $this->search();
    }

    public function updatedType(): void
    {
        $this->page = 1;
        $this->search();
    }

    public function updatedStatus(): void
    {
        $this->page = 1;
        $this->search();
    }

    public function updatedGenreId(): void
    {
        $this->page = 1;
        $this->search();
    }

    public function updatedOrderBy(): void
    {
        $this->page = 1;
        $this->search();
    }

    public function updatedSort(): void
    {
        $this->page = 1;
        $this->search();
    }

    public function search(): void
    {
        $hasFilter = $this->type !== '' || $this->status !== '' || $this->genreId !== null || $this->orderBy !== '';

        if (mb_strlen(trim($this->query)) < 2 && ! $hasFilter) {
            $this->results = [];
            $this->hasNextPage = false;
            $this->errorMessage = null;

            return;
        }

        try {
            $response = match ($this->category) {
                'manga' => app(JikanService::class)->searchManga(
                    $this->query,
                    $this->page,
                    $this->type ?: null,
                    $this->status ?: null,
                    $this->genreId,
                    $this->orderBy ?: null,
                    $this->sort ?: null,
                ),
                'people' => app(JikanService::class)->searchPeople($this->query, $this->page),
                'producers' => app(JikanService::class)->searchProducers($this->query, $this->page),
                default => app(JikanService::class)->searchAnime(
                    $this->query,
                    $this->page,
                    $this->type ?: null,
                    $this->status ?: null,
                    $this->genreId,
                    $this->orderBy ?: null,
                    $this->sort ?: null,
                ),
            };

            $this->results = $response['data'] ?? [];
            $this->hasNextPage = (bool) ($response['pagination']['has_next_page'] ?? false);
            $this->errorMessage = null;
        } catch (RequestException $e) {
            Log::error('Jikan search failed', ['category' => $this->category, 'query' => $this->query, 'page' => $this->page, 'exception' => $e]);
            $this->results = [];
            $this->hasNextPage = false;
            $this->errorMessage = 'La recherche est momentanément indisponible, réessayez plus tard.';
        }
    }

    public function nextPage(): void
    {
        $this->page++;
        $this->search();
    }

    public function previousPage(): void
    {
        if ($this->page > 1) {
            $this->page--;
            $this->search();
        }
    }

    public function render()
    {
        return view('livewire.search');
    }

    private function loadGenres(): void
    {
        if (! in_array($this->category, ['anime', 'manga'], true)) {
            $this->genres = [];

            return;
        }

        try {
            $response = $this->category === 'manga'
                ? app(JikanService::class)->getMangaGenres()
                : app(JikanService::class)->getAnimeGenres();
            $this->genres = $response['data'] ?? [];
        } catch (RequestException $e) {
            Log::error('Jikan genres fetch failed', ['category' => $this->category, 'exception' => $e]);
            $this->genres = [];
        }
    }
}
