<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\GameTranslation;

class Game extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'image',
        'store',
        'store_name',
        'normal_price',
        'sale_price',
        'discount_percent',
        'deal_ends_at',
        'description',
        'external_id',
        'steam_app_id',
        'release_date',
        'developer',
        'metacritic',
        'deal_url',
        'resolved_url',
        'is_active',
        'is_free_permanently',
        'is_free_temporarily',
        'free_since',
        'free_temporary_until',
        'steam_price_checked_at',
        'free_description',
    ];

    protected $casts = [
        'deal_ends_at' => 'datetime',
        'release_date' => 'date',
        'normal_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'discount_percent' => 'integer',
        'metacritic' => 'integer',
        'steam_app_id' => 'integer',
        'is_active' => 'boolean',
        'is_free_permanently' => 'boolean',
        'is_free_temporarily' => 'boolean',
        'free_since' => 'datetime',
        'free_temporary_until' => 'datetime',
        'steam_price_checked_at' => 'datetime',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'game_category');
    }

    public function wishlistedBy()
    {
        return $this->belongsToMany(User::class, 'wishlist');
    }

    public function translations()
    {
        return $this->hasMany(\App\Models\GameTranslation::class);
    }

    // Método helper para obter tradução de um campo específico
    public function getTranslation($fieldName)
    {
        if ($this->relationLoaded('translations')) {
            return $this->translations->firstWhere('field_name', $fieldName);
        }

        return $this->translations()->where('field_name', $fieldName)->first();
    }

    // Método helper para obter descrição traduzida (considera RAWG se tradução existir)
    public function getTranslatedDescription()
    {
        $translation = $this->getTranslation('description');
        return $translation ? $translation->translated_text : null;
    }

    // Método para obter a melhor descrição disponível (traduzida > original > RAWG)
    public function getBestDescription($rawgData = null)
    {
        // 1. Prioridade: descrição traduzida
        $translatedDescription = $this->getTranslatedDescription();
        if ($translatedDescription) {
            return $translatedDescription;
        }

        // 2. Se há dados do RAWG, usar description_raw
        if ($rawgData && isset($rawgData['description_raw']) && !empty($rawgData['description_raw'])) {
            return strip_tags($rawgData['description_raw']);
        }

        // 3. Fallback: descrição do banco (se não for texto de oferta)
        if ($this->description && !str_contains($this->description, 'Oferta encontrada')) {
            return $this->description;
        }

        return null;
    }

    /**
     * Scope para deals ativos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope para deals que ainda não expiraram
     */
    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->where('deal_ends_at', '>', now())
              ->orWhereNull('deal_ends_at');
        });
    }

    /**
     * Scope para deals válidos (ativos e não expirados)
     */
    public function scopeValid($query)
    {
        return $query->active()->notExpired();
    }

    /**
     * Scope para jogos gratuitos permanentes
     */
    public function scopeFree($query)
    {
        return $query->where('is_free_permanently', true);
    }

    /**
     * Scope para free temporário ainda vigente (Steam promo / weekend).
     */
    public function scopeTemporarilyFree($query)
    {
        return $query->where('is_free_temporarily', true)
            ->where(function ($q) {
                $q->whereNull('free_temporary_until')
                    ->orWhere('free_temporary_until', '>', now());
            });
    }

    /**
     * Scope para jogos gratuitos ativos (permanente ou temporário)
     */
    public function scopeActiveFree($query)
    {
        return $query->active()->where(function ($q) {
            $q->where('is_free_permanently', true)
                ->orWhere(function ($temp) {
                    $temp->where('is_free_temporarily', true)
                        ->where(function ($until) {
                            $until->whereNull('free_temporary_until')
                                ->orWhere('free_temporary_until', '>', now());
                        });
                });
        });
    }

    public function isTemporarilyFreeActive(): bool
    {
        if (! $this->is_free_temporarily) {
            return false;
        }

        if ($this->free_temporary_until && $this->free_temporary_until->isPast()) {
            return false;
        }

        return true;
    }

    public function isCurrentlyFree(): bool
    {
        return (bool) $this->is_free_permanently || $this->isTemporarilyFreeActive();
    }

    /**
     * Mapeia IDs numéricos das lojas para nomes legíveis
     */
    public static function getStoreMapping()
    {
        return \App\Support\StoreCatalog::idMap();
    }

    /**
     * Retorna o nome normalizado da loja (nunca "Loja desconhecida" bruto).
     */
    public function getStoreNameAttribute()
    {
        $raw = trim((string) ($this->attributes['store_name'] ?? ''));
        $storeId = (string) ($this->attributes['store'] ?? '');

        if (\App\Support\StoreCatalog::isUnknown($raw)) {
            return \App\Support\StoreCatalog::resolve($storeId !== '' ? $storeId : null, $raw);
        }

        return \App\Support\StoreCatalog::displayName($raw);
    }

    /**
     * Retorna a cor do badge da loja
     */
    public function getStoreColorAttribute()
    {
        return \App\Support\StoreCatalog::colorClass((string) $this->store_name);
    }

    /**
     * Key art vertical (Epic SPT etc.): object-contain em vez de cover cropado.
     */
    public function prefersContainFit(): bool
    {
        $url = strtolower(trim((string) ($this->attributes['image'] ?? '')));
        if ($url === '') {
            return false;
        }

        $isEpic = str_contains($url, 'epicgames.com')
            || str_contains($url, 'spt-assets')
            || str_contains($url, 'cdn2.unrealengine.com');

        if (! $isEpic) {
            return false;
        }

        foreach (['wide', 'landscape', 'horizontal', 'offerimagewide', 'product_landscape', 'dieselstorefrontwide'] as $needle) {
            if (str_contains($url, $needle)) {
                return false;
            }
        }

        return true;
    }

    public function coverObjectFitClass(): string
    {
        return $this->prefersContainFit()
            ? 'object-contain object-center'
            : 'object-cover object-center';
    }

    public function heroObjectFitClass(): string
    {
        return $this->prefersContainFit()
            ? 'object-contain object-center'
            : 'object-cover object-[center_20%]';
    }

    /**
     * Capa otimizada no formato Steam header (460×215).
     * Promove capsules ruins e alinha crops RAWG ao card.
     */
    public function getOptimizedImageAttribute(): string
    {
        if (empty($this->image)) {
            return $this->placeholderCoverUrl();
        }

        $imageUrl = trim((string) $this->image);

        // CheapShark / Steam CDN: capsule minúscula → header oficial 460×215
        if ($steamHeader = $this->promoteSteamCoverUrl($imageUrl)) {
            return $steamHeader;
        }

        // RAWG: crop no mesmo aspect do card
        if (str_contains($imageUrl, 'media.rawg.io')) {
            $imageUrl = preg_replace('#/crop/\d+/\d+/#', '/crop/460/215/', $imageUrl) ?? $imageUrl;
            $imageUrl = str_replace('/scale-to-fit-down/', '/scale-to-fit/', $imageUrl);
            $imageUrl = str_replace('/thumb/', '/', $imageUrl);
        }

        return $imageUrl;
    }

    /**
     * Arte larga para hero/banner (~1920×620). Evita pixelar o header 460×215.
     */
    public function getHeroImageAttribute(): string
    {
        $appId = $this->resolveSteamAppId();
        if ($appId) {
            $cached = \Illuminate\Support\Facades\Cache::get("steam:library_hero:v1:{$appId}");
            if (is_string($cached) && $cached !== '') {
                return $cached;
            }

            return self::steamLibraryHeroUrl($appId);
        }

        $imageUrl = trim((string) ($this->image ?? ''));
        if ($imageUrl === '') {
            return $this->placeholderHeroUrl();
        }

        if (str_contains($imageUrl, 'media.rawg.io')) {
            $imageUrl = preg_replace('#/crop/\d+/\d+/#', '/crop/1280/720/', $imageUrl) ?? $imageUrl;
            $imageUrl = str_replace('/scale-to-fit-down/', '/scale-to-fit/', $imageUrl);
            $imageUrl = str_replace('/thumb/', '/', $imageUrl);

            return $imageUrl;
        }

        return $this->optimized_image;
    }

    /**
     * srcset do hero (1x library_hero + 2x quando Steam).
     */
    public function getHeroImageSrcsetAttribute(): ?string
    {
        $appId = $this->resolveSteamAppId();
        if (! $appId) {
            return null;
        }

        $cached = \Illuminate\Support\Facades\Cache::get("steam:library_hero:v1:{$appId}");
        if (is_string($cached) && $cached !== '' && ! str_contains($cached, 'library_hero')) {
            // Sem library_hero real — não inventar srcset 2x do path clássico quebrado
            return null;
        }

        return self::steamLibraryHeroUrl($appId).' 1x, '.self::steamLibraryHeroUrl($appId, true).' 2x';
    }

    public function placeholderCoverUrl(): string
    {
        return 'https://placehold.co/460x215/1a1a1a/ffffff?text='.urlencode((string) $this->title);
    }

    public function placeholderHeroUrl(): string
    {
        return 'https://placehold.co/1280x600/1a1a1a/ffffff?text='.urlencode((string) $this->title);
    }

    /**
     * Converte URLs Steam (capsule/tiny) no header da loja.
     * Mantém assets modernos (CDN com hash); usa cache de resolução quando o clássico 404.
     */
    protected function promoteSteamCoverUrl(string $url): ?string
    {
        $appId = $this->extractSteamAppIdFromUrl($url);
        if (! $appId) {
            return null;
        }

        // Asset moderno (path com hash) — não reescrever para o CDN clássico (404 em apps novos)
        if (preg_match('#/store_item_assets/steam/apps/'.$appId.'/([a-f0-9]{16,})/#i', $url, $matches)) {
            $hash = $matches[1];
            if (preg_match('#/(capsule[^/]*|maincapsule|library_600x900|logo)\.(jpg|png|webp)(\?.*)?$#i', $url)) {
                return 'https://shared.akamai.steamstatic.com/store_item_assets/steam/apps/'
                    .$appId.'/'.$hash.'/header.jpg';
            }

            return $url;
        }

        $cached = \Illuminate\Support\Facades\Cache::get("steam:header_image:v2:{$appId}");
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        return self::steamHeaderUrl($appId);
    }

    public function resolveSteamAppId(): ?int
    {
        if (! empty($this->attributes['steam_app_id'])) {
            return (int) $this->attributes['steam_app_id'];
        }

        $imageUrl = trim((string) ($this->attributes['image'] ?? ''));
        if ($imageUrl !== '') {
            return $this->extractSteamAppIdFromUrl($imageUrl);
        }

        return null;
    }

    protected function extractSteamAppIdFromUrl(string $url): ?int
    {
        $hosts = [
            'steamcdn-a.akamaihd.net',
            'steamstatic.com',
            'shared.akamai.steamstatic.com',
            'cdn.cloudflare.steamstatic.com',
            'cdn.akamai.steamstatic.com',
            'cheapshark.com',
        ];

        $isSteamish = false;
        foreach ($hosts as $host) {
            if (str_contains($url, $host)) {
                $isSteamish = true;
                break;
            }
        }

        if (! $isSteamish && ! str_contains($url, '/steam/apps/')) {
            return null;
        }

        if (preg_match('#/(?:steam/)?apps/(\d+)/#i', $url, $matches)
            || preg_match('#apps/(\d+)#i', $url, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    public static function steamHeaderUrl(int $appId): string
    {
        return 'https://cdn.cloudflare.steamstatic.com/steam/apps/'.$appId.'/header.jpg';
    }

    public static function steamLibraryHeroUrl(int $appId, bool $retina = false): string
    {
        $file = $retina ? 'library_hero_2x.jpg' : 'library_hero.jpg';

        return 'https://cdn.cloudflare.steamstatic.com/steam/apps/'.$appId.'/'.$file;
    }

    /**
     * Gera um link direto para a loja baseado no título e loja
     */
    public function getDirectStoreUrlAttribute()
    {
        $storeName = $this->store_name;
        $gameTitle = urlencode($this->title);
        
        // URLs diretas para pesquisa em cada loja
        $storeUrls = [
            'Steam' => "https://store.steampowered.com/search/?term={$gameTitle}",
            'Epic Games' => "https://store.epicgames.com/pt-BR/browse?q={$gameTitle}",
            'GOG' => "https://www.gog.com/games?search={$gameTitle}",
            'Ubisoft Connect' => "https://store.ubisoft.com/br/search/?q={$gameTitle}",
            'Green Man Gaming' => "https://www.greenmangaming.com/search/{$gameTitle}/",
            'Humble Store' => "https://www.humblebundle.com/store/search?search={$gameTitle}",
            'Fanatical' => "https://www.fanatical.com/en/search?search={$gameTitle}",
            'GamersGate' => "https://www.gamersgate.com/games?q={$gameTitle}",
            'Loja Digital' => "https://www.google.com/search?q=comprar+jogo+{$gameTitle}",
            'Chrono.gg' => "https://chrono.gg/search?query={$gameTitle}",
            'GameBillet' => "https://www.gamebillet.com/search?q={$gameTitle}",
            'GamesPlanet' => "https://gamesplanet.com/search?q={$gameTitle}",
            'GamesPlanet UK' => "https://uk.gamesplanet.com/search?q={$gameTitle}",
            'Gamesload' => "https://gamesload.com/search?q={$gameTitle}",
            'WinGameStore' => "https://www.wingamestore.com/search/?search={$gameTitle}",
        ];
        
        // Para "Loja Digital" (genérica), só usa busca no Google se não tiver deal_url
        if ($storeName === 'Loja Digital' && !$this->deal_url) {
            return "https://www.google.com/search?q=comprar+jogo+{$gameTitle}";
        }
        
        // Se a loja tem mapeamento direto, usa ele
        if (isset($storeUrls[$storeName])) {
            return $storeUrls[$storeName];
        }
        
        // Se tem deal_url, usa ele
        if ($this->deal_url) {
            return $this->deal_url;
        }
        
        // Como último recurso, usa busca no Google
        return "https://www.google.com/search?q=comprar+jogo+{$gameTitle}+{$storeName}";
    }

    /**
     * Tenta resolver o link do CheapShark para o link direto
     */
    public function getResolvedUrlAttribute()
    {
        // Se já temos uma URL resolvida salva, usa ela
        if ($this->attributes['resolved_url']) {
            return $this->attributes['resolved_url'];
        }
        
        // Se não temos deal_url, usa a URL direta da loja
        if (!$this->deal_url) {
            return $this->direct_store_url;
        }
        
        // Se não é um link do CheapShark, retorna o original
        if (!str_contains($this->deal_url, 'cheapshark.com/redirect')) {
            return $this->deal_url;
        }
        
        // Para Loja Digital com deal_url do CheapShark, usa o deal_url original
        // porque pode levar à loja real da oferta
        if ($this->store_name === 'Loja Digital') {
            return $this->deal_url;
        }
        
        // Para outras lojas com mapeamento direto, usa a URL direta
        return $this->direct_store_url;
    }

    /**
     * Retorna a melhor URL disponível para o usuário
     */
    public function getBestUrlAttribute()
    {
        // Para ofertas válidas do CheapShark, sempre priorizar o deal_url
        if ($this->deal_url && str_contains($this->deal_url, 'cheapshark.com/redirect')) {
            return $this->deal_url;
        }
        
        // Se tem uma URL resolvida específica, usa ela
        if ($this->resolved_url && !str_contains($this->resolved_url, 'search') && !str_contains($this->resolved_url, 'browse?q=')) {
            return $this->resolved_url;
        }
        
        // Se tem deal_url direto (não do CheapShark), usa ele
        if ($this->deal_url) {
            return $this->deal_url;
        }
        
        // Como último recurso, usa a URL de busca da loja
        return $this->direct_store_url;
    }
}
