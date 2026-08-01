<?php

namespace App\Http\Controllers;

use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function show(int $malId, JikanService $jikan): View|RedirectResponse
    {
        try {
            $response = $jikan->getPersonById($malId);
        } catch (RequestException) {
            return redirect()->route('search')
                ->with('error', 'Ce mangaka est introuvable ou le service Jikan est indisponible.');
        }

        return view('pages.mangaka-detail', ['person' => $response['data']]);
    }
}
