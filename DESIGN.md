# DealHunt Design System

## World
Dark charcoal storefront tinted with DealHunt crimson (brand default). Light mode is a soft dusk paper — warm stone, muted wine nav — never pure white or neon red. Covers carry title + price; chrome stays quiet.

## Modes
- Dark (default): `#0c0a0a` shell, rose washes, elevated `#1c1414`
- Light: `#e4dbd7` shell, `#f0e9e5` panels, stone borders, wine nav `#3a171c→#7a2f3d`
- Toggle persists in `localStorage.darkMode`; boot script in `<head>` prevents FOUC

## Palette
CSS variables on `:root` / `.dark`:
- `--dh-bg`, `--dh-bg-panel`, `--dh-card`, `--dh-text`, `--dh-text-muted`
- Accent light `#c91845` / dark `#e11d48` → deep `#9f1239`
- Success / free: emerald · Temporary free: sky

## Typography
Montserrat 500–800. Titles extrabold, tight tracking. Prices tabular / bold emerald on cover.

## Components
- `x-game-card` — cover-first (title/price overlay, wishlist float)
- `x-deal-badge` / `x-store-chip` / `x-price-block` / `x-section-header`
- `.dh-hero` spotlight · `.dh-free-rail` snap scroll · `.dh-card-scrim`
- Utilities: `.dh-shell`, `.dh-panel`, `.dh-btn-primary`, `.dh-input`, `.dh-nav`, `.dh-drawer`, `.dh-page-btn*`

## Navigation
Single Alpine scope: desktop links + theme + notifications + user menu; mobile = off-canvas drawer (no nested menus, `x-cloak`, body scroll lock). No left auth sidebar.

## Motion
Hero hover scale, featured Swiper, card lift/zoom, free pulse, capped stagger. Honor `prefers-reduced-motion`.

## Surfaces
- Home: hero spotlight → free rail → featured → filters → grid
- Show: price panel + sticky buy (mobile)
- Account hub (`/dashboard`): wishlist/unread shortcuts + recent wishlist
- Admin: Operate charcoal shell
