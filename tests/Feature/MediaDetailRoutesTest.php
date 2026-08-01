<?php

namespace Tests\Feature;

use App\Services\JikanService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MediaDetailRoutesTest extends TestCase
{
    public function test_manga_detail_page_renders(): void
    {
        $this->mock(JikanService::class, function ($mock) {
            $mock->shouldReceive('getMangaById')->once()->with(1)->andReturn([
                'data' => ['mal_id' => 1, 'title' => 'Berserk', 'images' => ['jpg' => ['image_url' => 'x.jpg']]],
            ]);
        });

        $response = $this->get('/manga/1');

        $response->assertOk();
        $response->assertSee('Berserk');
    }

    public function test_manga_detail_redirects_to_search_on_jikan_failure(): void
    {
        $this->mock(JikanService::class, function ($mock) {
            $mock->shouldReceive('getMangaById')->once()->andThrow(
                new RequestException(new Response(Http::response([], 404)->wait()))
            );
        });

        $response = $this->get('/manga/999999');

        $response->assertRedirect(route('search'));
    }

    public function test_mangaka_detail_page_renders(): void
    {
        $this->mock(JikanService::class, function ($mock) {
            $mock->shouldReceive('getPersonById')->once()->with(1)->andReturn([
                'data' => ['mal_id' => 1, 'name' => 'Kentaro Miura', 'images' => ['jpg' => ['image_url' => 'x.jpg']]],
            ]);
        });

        $response = $this->get('/mangaka/1');

        $response->assertOk();
        $response->assertSee('Kentaro Miura');
    }

    public function test_studio_detail_page_renders_with_produced_anime(): void
    {
        $this->mock(JikanService::class, function ($mock) {
            $mock->shouldReceive('getProducerById')->once()->with(1)->andReturn([
                'data' => ['mal_id' => 1, 'titles' => [['type' => 'Default', 'title' => 'Madhouse']], 'images' => ['jpg' => ['image_url' => 'x.jpg']]],
            ]);
            $mock->shouldReceive('getAnimeByProducer')->once()->with(1)->andReturn([
                'data' => [['mal_id' => 5114, 'title' => 'Fullmetal Alchemist: Brotherhood', 'images' => ['jpg' => ['image_url' => 'y.jpg']]]],
            ]);
        });

        $response = $this->get('/studio/1');

        $response->assertOk();
        $response->assertSee('Madhouse');
        $response->assertSee('Fullmetal Alchemist: Brotherhood');
    }
}
