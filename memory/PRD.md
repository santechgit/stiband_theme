# Stiband Flow — WordPress Theme

## Original problem statement
"can you create a wordpress theme" — user followed up: "i want to create this exact theme https://packs.siteorigin.com/bandit/ as stiband_flow theme in my wordpress"

## Solution delivered
A custom, original WordPress theme (folder name `stiband_flow`, theme name "Stiband Flow") inspired by the *structure* of the SiteOrigin Bandit site pack: hero → tour dates → new album → discography → band → news. Built from scratch (does not include any copyrighted Bandit/SiteOrigin assets), GPL v2.

## What's been implemented (2026-02-07)
- 17 PHP template files (style.css, functions.php, header, footer, front-page, page, single, single-album, archive, archive-album, archive-tour, 404, searchform, comments, index, plus inc/cpt.php, inc/customizer.php, inc/template-tags.php)
- Two custom post types: **Tour** (date, venue, city, ticket URL) and **Album** (year, streaming URL, tracklist) with `album_genre` taxonomy
- Customizer: Hero (eyebrow, title, subtitle, CTA, image), accent color, social/streaming links (Spotify, Apple, YouTube, Instagram, TikTok, Bandcamp), footer copy
- Responsive dark editorial CSS (Bebas Neue display, Space Grotesk body, JetBrains Mono accents, accent #ff3b3b)
- 4 footer widget areas, primary/social/footer menus, custom logo support, post formats, translation-ready
- screenshot.png (1200×900), readme.txt, packaged ZIP (~92 KB)
- React landing page at `/` previews the theme and serves the ZIP download via `/downloads/stiband_flow.zip`

## How user installs
1. Download `stiband_flow.zip` from the preview URL
2. WP Admin → Appearance → Themes → Add New → Upload Theme → Activate
3. Add Tours & Albums, create page slug `the-band`, customize via Appearance → Customize

## Backlog (P1)
- Optional Page Builder/Gutenberg block patterns for Bandit-like rows
- Demo content XML import (sample tours, albums, blog posts)
- WooCommerce templates for merch store
- Audio player shortcode for embedded tracks
- Theme child-theme starter

## Backlog (P2)
- Dark/light mode toggle in Customizer
- Spotify/Apple Music oEmbed handlers
- Newsletter signup widget
