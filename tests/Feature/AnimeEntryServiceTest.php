<?php

namespace Tests\Feature;

use App\Enums\AnimeStatus;
use App\Models\User;
use App\Services\AnimeEntryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnimeEntryServiceTest extends TestCase
{
    use RefreshDatabase;

    private AnimeEntryService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(AnimeEntryService::class);
    }

    public function test_creates_a_new_entry(): void
    {
        $user = User::factory()->create();

        $entry = $this->service->createOrUpdateEntry($user, 5114, ['status' => AnimeStatus::Watching->value]);

        $this->assertDatabaseHas('anime_entries', [
            'user_id' => $user->id,
            'mal_id' => 5114,
            'status' => 'watching',
        ]);
        $this->assertSame(AnimeStatus::Watching, $entry->status);
    }

    public function test_updating_an_existing_entry_does_not_duplicate_the_row(): void
    {
        $user = User::factory()->create();

        $this->service->createOrUpdateEntry($user, 5114, ['status' => AnimeStatus::Watching->value]);
        $this->service->createOrUpdateEntry($user, 5114, ['status' => AnimeStatus::Completed->value]);

        $this->assertSame(1, $user->animeEntries()->count());
        $this->assertSame(AnimeStatus::Completed, $this->service->findForUser($user, 5114)->status);
    }

    public function test_deletes_an_entry(): void
    {
        $user = User::factory()->create();
        $this->service->createOrUpdateEntry($user, 5114, ['status' => AnimeStatus::Watching->value]);

        $this->service->deleteEntry($user, 5114);

        $this->assertNull($this->service->findForUser($user, 5114));
    }

    public function test_groups_entries_by_status(): void
    {
        $user = User::factory()->create();
        $this->service->createOrUpdateEntry($user, 1, ['status' => AnimeStatus::Watching->value]);
        $this->service->createOrUpdateEntry($user, 2, ['status' => AnimeStatus::Completed->value]);
        $this->service->createOrUpdateEntry($user, 3, ['status' => AnimeStatus::Watching->value]);

        $grouped = $this->service->groupedForUser($user);

        $this->assertCount(2, $grouped->get('watching'));
        $this->assertCount(1, $grouped->get('completed'));
    }

    public function test_get_for_user_by_status_respects_limit(): void
    {
        $user = User::factory()->create();
        foreach (range(1, 5) as $malId) {
            $this->service->createOrUpdateEntry($user, $malId, ['status' => AnimeStatus::Watching->value]);
        }

        $limited = $this->service->getForUserByStatus($user, AnimeStatus::Watching, 2);

        $this->assertCount(2, $limited);
    }

    public function test_entries_are_scoped_per_user(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $this->service->createOrUpdateEntry($userA, 5114, ['status' => AnimeStatus::Watching->value]);

        $this->assertNull($this->service->findForUser($userB, 5114));
    }
}
