# Stiband Flow — WordPress Theme

## Original problem statement
"can you create a wordpress theme" → "i want to create this exact theme https://packs.siteorigin.com/bandit/ as stiband_flow theme in my wordpress" → "all pages should be build with siteoriginpagebuilder" → "make sure the design and colors are the same as Bandit (pure black/white minimal)"

## Solution delivered
Full WordPress theme `stiband_flow` mirroring Bandit's pure-black/white minimalist aesthetic. Six pre-built pages (Home, Tour Guide, New Release, The Band, The Music, The Gallery) created via SiteOrigin Page Builder `panels_data` so every page is drag-and-drop editable.

## Key files (35 total, 82 KB)
- `style.css`, `functions.php`, `header.php`, `footer.php`, `front-page.php`, `index.php`, `page.php`, `single.php`, `single-album.php`, `archive.php`, `archive-album.php`, `archive-tour.php`, `404.php`, `comments.php`, `searchform.php`
- `inc/cpt.php` (Tour & Album CPTs + meta boxes)
- `inc/customizer.php` (hero, accent, social, footer)
- `inc/template-tags.php`
- `inc/siteorigin-panels.php` (Page Builder support, custom row styles, prebuilt layout, 5 shortcodes)
- `inc/demo-importer.php` (one-click 6-page importer w/ panels_data, builds menu, sets static front)
- `page-templates/home-panels.php`, `page-templates/full-width.php`
- `assets/css/theme.css` (B&W Lato Bandit-style)
- `assets/js/theme.js`
- `screenshot.png`, `readme.txt`

## SiteOrigin Page Builder integration
- Theme support flag for SO Panels home page
- 3 custom row styles registered (stiband_flow_hero, stiband_flow_dark, stiband_flow_alt)
- Prebuilt theme layout in Page Builder library
- 5 shortcodes for use inside Custom HTML widgets:
  - `[stiband_flow_tours]`, `[stiband_flow_new_album]`, `[stiband_flow_albums]`, `[stiband_flow_band]`, `[stiband_flow_news]`
- Admin notice prompts SO Page Builder install if missing

## Demo importer (Appearance → Stiband Demo)
On click creates 6 pages with full `panels_data`:
1. **Home** — Hero · Upcoming Shows · New Release · The Music · The Band · Latest News
2. **Tour Guide** — Hero · Full tour-dates list
3. **New Release** — Hero · Latest album spotlight · Other releases
4. **The Band** — Hero · Bio + image · Next shows
5. **The Music** — Hero · Full discography grid
6. **The Gallery** — Hero · 3-col photo grid placeholder

Then builds the primary menu (Home, Tour Guide, New Release, The Band, The Music, The Gallery) and sets Home as static front page. Idempotent (slugs prevent duplication).

## Design decisions
- Pure `#000` ↔ `#fff` only, no accent colour
- Lato 100/300/400/700 from Google Fonts
- Outlined transparent buttons, 1px border, no fill until hover
- Section title pattern: bold first word + light second word + 60×2px underline
- Alternating dark/light section flow

## Download URL
`/downloads/stiband_flow.zip` (82 KB, application/zip, HTTP 200 verified)

## Backlog
- TGM Plugin Activation for one-click install of SO Page Builder + Widgets Bundle
- WXR demo content (sample tours, albums, posts) instead of empty CPTs
- WooCommerce templates for merch
- Audio player shortcode for embedded tracks
