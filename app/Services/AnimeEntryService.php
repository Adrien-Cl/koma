<?php

namespace App\Services;

use App\Enums\AnimeStatus;
use App\Models\AnimeEntry;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Owns CRUD on a user's anime list entries.
 * Never calls JikanService — anime metadata enrichment (title, image,
 * episode count) stays the caller's responsibility so this service only
 * deals with the user-owned fields (status, score, episodes_watched).
 */
class AnimeEntryService
{
    /**
     * Create the entry if it doesn't exist yet for this user/anime pair,
     * otherwise update it in place (one row per user per mal_id).
     */
    public function createOrUpdateEntry(User $user, int $malId, array $data): AnimeEntry
    {
        return $user->animeEntries()->updateOrCreate(
            ['mal_id' => $malId],
            $data,
        );
    }

    public function deleteEntry(User $user, int $malId): void
    {
        $user->animeEntries()->where('mal_id', $malId)->delete();
    }

    public function findForUser(User $user, int $malId): ?AnimeEntry
    {
        return $user->animeEntries()->where('mal_id', $malId)->first();
    }

    public function getForUser(User $user): Collection
    {
        return $user->animeEntries()->get();
    }

    /** @return Collection<string, Collection<int, AnimeEntry>> entries grouped by status value */
    public function groupedForUser(User $user): Collection
    {
        return $this->getForUser($user)->groupBy(fn (AnimeEntry $entry) => $entry->status->value);
    }

    /** @return Collection<int, AnimeEntry> entries with the given status, most recently updated first */
    public function getForUserByStatus(User $user, AnimeStatus $status, ?int $limit = null): Collection
    {
        $query = $user->animeEntries()->where('status', $status->value)->latest('updated_at');

        return $limit ? $query->limit($limit)->get() : $query->get();
    }
}
