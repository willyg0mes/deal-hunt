<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Services\SteamStoreService;
use Illuminate\Console\Command;

class RepairSteamCoverImages extends Command
{
    protected $signature = 'games:repair-steam-covers
        {--limit=200 : Máximo de jogos a inspecionar}
        {--id=* : IDs específicos de games}
        {--dry-run : Só reporta, não grava}';

    protected $description = 'Repara capas Steam cujo CDN clássico (header.jpg) retorna 404, usando header_image da API';

    public function handle(SteamStoreService $steam): int
    {
        $limit = max(1, (int) $this->option('limit'));
        $ids = array_values(array_filter(array_map('intval', (array) $this->option('id'))));
        $dryRun = (bool) $this->option('dry-run');

        $query = Game::query()
            ->where(function ($q) {
                $q->whereNotNull('steam_app_id')
                    ->orWhere('image', 'like', '%steam%apps%')
                    ->orWhere('image', 'like', '%steamstatic%');
            })
            ->orderByDesc('id');

        if ($ids !== []) {
            $query->whereIn('id', $ids);
        }

        $games = $query->limit($limit)->get();

        if ($games->isEmpty()) {
            $this->warn('Nenhum jogo Steam encontrado.');

            return self::SUCCESS;
        }

        $this->info(($dryRun ? '[dry-run] ' : '')."Inspecionando {$games->count()} jogo(s)...");

        $fixed = 0;
        $ok = 0;
        $skipped = 0;

        foreach ($games as $game) {
            $appId = $game->resolveSteamAppId();
            if (! $appId) {
                $skipped++;
                continue;
            }

            $classic = Game::steamHeaderUrl($appId);
            $current = trim((string) ($game->getAttributes()['image'] ?? ''));

            $needsRepair = false;
            if ($current === '' || str_contains($current, 'placeholder')) {
                $needsRepair = true;
            } elseif (! $steam->remoteAssetExists($current)) {
                $needsRepair = true;
            } elseif (
                str_contains($current, '/steam/apps/'.$appId.'/header.jpg')
                && ! str_contains($current, 'store_item_assets')
                && ! $steam->remoteAssetExists($classic)
            ) {
                $needsRepair = true;
            }

            if (! $needsRepair) {
                // Ainda assim aquece cache de hero/header para accessors
                $steam->resolveHeaderImageUrl($appId);
                $steam->resolveLibraryHeroUrl($appId);
                $ok++;
                continue;
            }

            $resolved = $steam->resolveHeaderImageUrl($appId);
            $steam->resolveLibraryHeroUrl($appId);

            if ($resolved === $current) {
                $skipped++;
                $this->line("— #{$game->id} {$game->title}: sem URL melhor");
                continue;
            }

            $this->line(($dryRun ? '~' : '✓')." #{$game->id} {$game->title}");
            $this->line("  {$current}");
            $this->line("  → {$resolved}");

            if (! $dryRun) {
                $game->image = $resolved;
                if (empty($game->steam_app_id)) {
                    $game->steam_app_id = $appId;
                }
                $game->save();
            }

            $fixed++;
            usleep(150000);
        }

        $this->newLine();
        $this->table(['Métrica', 'Qtd'], [
            ['OK (já válidas)', $ok],
            ['Reparadas', $fixed],
            ['Sem AppID / sem melhoria', $skipped],
        ]);

        return self::SUCCESS;
    }
}
