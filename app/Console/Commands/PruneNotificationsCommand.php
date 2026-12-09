<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Illuminate\Console\Command;

class PruneNotificationsCommand extends Command
{
    protected $signature = 'notifications:prune
                            {--read : Remover apenas notificações já lidas}
                            {--older-than=30 : Idade mínima em dias}
                            {--dry-run : Só contar, sem apagar}';

    protected $description = 'Remove notificações antigas para higiene do inbox';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('older-than'));
        $onlyRead = (bool) $this->option('read');
        $dryRun = (bool) $this->option('dry-run');

        $query = Notification::query()
            ->where('created_at', '<', now()->subDays($days));

        if ($onlyRead) {
            $query->where('read', true);
        }

        $count = (clone $query)->count();

        if ($count === 0) {
            $this->info('Nada para podar.');

            return self::SUCCESS;
        }

        if ($dryRun) {
            $this->info("Dry-run: {$count} notificação(ões) seriam removidas.");

            return self::SUCCESS;
        }

        $deleted = $query->delete();
        $this->info("Removidas {$deleted} notificação(ões) com mais de {$days} dia(s)".($onlyRead ? ' (somente lidas)' : '').'.');

        return self::SUCCESS;
    }
}
