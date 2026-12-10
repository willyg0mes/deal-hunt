<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use App\Support\GameCatalogQuery;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::with('categories')->valid();
        GameCatalogQuery::apply($query, $request);

        $games = $query->paginate(20)->appends($request->only(GameCatalogQuery::filterKeys()));

        $storeNames = Game::valid()
            ->distinct()
            ->whereNotNull('store_name')
            ->where('store_name', '!=', '')
            ->pluck('store_name')
            ->map(fn ($name) => \App\Support\StoreCatalog::displayName((string) $name))
            ->unique()
            ->sort(function (string $a, string $b) {
                $fallback = \App\Support\StoreCatalog::FALLBACK_LABEL;
                if ($a === $fallback) {
                    return 1;
                }
                if ($b === $fallback) {
                    return -1;
                }

                return strcasecmp($a, $b);
            })
            ->values();

        $topGames = Game::valid()
            ->where('discount_percent', '>', 0)
            ->where(function ($q) {
                $q->where('is_free_temporarily', false)->orWhereNull('is_free_temporarily');
            })
            ->orderByDesc('discount_percent')
            ->orderBy('sale_price')
            ->take(15)
            ->get();

        $freeNowGames = Game::with('categories')
            ->activeFree()
            ->temporarilyFree()
            ->orderByDesc('steam_price_checked_at')
            ->take(8)
            ->get();

        $categories = Category::orderBy('name')->get();

        if ($request->ajax()) {
            return view('partials.games-list', compact('games'))->render();
        }

        return view('home', compact('games', 'storeNames', 'topGames', 'categories', 'freeNowGames'));
    }
}
