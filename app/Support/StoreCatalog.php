<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class StoreCatalog
{
    public const FALLBACK_LABEL = 'Outra loja';

    /**
     * Nomes canônicos alinhados à API CheapShark /1.0/stores (display amigável).
     *
     * @return array<string, string>
     */
    public static function idMap(): array
    {
        return [
            '1' => 'Steam',
            '2' => 'GamersGate',
            '3' => 'Green Man Gaming',
            '4' => 'Amazon',
            '5' => 'GameStop',
            '6' => 'Direct2Drive',
            '7' => 'GOG',
            '8' => 'EA App',
            '9' => 'Get Games',
            '10' => 'Shiny Loot',
            '11' => 'Humble Store',
            '12' => 'Desura',
            '13' => 'Ubisoft Connect',
            '14' => 'IndieGameStand',
            '15' => 'Fanatical',
            '16' => 'Gamesrocket',
            '17' => 'Games Republic',
            '18' => 'SilaGames',
            '19' => 'Playfield',
            '20' => 'ImperialGames',
            '21' => 'WinGameStore',
            '22' => 'FunStock Digital',
            '23' => 'GameBillet',
            '24' => 'Voidu',
            '25' => 'Epic Games',
            '26' => 'Razer Game Store',
            '27' => 'Gamesplanet',
            '28' => 'Gamesload',
            '29' => '2Game',
            '30' => 'IndieGala',
            '31' => 'Blizzard Shop',
            '32' => 'AllYouPlay',
            '33' => 'DLGamer',
            '34' => 'Noctre',
            '35' => 'DreamGame',
        ];
    }

    /**
     * @return list<string>
     */
    public static function unknownAliases(): array
    {
        return [
            'Desconhecida',
            'Loja Desconhecida',
            'Loja desconhecida',
            'Unknown',
            'unknown',
            'N/A',
            'NA',
            '',
        ];
    }

    /**
     * Aliases legados → nome canônico.
     *
     * @return array<string, string>
     */
    public static function nameAliases(): array
    {
        return [
            'Epic Games Store' => 'Epic Games',
            'GreenManGaming' => 'Green Man Gaming',
            'Uplay' => 'Ubisoft Connect',
            'Origin' => 'EA App',
            'GamesPlanet' => 'Gamesplanet',
            'GamesPlanet UK' => 'Gamesplanet',
            'ShinyLoot' => 'Shiny Loot',
            'NOCTRE' => 'Noctre',
            'FunStockDigital' => 'FunStock Digital',
            'Loja Digital' => self::FALLBACK_LABEL,
            'Desconhecida' => self::FALLBACK_LABEL,
            'Loja Desconhecida' => self::FALLBACK_LABEL,
            'Loja desconhecida' => self::FALLBACK_LABEL,
        ];
    }

    public static function resolve(?string $storeId, ?string $existingName = null): string
    {
        $id = $storeId !== null ? trim((string) $storeId) : '';
        $map = self::idMap();

        if ($id !== '' && isset($map[$id])) {
            return $map[$id];
        }

        $name = trim((string) $existingName);
        if ($name !== '' && ! in_array($name, self::unknownAliases(), true)) {
            return self::nameAliases()[$name] ?? $name;
        }

        // Último recurso: tentar mapa ao vivo da CheapShark (cache 24h)
        if ($id !== '') {
            $live = self::liveIdMap();
            if (isset($live[$id]) && $live[$id] !== '') {
                return self::displayName($live[$id]);
            }
        }

        return self::FALLBACK_LABEL;
    }

    public static function displayName(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '' || in_array($raw, self::unknownAliases(), true)) {
            return self::FALLBACK_LABEL;
        }

        return self::nameAliases()[$raw] ?? $raw;
    }

    public static function isUnknown(?string $name): bool
    {
        $name = trim((string) $name);

        return $name === ''
            || in_array($name, self::unknownAliases(), true)
            || $name === self::FALLBACK_LABEL
            || $name === 'Loja Digital';
    }

    /**
     * @return array<string, string>
     */
    public static function liveIdMap(): array
    {
        return Cache::remember('dealhunt:cheapshark_stores', now()->addDay(), function () {
            try {
                $response = CheapShark::http(20)->get('https://www.cheapshark.com/api/1.0/stores');
                if (! $response->successful()) {
                    return [];
                }
                $map = [];
                foreach ($response->json() as $store) {
                    $id = (string) ($store['storeID'] ?? '');
                    $name = trim((string) ($store['storeName'] ?? ''));
                    if ($id !== '' && $name !== '') {
                        $map[$id] = $name;
                    }
                }

                return $map;
            } catch (\Throwable) {
                return [];
            }
        });
    }

    /**
     * IDs ativos preferidos para fetch diário.
     */
    public static function preferredStoreIdsCsv(): string
    {
        return '1,2,3,7,11,13,15,21,23,24,25,27,28,29,30,31,33,34,35';
    }

    public static function colorClass(string $storeName): string
    {
        return match ($storeName) {
            'Steam' => 'bg-blue-600',
            'Epic Games' => 'bg-zinc-800',
            'GOG' => 'bg-purple-600',
            'Ubisoft Connect' => 'bg-blue-500',
            'Green Man Gaming' => 'bg-green-600',
            'Humble Store' => 'bg-red-600',
            'Fanatical' => 'bg-orange-500',
            'GamersGate' => 'bg-indigo-600',
            'EA App' => 'bg-sky-700',
            'IndieGala' => 'bg-fuchsia-700',
            'Gamesplanet' => 'bg-amber-700',
            'Blizzard Shop' => 'bg-blue-800',
            default => 'bg-stone-700',
        };
    }
}
