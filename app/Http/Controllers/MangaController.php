<?php

namespace App\Http\Controllers;

use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MangaController extends Controller
{
    public function show(int $malId, JikanService $jikan): View|RedirectResponse
    {
        try {
            $response = $jikan->getMangaById($malId);
        } catch (RequestException) {
            return redirect()->route('search')
                ->with('error', 'Ce manga est introuvable ou le service Jikan est indisponible.');
        }

        return view('pages.manga-detail', ['manga' => $response['data']]);
    }
}
