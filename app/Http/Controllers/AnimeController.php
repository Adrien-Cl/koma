<?php

namespace App\Http\Controllers;

use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnimeController extends Controller
{
    public function show(int $malId, JikanService $jikan): View|RedirectResponse
    {
        try {
            $response = $jikan->getAnimeById($malId);
        } catch (RequestException) {
            return redirect()->route('search')
                ->with('error', 'Cet anime est introuvable ou le service Jikan est indisponible.');
        }

        return view('pages.anime-detail', ['anime' => $response['data']]);
    }
}
