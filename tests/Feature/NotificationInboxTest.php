<?php

use App\Models\Game;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

test('user can clear all notifications', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    Notification::create([
        'user_id' => $user->id,
        'game_id' => null,
        'message' => 'Spam 1',
        'read' => false,
    ]);
    Notification::create([
        'user_id' => $user->id,
        'game_id' => null,
        'message' => 'Spam 2',
        'read' => true,
    ]);
    Notification::create([
        'user_id' => $other->id,
        'game_id' => null,
        'message' => 'Other user',
        'read' => false,
    ]);

    $this->actingAs($user)
        ->delete(route('notifications.destroyAll'))
        ->assertRedirect(route('notifications.index'));

    expect($user->notifications()->count())->toBe(0)
        ->and($other->notifications()->count())->toBe(1);
});

test('user can clear only read notifications', function () {
    $user = User::factory()->create();

    Notification::create([
        'user_id' => $user->id,
        'message' => 'Unread',
        'read' => false,
    ]);
    Notification::create([
        'user_id' => $user->id,
        'message' => 'Read',
        'read' => true,
    ]);

    $this->actingAs($user)
        ->delete(route('notifications.destroyRead'))
        ->assertRedirect(route('notifications.index'));

    expect($user->notifications()->count())->toBe(1)
        ->and($user->notifications()->first()->message)->toBe('Unread');
});

test('promotion notifications only go to wishlist users', function () {
    $wishlistUser = User::factory()->create();
    $otherUser = User::factory()->create();

    $game = Game::factory()->create([
        'is_active' => true,
        'discount_percent' => 80,
        'normal_price' => 20,
        'sale_price' => 4,
        'deal_ends_at' => now()->addDays(3),
    ]);

    $wishlistUser->wishlist()->attach($game->id);

    Artisan::call('notification:game-promotions', ['--min-discount' => 30]);

    expect(Notification::where('user_id', $wishlistUser->id)->where('game_id', $game->id)->count())->toBe(1)
        ->and(Notification::where('user_id', $otherUser->id)->count())->toBe(0);
});

test('notifications index is paginated', function () {
    $user = User::factory()->create();

    for ($i = 0; $i < 25; $i++) {
        Notification::create([
            'user_id' => $user->id,
            'message' => "N{$i}",
            'read' => false,
        ]);
    }

    $this->actingAs($user)
        ->get(route('notifications.index'))
        ->assertOk()
        ->assertSee('Limpar todas');
});
