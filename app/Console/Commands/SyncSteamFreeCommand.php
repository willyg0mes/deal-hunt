<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Services\SteamStoreService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SyncSteamFreeCommand extends Command
{
    protected $signature = 'games:sync-steam-free
                            {--catalog : Também revalida jogos do catálogo com steam_app_id / AppID na capa}
                            {--limit=200 : Máximo de apps a processar na varredura de catálogo}';

    protected $description = 'Sincroniza promoções Steam grátis (specials free BR) e revalida free temporários';

    public function __construct(protected SteamStoreService $steam)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $imported = 0;
        $updated = 0;
        $cleared = 0;
        $checked = 0;

        $this->info('Buscando free specials na Steam (cc=br)...');
        $specials = $this->steam->fetchCurrentlyFreeSpecials('br', 100);
        $this->info(count($specials).' app(s) na vitrine free+specials.');

        $seenAppIds = [];

        foreach ($specials as $row) {
            $appId = (int) $row['app_id'];
            $seenAppIds[$appId] = true;

            $details = $this->steam->getAppDetails($appId, 'brazilian');
            $checked++;

            if (! $details) {
                $this->warn("  App {$appId}: sem appdetails — pulando.");
                continue;
            }

            $normalized = $this->steam->normalize($details, $appId);
            if (! $this->steam->isTemporarilyFree($details) && ! $this->steam->isTemporarilyFree($normalized)) {
                // Specials list às vezes inclui F2P permanente sem "promo"
                if (empty($details['is_free'])) {
                    continue;
                }
            }

            $result = $this->upsertTemporaryFree($appId, $normalized, $details);
            if ($result === 'created') {
                $imported++;
            } elseif ($result === 'updated') {
                $updated++;
            }

            usleep(150000);
        }

        $this->info('Revalidando free temporários já no banco...');
        Game::query()
            ->where('is_free_temporarily', true)
            ->orderBy('id')
            ->chunkById(50, function ($games) use (&$cleared, &$checked, &$updated, $seenAppIds) {
                foreach ($games as $game) {
                    $appId = $this->steam->extractAppIdFromGame($game);
                    if (! $appId) {
                        continue;
                    }

                    // Já confirmado nesta execução via specials
                    if (isset($seenAppIds[$appId])) {
                        continue;
                    }

                    $details = $this->steam->getAppDetails($appId, 'brazilian');
                    $checked++;

                    if (! $details) {
                        continue;
                    }

                    $stillFree = $this->steam->isTemporarilyFree($details);
                    if ($stillFree) {
                        $normalized = $this->steam->normalize($details, $appId);
                        $this->applyTemporaryFreePayload($game, $appId, $normalized, $details);
                        $game->save();
                        $updated++;
                    } else {
                        $this->clearTemporaryFree($game);
                        $cleared++;
                        $this->line("  Cleared free temp: {$game->title} (app {$appId})");
                    }

                    usleep(150000);
                }
            });

        if ($this->option('catalog')) {
            $limit = max(1, min(500, (int) $this->option('limit')));
            $this->info("Varredura de catálogo (--catalog, limite {$limit})...");

            $query = Game::query()
                ->where(function ($q) {
                    $q->whereNotNull('steam_app_id')
                        ->orWhere('image', 'like', '%/apps/%')
                        ->orWhere('image', 'like', '%steam/apps/%');
                })
                ->where('is_free_permanently', false)
                ->orderByDesc('updated_at')
                ->limit($limit);

            foreach ($query->get() as $game) {
                $appId = $this->steam->extractAppIdFromGame($game);
                if (! $appId || isset($seenAppIds[$appId])) {
                    continue;
                }

                $details = $this->steam->getAppDetails($appId, 'brazilian');
                $checked++;
                if (! $details) {
                    continue;
                }

                if ($this->steam->isTemporarilyFree($details)) {
                    $normalized = $this->steam->normalize($details, $appId);
                    $this->applyTemporaryFreePayload($game, $appId, $normalized, $details);
                    $game->save();
                    $updated++;
                    $seenAppIds[$appId] = true;
                } elseif ($game->is_free_temporarily) {
                    $this->clearTemporaryFree($game);
                    $cleared++;
                } else {
                    $game->steam_app_id = $appId;
                    $game->steam_price_checked_at = now();
                    $game->save();
                }

                usleep(150000);
            }
        }

        Cache::put('dealhunt:last_steam_free_sync', now()->toIso8601String(), now()->addDays(7));
        Cache::put('dealhunt:last_steam_free_sync_stats', [
            'imported' => $imported,
            'updated' => $updated,
            'cleared' => $cleared,
            'checked' => $checked,
            'specials' => count($specials),
        ], now()->addDays(7));

        $this->table(['Métrica', 'Valor'], [
            ['Specials Steam', count($specials)],
            ['Appdetails checados', $checked],
            ['Importados', $imported],
            ['Atualizados', $updated],
            ['Free temp removidos', $cleared],
            ['Free temp ativos agora', Game::temporarilyFree()->count()],
        ]);

        Log::info('games:sync-steam-free finished', compact('imported', 'updated', 'cleared', 'checked'));

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $normalized
     * @param  array<string, mixed>  $details
     */
    protected function upsertTemporaryFree(int $appId, array $normalized, array $details): string
    {
        $game = Game::query()->where('steam_app_id', $appId)->first()
            ?? Game::query()->where('image', 'like', "%/apps/{$appId}/%")->first()
            ?? Game::query()->where('title', $normalized['name'] ?? '')->first();

        $created = false;
        if (! $game) {
            $game = new Game;
            $created = true;
        }

        $this->applyTemporaryFreePayload($game, $appId, $normalized, $details);
        $game->save();

        return $created ? 'created' : 'updated';
    }

    /**
     * @param  array<string, mixed>  $normalized
     * @param  array<string, mixed>  $details
     */
    protected function applyTemporaryFreePayload(Game $game, int $appId, array $normalized, array $details): void
    {
        $initialCents = (int) ($normalized['steam_initial_cents'] ?? 0);
        // Steam prices are in cents of local currency (BRL). Store USD-ish display via conversion path
        // expects USD — keep normal_price as BRL/100 converted roughly is wrong.
        // CheapShark stores USD. For Steam free we force sale_price=0; keep prior normal_price if set,
        // else approximate from Steam initial BRL cents / ~5.3 as coarse USD fallback.
        $existingNormal = (float) ($game->normal_price ?? 0);
        if ($existingNormal <= 0 && $initialCents > 0) {
            $approxUsd = round(($initialCents / 100) / 5.3, 2);
            $game->normal_price = max(0.01, $approxUsd);
        }

        $game->title = $normalized['name'] ?? $game->title ?? "Steam App {$appId}";
        $game->steam_app_id = $appId;
        $game->image = $normalized['background_image'] ?? Game::steamHeaderUrl($appId);
        $game->store = '1';
        $game->store_name = 'Steam';
        $game->sale_price = 0;
        $game->discount_percent = 100;
        $game->deal_url = "https://store.steampowered.com/app/{$appId}/";
        $game->is_active = true;
        $game->is_free_temporarily = true;
        $game->free_temporary_until = now()->addHours(48);
        $game->deal_ends_at = $game->free_temporary_until;
        $game->steam_price_checked_at = now();
        $game->free_description = $game->free_description ?: 'Promoção gratuita temporária na Steam (BR).';

        if (blank($game->description) || str_starts_with((string) $game->description, 'Oferta encontrada')) {
            $short = $normalized['short_description'] ?? null;
            $game->description = $short ?: 'Grátis agora na Steam.';
        }

        // F2P permanente (is_free sem price_overview / sem desconto 100%)
        $overview = is_array($details['price_overview'] ?? null) ? $details['price_overview'] : [];
        $discount = (int) ($overview['discount_percent'] ?? 0);
        if (! empty($details['is_free']) && $discount < 100 && $overview === []) {
            $game->is_free_permanently = true;
            $game->free_since = $game->free_since ?? now();
        }
    }

    protected function clearTemporaryFree(Game $game): void
    {
        $game->is_free_temporarily = false;
        $game->free_temporary_until = null;
        $game->steam_price_checked_at = now();
        // Não mexe em sale_price — próximo CheapShark fetch reidrata
        $game->save();
    }
}
