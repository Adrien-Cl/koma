<?php

namespace App\Http\Controllers;

use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProducerController extends Controller
{
    public function show(int $malId, JikanService $jikan): View|RedirectResponse
    {
        try {
            $response = $jikan->getProducerById($malId);
        } catch (RequestException) {
            return redirect()->route('search')
                ->with('error', 'Ce studio est introuvable ou le service Jikan est indisponible.');
        }

        try {
            $animeResponse = $jikan->getAnimeByProducer($malId);
            $producedAnime = $animeResponse['data'] ?? [];
        } catch (RequestException) {
            $producedAnime = [];
        }

        return view('pages.studio-detail', [
            'producer' => $response['data'],
            'producedAnime' => $producedAnime,
        ]);
    }
}
