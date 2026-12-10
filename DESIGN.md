# DealHunt Design System

## World
Dark charcoal storefront tinted with DealHunt crimson. Red accent is brand, not neon. Game covers carry the spectacle; chrome stays quiet.

## Palette
- Background: `#0c0a0a` with soft rose radial washes
- Elevated panel: `#1c1414` / stone-950
- Accent: `#e11d48` → `#be123c`
- Success / free: emerald `#34d399`
- Temporary free: sky `#38bdf8`
- Muted text: stone-400

## Typography
Montserrat 500–800. Titles extrabold, tight tracking. Prices tabular / bold emerald.

## Components
- `x-game-card` — cover, badges, price, CTA, wishlist
- `x-deal-badge` / `x-store-chip` / `x-price-block` / `x-section-header`
- Utilities: `.dh-shell`, `.dh-panel`, `.dh-btn-primary`, `.dh-input`, `.dh-stagger`

## Motion
- Focal: featured Swiper scale + free strip pulse
- Continuity: card hover lift + cover zoom
- Feedback: button lift, wishlist state color
- List: capped stagger (`dh-rise`)
- Always honor `prefers-reduced-motion`

## Layout
Home: free strip → featured carousel → filters → staggered grid.  
Show: media + dh-panel price CTA + sticky buy bar on mobile.  
Nav: refined crimson gradient, brand always visible.  
Account: wishlist / notifications / profile use `dh-panel` + `x-game-card`.  
Admin: Operate charcoal shell (`admin-card`, dark sidebar), crimson accent only on active/ops.
