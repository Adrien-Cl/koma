<?php

namespace App\Http\Livewire;

use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

/**
 * Barre de recherche rapide dans la navigation — aperçu de quelques
 * résultats anime + manga pendant la saisie, avec lien vers la page de
 * recherche complète pour aller plus loin (filtres, pagination, mangaka,
 * studios).
 *
 * Limité à anime/manga (pas mangaka/studios) pour garder l'aperçu rapide et
 * limiter le nombre d'appels Jikan déclenchés à chaque frappe.
 */
class NavSearch extends Component
{
    public string $query = '';

    public array $animeResults = [];

    public array $mangaResults = [];

    public ?string $errorMessage = null;

    public function updatedQuery(): void
    {
        if (mb_strlen(trim($this->query)) < 2) {
            $this->animeResults = [];
            $this->mangaResults = [];
            $this->errorMessage = null;

            return;
        }

        try {
            $anime = app(JikanService::class)->searchAnime($this->query);
            $manga = app(JikanService::class)->searchManga($this->query);
            $this->animeResults = array_slice($anime['data'] ?? [], 0, 4);
            $this->mangaResults = array_slice($manga['data'] ?? [], 0, 4);
            $this->errorMessage = null;
        } catch (RequestException $e) {
            Log::error('Jikan nav search failed', ['query' => $this->query, 'exception' => $e]);
            $this->animeResults = [];
            $this->mangaResults = [];
            $this->errorMessage = 'Recherche momentanément indisponible.';
        }
    }

    public function goToFullSearch(): void
    {
        $this->redirectRoute('search', ['query' => $this->query], navigate: true);
    }

    public function render()
    {
        return view('livewire.nav-search');
    }
}
