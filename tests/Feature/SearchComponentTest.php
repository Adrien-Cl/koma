<?php

namespace Tests\Feature;

use App\Http\Livewire\Search;
use App\Services\JikanService;
use Livewire\Livewire;
use Tests\TestCase;

class SearchComponentTest extends TestCase
{
    public function test_anime_category_calls_search_anime(): void
    {
        $this->mock(JikanService::class, function ($mock) {
            $mock->shouldReceive('getAnimeGenres')->andReturn(['data' => []]);
            $mock->shouldReceive('searchAnime')->once()->andReturn(['data' => [], 'pagination' => []]);
        });

        Livewire::test(Search::class)->set('query', 'naruto');
    }

    public function test_switching_to_manga_category_calls_search_manga_and_resets_filters(): void
    {
        $this->mock(JikanService::class, function ($mock) {
            $mock->shouldReceive('getAnimeGenres')->andReturn(['data' => []]);
            $mock->shouldReceive('getMangaGenres')->andReturn(['data' => []]);
            $mock->shouldReceive('searchAnime')->andReturn(['data' => [], 'pagination' => []]);
            $mock->shouldReceive('searchManga')->once()->andReturn(['data' => [], 'pagination' => []]);
        });

        Livewire::test(Search::class)
            ->set('query', 'berserk')
            ->set('category', 'manga')
            ->assertSet('type', '')
            ->assertSet('genreId', null);
    }

    public function test_people_category_calls_search_people(): void
    {
        $this->mock(JikanService::class, function ($mock) {
            $mock->shouldReceive('getAnimeGenres')->andReturn(['data' => []]);
            $mock->shouldReceive('searchPeople')->once()->andReturn(['data' => [], 'pagination' => []]);
        });

        Livewire::test(Search::class)
            ->set('category', 'people')
            ->set('query', 'miura');
    }

    public function test_producers_category_calls_search_producers(): void
    {
        $this->mock(JikanService::class, function ($mock) {
            $mock->shouldReceive('getAnimeGenres')->andReturn(['data' => []]);
            $mock->shouldReceive('searchProducers')->once()->andReturn(['data' => [], 'pagination' => []]);
        });

        Livewire::test(Search::class)
            ->set('category', 'producers')
            ->set('query', 'madhouse');
    }
}
