<?php

namespace App\Console\Commands;

use App\Events\NewNotification;
use App\Models\Game;
use App\Models\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendGamePromotionNotifications extends Command
{
    protected $signature = 'notification:game-promotions
                            {--min-discount=30 : Desconto mínimo para enviar notificação}
                            {--limit=50 : Máximo de jogos a avaliar por execução}';

    protected $description = 'Envia notificações apenas para usuários que têm o jogo na wishlist';

    public function handle(): int
    {
        $minDiscount = (int) $this->option('min-discount');
        $gameLimit = max(1, min(100, (int) $this->option('limit')));

        $this->info("Procurando jogos na wishlist com desconto >= {$minDiscount}%...");

        $gamesOnSale = Game::query()
            ->where('discount_percent', '>=', $minDiscount)
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where('sale_price', '<=', 0)
                    ->orWhereColumn('sale_price', '<', 'normal_price')
                    ->orWhere('is_free_temporarily', true);
            })
            ->whereHas('wishlistedBy')
            ->latest('updated_at')
            ->take($gameLimit)
            ->get();

        if ($gamesOnSale->isEmpty()) {
            $this->info('Nenhum jogo na wishlist com o desconto mínimo.');

            return self::SUCCESS;
        }

        $totalNotificationsSent = 0;

        foreach ($gamesOnSale as $game) {
            $this->line("  • {$game->title} — {$game->discount_percent}%");

            $users = $game->wishlistedBy()->get();
            $gameNotificationsSent = 0;
            $message = $this->generateNotificationMessage($game);

            foreach ($users as $user) {
                try {
                    $recent = Notification::query()
                        ->where('user_id', $user->id)
                        ->where('game_id', $game->id)
                        ->where('created_at', '>=', now()->subHours(24))
                        ->exists();

                    if ($recent) {
                        continue;
                    }

                    $notification = Notification::create([
                        'user_id' => $user->id,
                        'game_id' => $game->id,
                        'message' => $message,
                        'read' => false,
                    ]);

                    try {
                        event(new NewNotification($notification, $user));
                    } catch (\Throwable $e) {
                        Log::warning("WebSocket notificação user {$user->id}: ".$e->getMessage());
                    }

                    $gameNotificationsSent++;
                    $totalNotificationsSent++;
                } catch (\Throwable $e) {
                    Log::error("Erro notificação wishlist user {$user->id}: ".$e->getMessage());
                }
            }

            if ($gameNotificationsSent > 0) {
                $this->info("    {$gameNotificationsSent} notificação(ões)");
            }
        }

        $this->info("Total enviadas: {$totalNotificationsSent}");

        return self::SUCCESS;
    }

    private function generateNotificationMessage(Game $game): string
    {
        if ($game->isCurrentlyFree()) {
            return "Grátis agora: {$game->title}".($game->isTemporarilyFreeActive() ? ' (Steam)' : '');
        }

        $discount = (int) $game->discount_percent;
        $base = "{$game->title} está com {$discount}% OFF";

        if ($game->sale_price !== null && $game->normal_price) {
            $base .= ' — de US$ '.number_format((float) $game->normal_price, 2, '.', '')
                .' por US$ '.number_format((float) $game->sale_price, 2, '.', '');
        }

        return $base;
    }
}
