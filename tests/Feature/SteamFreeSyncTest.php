<?php

use App\Models\Game;
use App\Services\SteamStoreService;
use Illuminate\Support\Facades\Http;

test('steam temporarily free detects 100 percent discount and gratuito', function () {
    $steam = app(SteamStoreService::class);

    expect($steam->isTemporarilyFree([
        'is_free' => true,
        'price_overview' => [
            'discount_percent' => 100,
            'final' => 499,
            'final_formatted' => 'Gratuito',
        ],
    ]))->toBeTrue();

    expect($steam->isTemporarilyFree([
        'is_free' => false,
        'price_overview' => [
            'discount_percent' => 50,
            'final' => 999,
            'final_formatted' => 'R$ 9,99',
        ],
    ]))->toBeFalse();
});

test('fetch deals does not overwrite active temporary steam free', function () {
    Http::fake([
        'www.cheapshark.com/*' => Http::response([
            [
                'dealID' => 'deal-juarez-1',
                'title' => 'Call of Juarez: Gunslinger',
                'storeID' => '23',
                'normalPrice' => '14.99',
                'salePrice' => '1.50',
                'savings' => '89.99',
                'steamAppID' => '204450',
                'thumb' => '/img.jpg',
            ],
        ], 200),
        'api.rawg.io/*' => Http::response(['results' => []], 200),
    ]);

    $game = Game::factory()->create([
        'title' => 'Call of Juarez: Gunslinger',
        'external_id' => 'deal-juarez-1',
        'steam_app_id' => 204450,
        'store' => '1',
        'store_name' => 'Steam',
        'normal_price' => 9.99,
        'sale_price' => 0,
        'discount_percent' => 100,
        'is_active' => true,
        'is_free_temporarily' => true,
        'free_temporary_until' => now()->addDay(),
        'deal_url' => 'https://store.steampowered.com/app/204450/',
    ]);

    $this->artisan('games:fetch-deals', ['--limit' => 1, '--free' => 0])
        ->assertSuccessful();

    $game->refresh();

    expect((float) $game->sale_price)->toBe(0.0)
        ->and($game->is_free_temporarily)->toBeTrue()
        ->and($game->store_name)->toBe('Steam');
});

test('sync steam free imports specials from steam search', function () {
    Http::fake([
        'store.steampowered.com/search/results/*' => Http::response([
            'success' => 1,
            'total_count' => 1,
            'results_html' => '<a data-ds-appid="204450"><span class="title">Call of Juarez: Gunslinger</span></a>',
        ], 200),
        'store.steampowered.com/api/appdetails*' => Http::response([
            '204450' => [
                'success' => true,
                'data' => [
                    'name' => 'Call of Juarez: Gunslinger',
                    'is_free' => true,
                    'header_image' => 'https://cdn.cloudflare.steamstatic.com/steam/apps/204450/header.jpg',
                    'short_description' => 'Western FPS',
                    'price_overview' => [
                        'currency' => 'BRL',
                        'initial' => 4999,
                        'final' => 499,
                        'discount_percent' => 100,
                        'final_formatted' => 'Gratuito',
                    ],
                    'screenshots' => [],
                    'movies' => [],
                    'platforms' => ['windows' => true],
                    'genres' => [['description' => 'Action']],
                    'developers' => ['Techland'],
                    'publishers' => ['Techland'],
                ],
            ],
        ], 200),
    ]);

    $this->artisan('games:sync-steam-free')->assertSuccessful();

    $game = Game::query()->where('steam_app_id', 204450)->first();

    expect($game)->not->toBeNull()
        ->and($game->is_free_temporarily)->toBeTrue()
        ->and((float) $game->sale_price)->toBe(0.0)
        ->and($game->store_name)->toBe('Steam')
        ->and($game->isCurrentlyFree())->toBeTrue();
});
