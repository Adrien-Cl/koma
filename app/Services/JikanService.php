<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Only class allowed to talk to the Jikan API.
 *
 * Jikan enforces a rate limit of 3 requests/second, so every response is
 * cached for a minimum of 24 hours (see services.jikan.cache_ttl). Every
 * call retries twice (200ms backoff) to absorb one-off connection/TLS
 * blips before giving up. Network or 4xx/5xx failures are surfaced via
 * ->throw() rather than swallowed, so callers must decide how to handle
 * \Illuminate\Http\Client\RequestException (e.g. showing a French error
 * message instead of a raw exception page).
 */
class JikanService
{
    /**
     * Search anime by title, with optional advanced filters.
     *
     * The query is lowercased/trimmed before being hashed into the cache key
     * so that "Naruto" and "naruto " don't create duplicate cache entries.
     * Every filter is folded into the cache key too, otherwise two different
     * filter combinations would silently return each other's cached results.
     *
     * @return array{data: array, pagination: array}
     *
     * @throws RequestException
     */
    public function searchAnime(
        string $query,
        int $page = 1,
        ?string $type = null,
        ?string $status = null,
        ?int $genreId = null,
        ?string $orderBy = null,
        ?string $sort = null,
    ): array {
        $key = sprintf(
            'jikan_search_%s_%d_%s_%s_%s_%s_%s',
            urlencode(mb_strtolower(trim($query))),
            $page,
            $type ?? '_',
            $status ?? '_',
            $genreId ?? '_',
            $orderBy ?? '_',
            $sort ?? '_',
        );

        return Cache::remember($key, $this->ttl(), function () use ($query, $page, $type, $status, $genreId, $orderBy, $sort) {
            $params = array_filter([
                'q' => $query,
                'page' => $page,
                'type' => $type,
                'status' => $status,
                'genres' => $genreId,
                'order_by' => $orderBy,
                'sort' => $sort,
            ], fn ($value) => $value !== null && $value !== '');

            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/anime', $params)
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch anime details by MyAnimeList ID.
     *
     * @return array{data: array}
     *
     * @throws RequestException
     */
    public function getAnimeById(int $malId): array
    {
        $key = "jikan_anime_{$malId}";

        return Cache::remember($key, $this->ttl(), function () use ($malId) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get("/anime/{$malId}")
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch the anime airing schedule for a given day of the week.
     *
     * $day must already be the lowercased English day name Jikan expects
     * (e.g. "monday"); date logic stays in the caller, not in this service.
     *
     * @return array{data: array}
     *
     * @throws RequestException
     */
    public function getScheduleForDay(string $day): array
    {
        $key = "jikan_schedules_{$day}";

        return Cache::remember($key, $this->ttl(), function () use ($day) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/schedules', ['filter' => $day])
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch anime airing in the current season.
     *
     * @return array{data: array, pagination: array}
     *
     * @throws RequestException
     */
    public function getCurrentSeason(int $page = 1): array
    {
        $key = "jikan_seasons_now_{$page}";

        return Cache::remember($key, $this->ttl(), function () use ($page) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/seasons/now', ['page' => $page])
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch the top anime ranking, optionally filtered (e.g. "bypopularity").
     *
     * @return array{data: array, pagination: array}
     *
     * @throws RequestException
     */
    public function getTopAnime(?string $filter = null, int $page = 1): array
    {
        $key = sprintf('jikan_top_%s_%d', $filter ?? '_', $page);

        return Cache::remember($key, $this->ttl(), function () use ($filter, $page) {
            $params = array_filter(['filter' => $filter, 'page' => $page], fn ($value) => $value !== null);

            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/top/anime', $params)
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch the list of anime genres, used to populate search filter dropdowns.
     *
     * @return array{data: array}
     *
     * @throws RequestException
     */
    public function getAnimeGenres(): array
    {
        $key = 'jikan_genres_anime';

        return Cache::remember($key, $this->ttl(), function () {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/genres/anime')
                ->throw()
                ->json();
        });
    }

    /**
     * Search manga by title, with optional advanced filters.
     *
     * Same query/cache-key normalization rules as searchAnime() — see that
     * method's docblock for the rationale.
     *
     * @return array{data: array, pagination: array}
     *
     * @throws RequestException
     */
    public function searchManga(
        string $query,
        int $page = 1,
        ?string $type = null,
        ?string $status = null,
        ?int $genreId = null,
        ?string $orderBy = null,
        ?string $sort = null,
    ): array {
        $key = sprintf(
            'jikan_search_manga_%s_%d_%s_%s_%s_%s_%s',
            urlencode(mb_strtolower(trim($query))),
            $page,
            $type ?? '_',
            $status ?? '_',
            $genreId ?? '_',
            $orderBy ?? '_',
            $sort ?? '_',
        );

        return Cache::remember($key, $this->ttl(), function () use ($query, $page, $type, $status, $genreId, $orderBy, $sort) {
            $params = array_filter([
                'q' => $query,
                'page' => $page,
                'type' => $type,
                'status' => $status,
                'genres' => $genreId,
                'order_by' => $orderBy,
                'sort' => $sort,
            ], fn ($value) => $value !== null && $value !== '');

            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/manga', $params)
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch manga details by MyAnimeList ID.
     *
     * @return array{data: array}
     *
     * @throws RequestException
     */
    public function getMangaById(int $malId): array
    {
        $key = "jikan_manga_{$malId}";

        return Cache::remember($key, $this->ttl(), function () use ($malId) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get("/manga/{$malId}")
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch the list of manga genres, used to populate search filter dropdowns.
     *
     * @return array{data: array}
     *
     * @throws RequestException
     */
    public function getMangaGenres(): array
    {
        $key = 'jikan_genres_manga';

        return Cache::remember($key, $this->ttl(), function () {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/genres/manga')
                ->throw()
                ->json();
        });
    }

    /**
     * Search people (mangaka, staff, voice actors) by name.
     *
     * @return array{data: array, pagination: array}
     *
     * @throws RequestException
     */
    public function searchPeople(string $query, int $page = 1): array
    {
        $key = sprintf('jikan_search_people_%s_%d', urlencode(mb_strtolower(trim($query))), $page);

        return Cache::remember($key, $this->ttl(), function () use ($query, $page) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/people', ['q' => $query, 'page' => $page])
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch a person (mangaka/staff/voice actor) by MyAnimeList ID, including
     * their associated anime/manga works.
     *
     * Uses the "/full" variant (vs plain /people/{id}) specifically to get
     * the anime/manga credit lists needed for the mangaka detail page.
     *
     * @return array{data: array}
     *
     * @throws RequestException
     */
    public function getPersonById(int $malId): array
    {
        $key = "jikan_person_{$malId}";

        return Cache::remember($key, $this->ttl(), function () use ($malId) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get("/people/{$malId}/full")
                ->throw()
                ->json();
        });
    }

    /**
     * Search producers (studios) by name.
     *
     * @return array{data: array, pagination: array}
     *
     * @throws RequestException
     */
    public function searchProducers(string $query, int $page = 1): array
    {
        $key = sprintf('jikan_search_producers_%s_%d', urlencode(mb_strtolower(trim($query))), $page);

        return Cache::remember($key, $this->ttl(), function () use ($query, $page) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/producers', ['q' => $query, 'page' => $page])
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch a producer (studio) by MyAnimeList ID.
     *
     * @return array{data: array}
     *
     * @throws RequestException
     */
    public function getProducerById(int $malId): array
    {
        $key = "jikan_producer_{$malId}";

        return Cache::remember($key, $this->ttl(), function () use ($malId) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get("/producers/{$malId}")
                ->throw()
                ->json();
        });
    }

    /**
     * Fetch anime produced by a given studio, for the studio detail page.
     *
     * @return array{data: array, pagination: array}
     *
     * @throws RequestException
     */
    public function getAnimeByProducer(int $producerId, int $page = 1): array
    {
        $key = "jikan_anime_by_producer_{$producerId}_{$page}";

        return Cache::remember($key, $this->ttl(), function () use ($producerId, $page) {
            return Http::baseUrl(config('services.jikan.base_url'))
                ->retry(2, 200)
                ->get('/anime', ['producers' => $producerId, 'page' => $page])
                ->throw()
                ->json();
        });
    }

    private function ttl(): \DateInterval|\DateTimeInterface|int
    {
        return now()->addHours(config('services.jikan.cache_ttl'));
    }
}
