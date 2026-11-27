# Casa Brava — custom WordPress theme

**Live demo:** [casa-brava-wp-demo.vercel.app](https://casa-brava-wp-demo.vercel.app) — a static render of the theme's templates with sample content.

A classic (PHP template) theme written from scratch for a fictional wood-fired bistro and natural wine bar. Warm, tactile, printed-menu look: cream paper grain, double-rule borders, rubber stamps, a high-contrast display serif. No parent theme, no starter theme, no page builder, no ACF, no jQuery.

## Architecture

```
casa-brava/
├── style.css                 Theme header only (Text Domain: casa-brava, Requires PHP: 8.1)
├── theme.json                v3: cream/ember/red/olive palette, self-hosted Gloock + Figtree, fluid type
├── functions.php             Thin loader, requires each inc/ module
├── inc/
│   ├── setup.php             Theme supports, custom logo, menus, image size, meta description, SVG favicon
│   ├── assets.php            filemtime() cache busting, defer strategy, font preloads
│   ├── cpt-dishes.php        cb_dish CPT, cb_course + cb_dietary taxonomies, meta box, server-side menu filter
│   ├── customizer.php        Nightly hours (7 days + note) and private-dining banner
│   ├── hardening.php         Emoji/RSD/wlwmanifest/generator removal, XML-RPC off, user REST hidden, headers
│   └── template-tags.php     Price, dietary badges, generated SVG emblem and stamps, fallback menu
├── template-parts/           site-header, site-footer, menu-board, dish-row
├── front-page.php  archive-cb_dish.php  single-cb_dish.php  page.php  index.php  404.php
└── assets/
    ├── css/                  base.css (tokens, fonts, grain) · layout.css · components.css
    ├── js/                   main.js (drawer, reveal) · menu-filter.js (live filter, only on menu pages)
    └── fonts/                woff2, self-hosted
```

## Custom content model

- **`cb_dish`** post type. Archive at `/menu/`, REST-enabled; menu order is the kitchen's order.
- **`cb_course`** (hierarchical: Small plates, From the fire, Pasta…) and **`cb_dietary`** (Vegetarian, Vegan, Gluten-free, Wood-fired).
- **Menu details meta box** (native, no ACF): price, wine pairing, allergens (normalised comma list) and a "house signature" checkbox that puts a stamp on the dish. One schema function (`casabrava_dish_fields()`) drives `register_post_meta`, the meta box and saving. Saving checks the nonce, skips autosaves and revisions, checks `edit_post`, and sanitizes each field.

## Notable features

- **Live course + dietary filter that degrades gracefully.** The filter is a real GET form of radio chips. Without JavaScript it submits to `/menu/?diet=vegetarian&cb_course=pasta`, and `pre_get_posts` filters on the server (the `diet` query var is whitelisted against real terms). With JavaScript it filters in place, hides empty courses, keeps the URL shareable, and announces "Showing 9 of 16 dishes" in a polite live region.
- **Customizer → Casa Brava:** hours for each night plus a note, and the private-dining banner (show/hide, title, text, seats, enquiry email), each with its own sanitize callback. The header's "Tonight, Thursday · 5 – 11 pm" bar and the highlighted row in the hours table work out the day in the site timezone, and switch to a "closed tonight" message on nights marked Closed.
- **Generated artwork:** circular emblem (flame, olive wreath, ring text on a `textPath`) and rubber stamps, all inline SVG with no image requests.
- Menu-board typography: dotted leaders to the price, letter badges (V / VG / GF / flame), pairing and allergen line on every dish.

## Install

1. Download this repository as a ZIP (**Code → Download ZIP**), or clone it into `wp-content/themes/`.
2. In WordPress, go to **Appearance → Themes → Add New → Upload**, choose the ZIP and activate the theme.
3. Add some **Dishes** with courses and tags, then set hours under **Appearance → Customize → Casa Brava**.

## Demo content

Casa Brava is a fictional business created to demonstrate the theme. Names, addresses, phone numbers (555), email addresses (`.example`), dishes, wines and prices are sample content only.
