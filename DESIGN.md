# DealHunt Design System

## World
Dark charcoal storefront tinted with DealHunt crimson (brand default). Light mode is a warm paper storefront with the same crimson accent — not a gray bootstrap clone. Game covers carry the spectacle; chrome stays quiet.

## Modes
- Dark (default): `#0c0a0a` shell, rose washes, elevated `#1c1414`
- Light: `#f5f2f1` shell, white panels, crimson borders
- Toggle persists in `localStorage.darkMode`; boot script in `<head>` prevents FOUC

## Palette
CSS variables on `:root` / `.dark`:
- `--dh-bg`, `--dh-bg-panel`, `--dh-card`, `--dh-text`, `--dh-text-muted`
- Accent: `#e11d48` → `#be123c`
- Success / free: emerald · Temporary free: sky

## Typography
Montserrat 500–800. Titles extrabold, tight tracking. Prices tabular / bold emerald.

## Components
- `x-game-card` (`.dh-game-card`) — cover, badges, compact price + CTA
- `x-deal-badge` / `x-store-chip` / `x-price-block` / `x-section-header`
- Utilities: `.dh-shell`, `.dh-panel`, `.dh-btn-primary`, `.dh-input`, `.dh-nav`, `.dh-drawer`, `.dh-page-btn*`

## Navigation
Single Alpine scope: desktop links + theme + notifications + user menu; mobile = off-canvas drawer (no nested menus, `x-cloak`, body scroll lock). No left auth sidebar.

## Motion
Featured Swiper, card lift/zoom, free pulse, capped stagger. Honor `prefers-reduced-motion`.

## Surfaces
- Home: free strip → featured → filters → grid
- Show: price panel + sticky buy (mobile)
- Account hub (`/dashboard`): wishlist/unread shortcuts + recent wishlist
- Admin: Operate charcoal shell
