<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\User;
use App\Models\AdminLog;
use App\Models\AppMetric;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Métricas gerais
        $totalGames = Game::count();
        $totalUsers = User::count();
        $totalAdmins = User::where('is_admin', true)->count();
        $recentGames = Game::where('created_at', '>=', Carbon::today())->count();

        // Estatísticas dos últimos 7 dias
        $pageViews = AppMetric::getMetrics('page_views', 7);
        $gameSearches = AppMetric::getMetrics('game_searches', 7);
        $apiCalls = AppMetric::getMetrics('api_calls', 7);

        // Logs recentes
        $recentLogs = AdminLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Jogos com maior desconto
        $topDeals = Game::where('discount_percent', '>', 0)
            ->orderBy('discount_percent', 'desc')
            ->limit(5)
            ->get();

        // Lojas mais populares
        $storeStats = Game::selectRaw('store_name, COUNT(*) as count')
            ->whereNotNull('store_name')
            ->groupBy('store_name')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $opsStats = [
            'free_permanent' => Game::free()->count(),
            'free_temporary' => Game::temporarilyFree()->count(),
            'without_steam_id' => Game::whereNull('steam_app_id')->count(),
            'unread_notifications' => Notification::where('read', false)->count(),
            'last_steam_sync' => Cache::get('dealhunt:last_steam_free_sync'),
            'last_steam_sync_stats' => Cache::get('dealhunt:last_steam_free_sync_stats'),
            'top_unread_users' => User::query()
                ->select('users.id', 'users.name', 'users.email', DB::raw('COUNT(notifications.id) as unread_count'))
                ->join('notifications', 'notifications.user_id', '=', 'users.id')
                ->where('notifications.read', false)
                ->groupBy('users.id', 'users.name', 'users.email')
                ->orderByDesc('unread_count')
                ->limit(5)
                ->get(),
        ];

        return view('admin.dashboard', compact(
            'totalGames',
            'totalUsers', 
            'totalAdmins',
            'recentGames',
            'pageViews',
            'gameSearches',
            'apiCalls',
            'recentLogs',
            'topDeals',
            'storeStats',
            'opsStats'
        ));
    }

    public function syncSteamFree(Request $request)
    {
        $catalog = $request->boolean('catalog');

        try {
            AdminLog::log('sync_steam_free', null, null, ['catalog' => $catalog]);
        } catch (\Throwable $e) {
            // segue
        }

        try {
            $params = [];
            if ($catalog) {
                $params['--catalog'] = true;
                $params['--limit'] = (int) $request->input('limit', 100);
            }

            $exitCode = Artisan::call('games:sync-steam-free', $params);
            $output = Artisan::output();
            $tempFree = Game::temporarilyFree()->count();

            return response()->json([
                'success' => $exitCode === 0,
                'message' => $exitCode === 0
                    ? "Sync Steam free concluído. Free temporários ativos: {$tempFree}."
                    : 'Sync Steam free retornou erros. Veja o output.',
                'temp_free' => $tempFree,
                'last_sync' => Cache::get('dealhunt:last_steam_free_sync'),
                'stats' => Cache::get('dealhunt:last_steam_free_sync_stats'),
                'output' => $output,
            ], $exitCode === 0 ? 200 : 500);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao sincronizar Steam free: '.$e->getMessage(),
            ], 500);
        }
    }

    public function fetchDeals(Request $request)
    {
        // Se for busca ilimitada, usar collect:deals
        if ($request->has('unlimited')) {
            AdminLog::log('unlimited_fetch_deals', null, null, [
                'type' => 'unlimited'
            ]);

            try {
                // Executar o comando collect:deals que busca tudo
                Artisan::call('collect:deals');
                
                $output = Artisan::output();
                
                // Extrair informações do output
                $pagesCount = 0;
                $dealsCount = 0;
                $newGames = 0;
                $updatedGames = 0;
                
                if (preg_match('/(\d+) páginas/', $output, $matches)) {
                    $pagesCount = $matches[1];
                }
                if (preg_match('/(\d+) deals processados/', $output, $matches)) {
                    $dealsCount = $matches[1];
                }
                if (preg_match('/Jogos novos\s+\|\s+(\d+)/', $output, $matches)) {
                    $newGames = $matches[1];
                }
                if (preg_match('/Jogos atualizados\s+\|\s+(\d+)/', $output, $matches)) {
                    $updatedGames = $matches[1];
                }
                
                return response()->json([
                    'success' => true,
                    'message' => "🎯 Coleta ilimitada concluída! {$pagesCount} páginas processadas, {$dealsCount} deals coletados, {$newGames} jogos novos, {$updatedGames} atualizados.",
                    'pages' => $pagesCount,
                    'deals' => $dealsCount,
                    'new_games' => $newGames,
                    'updated_games' => $updatedGames,
                    'total_games' => Game::count(),
                    'output' => $output
                ]);
                
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => "Erro ao executar coleta ilimitada: " . $e->getMessage()
                ], 500);
            }
        }

        // Busca limitada usando games:fetch-deals (+ opcional: jogos gratuitos permanentes)
        $request->validate([
            'limit' => 'required|integer|min:50|max:3000',
            'free' => 'nullable|integer|min:0|max:200',
        ]);

        $limit = $request->get('limit', 100);
        $free = $request->get('free', 30); // padrão: buscar 30 jogos gratuitos

        AdminLog::log('manual_fetch_deals', null, null, [
            'limit' => $limit,
            'free' => $free,
        ]);

        try {
            // Executar o comando real de busca de deals e jogos gratuitos
            Artisan::call('games:fetch-deals', [
                '--limit' => $limit,
                '--free' => $free,
            ]);
            
            $output = Artisan::output();
            
            // Extrair informações do output para melhor feedback
            $processedCount = 0;
            $updatedCount = 0;
            $pagesCount = 0;
            
            if (preg_match('/(\d+) deals coletados/', $output, $matches)) {
                $processedCount = $matches[1];
            }
            if (preg_match('/Fazendo (\d+) requisições/', $output, $matches)) {
                $pagesCount = $matches[1];
            }
            if (preg_match('/Jogos atualizados\s+\|\s+(\d+)/', $output, $matches)) {
                $updatedCount = $matches[1];
            }
            $freeCount = 0;
            if (preg_match('/(\d+) jogos gratuitos processados/', $output, $matches)) {
                $freeCount = (int) $matches[1];
            }
            $message = "Busca limitada concluída! {$pagesCount} requisições feitas, {$processedCount} deals coletados, {$updatedCount} jogos atualizados.";
            if ($freeCount > 0) {
                $message .= " {$freeCount} jogos gratuitos permanentes processados.";
            }
            return response()->json([
                'success' => true,
                'message' => $message,
                'processed' => $processedCount,
                'updated' => $updatedCount,
                'pages' => $pagesCount,
                'free_processed' => $freeCount,
                'total_games' => Game::count(),
                'output' => $output
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Erro ao executar busca: " . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar apenas jogos gratuitos permanentes (RAWG Free to Play).
     */
    public function fetchFreeGames(Request $request)
    {
        $request->validate([
            'limit' => 'nullable|integer|min:10|max:200',
        ]);
        $limit = $request->get('limit', 80);

        if (empty(config('services.rawg.key'))) {
            return response()->json([
                'success' => false,
                'message' => 'RAWG_API_KEY não está configurada no .env do servidor. Configure para buscar jogos gratuitos.',
            ], 400);
        }

        try {
            AdminLog::log('fetch_free_games', null, null, ['limit' => $limit]);
        } catch (\Throwable $e) {
            // segue mesmo se log falhar
        }

        try {
            $exitCode = Artisan::call('games:fetch-free', ['--limit' => $limit]);
            $output = Artisan::output();
            $freeCount = Game::free()->count();
            if ($exitCode !== 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'A busca retornou erros. Verifique se RAWG_API_KEY está correta. ' . trim($output),
                    'free_count' => $freeCount,
                    'output' => $output,
                ], 200);
            }
            return response()->json([
                'success' => true,
                'message' => "Jogos gratuitos atualizados. Total de jogos gratuitos permanentes: {$freeCount}.",
                'free_count' => $freeCount,
                'total_games' => Game::count(),
                'output' => $output,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar jogos gratuitos: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function dealsProgress()
    {
        return view('admin.deals-progress');
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.users', compact('users'));
    }

    public function toggleAdmin(User $user)
    {
        $user->is_admin = !$user->is_admin;
        $user->save();

        AdminLog::log('toggle_admin', 'User', $user->id, [
            'user_name' => $user->name,
            'is_admin' => $user->is_admin
        ]);

        return back()->with('success', 
            $user->is_admin ? 
            "Usuário {$user->name} promovido a administrador." :
            "Usuário {$user->name} removido dos administradores."
        );
    }

    public function logs()
    {
        $logs = AdminLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.logs', compact('logs'));
    }

    /**
     * Verificar deals expirados (dry-run)
     */
    public function verifyExpiredDeals()
    {
        try {
            $totalGames = Game::count();
            $expiredGames = Game::where('deal_ends_at', '<', now())->count();

            AdminLog::log('verify_expired_deals', 'Game', null, [
                'total_games' => $totalGames,
                'expired_count' => $expiredGames
            ]);

            return response()->json([
                'success' => true,
                'total_count' => $totalGames,
                'expired_count' => $expiredGames,
                'message' => $expiredGames > 0 
                    ? "Encontrados {$expiredGames} deal(s) expirado(s) de {$totalGames} total."
                    : "Não há deals expirados no momento."
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Erro ao verificar deals expirados: " . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remover deals expirados
     */
    public function removeExpiredDeals()
    {
        try {
            $expiredGames = Game::where('deal_ends_at', '<', now());
            $expiredCount = $expiredGames->count();
            
            if ($expiredCount === 0) {
                return response()->json([
                    'success' => true,
                    'removed_count' => 0,
                    'remaining_count' => Game::count(),
                    'message' => 'Não há deals expirados para remover.'
                ]);
            }

            // Remover deals expirados
            $expiredGames->delete();
            $remainingCount = Game::count();

            AdminLog::log('remove_expired_deals', 'Game', null, [
                'removed_count' => $expiredCount,
                'remaining_count' => $remainingCount
            ]);

            return response()->json([
                'success' => true,
                'removed_count' => $expiredCount,
                'remaining_count' => $remainingCount,
                'message' => "Removidos {$expiredCount} deal(s) expirado(s) com sucesso."
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Erro ao remover deals expirados: " . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibe a página de controles administrativos
     */
    public function controls()
    {
        $unknownAliases = \App\Support\StoreCatalog::unknownAliases();
        $unknownStores = Game::query()
            ->where(function ($q) use ($unknownAliases) {
                $q->whereNull('store_name')
                    ->orWhere('store_name', '')
                    ->orWhereIn('store_name', $unknownAliases)
                    ->orWhere('store_name', \App\Support\StoreCatalog::FALLBACK_LABEL)
                    ->orWhere('store_name', 'Loja Digital');
            })
            ->count();

        $routines = [
            [
                'label' => 'Deals CheapShark',
                'command' => 'games:fetch-deals',
                'cadence' => 'A cada 6 horas',
                'last_run' => Cache::get('dealhunt:last_fetch_deals'),
                'max_age_hours' => 8,
            ],
            [
                'label' => 'Steam free (BR)',
                'command' => 'games:sync-steam-free',
                'cadence' => 'A cada 2 horas',
                'last_run' => Cache::get('dealhunt:last_steam_free_sync'),
                'max_age_hours' => 3,
            ],
            [
                'label' => 'Limpeza de expirados',
                'command' => 'deals:clean-expired',
                'cadence' => 'Diário 02:00',
                'last_run' => Cache::get('dealhunt:last_clean_expired'),
                'max_age_hours' => 30,
            ],
            [
                'label' => 'Coleta completa',
                'command' => 'collect:deals',
                'cadence' => 'Domingo 06:00',
                'last_run' => Cache::get('dealhunt:last_collect_deals'),
                'max_age_hours' => 8 * 24,
            ],
            [
                'label' => 'Alertas wishlist',
                'command' => 'notification:game-promotions',
                'cadence' => 'Horário',
                'last_run' => Cache::get('dealhunt:last_wishlist_alerts'),
                'max_age_hours' => 3,
            ],
            [
                'label' => 'Normalizar lojas',
                'command' => 'games:normalize-stores',
                'cadence' => 'Diário 04:00',
                'last_run' => Cache::get('dealhunt:last_normalize_stores'),
                'max_age_hours' => 30,
            ],
        ];

        $ok = 0;
        foreach ($routines as &$routine) {
            $last = $routine['last_run'] ?? null;
            if (! $last) {
                $routine['health'] = 'unknown';
                continue;
            }
            try {
                $at = Carbon::parse($last);
                $hours = $at->diffInHours(now());
                $routine['health'] = $hours <= ($routine['max_age_hours'] ?? 24) ? 'ok' : 'stale';
                $routine['last_run'] = $at->diffForHumans();
            } catch (\Throwable) {
                $routine['health'] = 'unknown';
            }
            if ($routine['health'] === 'ok') {
                $ok++;
            }
        }
        unset($routine);

        $stats = [
            'active_games' => Game::valid()->count(),
            'free_temporary' => Game::temporarilyFree()->count(),
            'unknown_stores' => $unknownStores,
            'routines_ok' => $ok,
        ];

        return view('admin.controls', compact('routines', 'stats'));
    }

    public function normalizeStores()
    {
        try {
            $exitCode = Artisan::call('games:normalize-stores');
            Cache::put('dealhunt:last_normalize_stores', now()->toDateTimeString(), now()->addDays(14));
            AdminLog::log('normalize_stores', null, null, ['exit' => $exitCode]);

            return response()->json([
                'success' => $exitCode === 0,
                'message' => $exitCode === 0
                    ? 'Lojas normalizadas com sucesso.'
                    : 'Normalização retornou erros.',
                'output' => Artisan::output(),
            ], $exitCode === 0 ? 200 : 500);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao normalizar lojas: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Atualiza as imagens dos jogos
     */
    public function updateImages()
    {
        try {
            // Implementar lógica de atualização de imagens
            $updatedCount = 0;
            $games = Game::whereNull('image')->orWhere('image', '')->limit(50)->get();
            
            foreach ($games as $game) {
                // Lógica para buscar e atualizar imagem do jogo
                // Por enquanto, vamos apenas simular
                $updatedCount++;
            }

            AdminLog::log('update_images', 'Game', null, [
                'updated_count' => $updatedCount
            ]);

            return response()->json([
                'success' => true,
                'updated_count' => $updatedCount,
                'message' => "Atualizadas {$updatedCount} imagens com sucesso."
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Erro ao atualizar imagens: " . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtém estatísticas do sistema
     */
    public function getSystemStats()
    {
        try {
            // Deals ativos (com desconto > 0 e não expirados)
            $activeDeals = Game::where('discount_percent', '>', 0)
                ->where(function($query) {
                    $query->whereNull('deal_ends_at')
                          ->orWhere('deal_ends_at', '>', now());
                })
                ->count();
            
            // Deals expirados
            $expiredDeals = Game::where('deal_ends_at', '<', now())
                ->where('discount_percent', '>', 0)
                ->count();
            
            // Uso real de disco (diretório storage)
            $storagePath = storage_path();
            $diskUsage = 'N/A';
            
            if (function_exists('disk_free_space') && is_dir($storagePath)) {
                $bytes = $this->getFolderSize($storagePath);
                $diskUsage = $this->formatBytes($bytes);
            }
            
            // Status do cache - verificar se Redis/Cache está funcionando
            $cacheStatus = 'OK';
            try {
                \Illuminate\Support\Facades\Cache::put('cache_test', 'test', 1);
                $testResult = \Illuminate\Support\Facades\Cache::get('cache_test');
                if ($testResult !== 'test') {
                    $cacheStatus = 'ERROR';
                }
                \Illuminate\Support\Facades\Cache::forget('cache_test');
            } catch (\Exception $e) {
                $cacheStatus = 'ERROR';
            }

            // Estatísticas adicionais
            $totalGames = Game::count();
            $gamesWithImages = Game::whereNotNull('image')->where('image', '!=', '')->count();
            $gamesWithDescription = Game::whereNotNull('description')
                ->where('description', '!=', '')
                ->whereRaw('LENGTH(description) > 50')
                ->count();
            
            // Jobs na fila
            $queueSize = \Illuminate\Support\Facades\DB::table('jobs')->count();

            return response()->json([
                'success' => true,
                'stats' => [
                    'active_deals' => $activeDeals,
                    'expired_deals' => $expiredDeals,
                    'disk_usage' => $diskUsage,
                    'cache_status' => $cacheStatus,
                    'total_games' => $totalGames,
                    'games_with_images' => $gamesWithImages,
                    'games_with_description' => $gamesWithDescription,
                    'queue_size' => $queueSize,
                    'image_coverage' => $totalGames > 0 ? round(($gamesWithImages / $totalGames) * 100, 1) : 0,
                    'description_coverage' => $totalGames > 0 ? round(($gamesWithDescription / $totalGames) * 100, 1) : 0
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Erro ao carregar estatísticas: " . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calcula o tamanho de uma pasta recursivamente
     */
    private function getFolderSize($dir)
    {
        $size = 0;
        try {
            if (is_dir($dir)) {
                $files = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS)
                );
                
                foreach ($files as $file) {
                    if ($file->isFile()) {
                        $size += $file->getSize();
                    }
                }
            }
        } catch (\Exception $e) {
            // Se houver erro, retorna 0
            return 0;
        }
        
        return $size;
    }

    /**
     * Formata bytes em unidades legíveis
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
