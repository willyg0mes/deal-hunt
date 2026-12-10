<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Busca de deals — a cada 6h (CheapShark exige User-Agent; ver App\Support\CheapShark)
Schedule::command('games:fetch-deals --limit=200 --free=20')
    ->everySixHours()
    ->withoutOverlapping()
    ->description('Busca automática de deals CheapShark + free RAWG');

// Promoções Steam grátis (BR) — CheapShark não detecta free weekends / 100% off
Schedule::command('games:sync-steam-free')
    ->everyTwoHours()
    ->withoutOverlapping()
    ->description('Sync Steam free specials (cc=BR)');

// Limpeza de deals expirados (marca inativos / remove conforme comando)
Schedule::command('deals:clean-expired --force')
    ->daily()
    ->at('02:00')
    ->withoutOverlapping()
    ->description('Limpeza automática diária de deals expirados');

// Coleta completa semanal
Schedule::command('collect:deals')
    ->weekly()
    ->sundays()
    ->at('06:00')
    ->withoutOverlapping()
    ->description('Coleta completa semanal de deals');

// Notificações: somente wishlist (sem blast genérico)
Schedule::command('notification:game-promotions --min-discount=30')
    ->hourly()
    ->withoutOverlapping()
    ->description('Alertas de wishlist para descontos 30%+');

Schedule::command('notifications:prune --read --older-than=30')
    ->daily()
    ->at('03:30')
    ->withoutOverlapping()
    ->description('Remove notificações lidas com mais de 30 dias');

Schedule::command('games:normalize-stores')
    ->daily()
    ->at('04:00')
    ->withoutOverlapping()
    ->description('Normaliza nomes de lojas (CheapShark IDs)');

Schedule::command('currency:update-rates')
    ->daily()
    ->at('05:00')
    ->withoutOverlapping()
    ->description('Atualiza taxas de câmbio');
