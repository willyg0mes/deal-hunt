<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Support\StoreCatalog;
use Illuminate\Console\Command;

class NormalizeStoreNames extends Command
{
    protected $signature = 'games:normalize-stores';

    protected $description = 'Resolve e normaliza nomes de lojas (CheapShark IDs → canônico; fallback Outra loja)';

    public function handle(): int
    {
        $this->info('Normalizando nomes de lojas…');

        $updated = 0;

        Game::query()->orderBy('id')->chunkById(200, function ($games) use (&$updated) {
            foreach ($games as $game) {
                $rawName = $game->getAttributes()['store_name'] ?? null;
                $storeId = isset($game->getAttributes()['store'])
                    ? (string) $game->getAttributes()['store']
                    : null;

                $resolved = StoreCatalog::resolve($storeId, $rawName);

                if ((string) $rawName === $resolved) {
                    continue;
                }

                $game->forceFill(['store_name' => $resolved])->saveQuietly();
                $updated++;
            }
        });

        \Illuminate\Support\Facades\Cache::put(
            'dealhunt:last_normalize_stores',
            now()->toDateTimeString(),
            now()->addDays(14)
        );

        $this->info("Jogos atualizados: {$updated}");

        $stores = Game::query()
            ->selectRaw('store_name, COUNT(*) as total')
            ->groupBy('store_name')
            ->orderByDesc('total')
            ->get();

        foreach ($stores as $row) {
            $label = $row->store_name ?: '(vazio)';
            $this->line("- {$label}: {$row->total}");
        }

        return self::SUCCESS;
    }
}
