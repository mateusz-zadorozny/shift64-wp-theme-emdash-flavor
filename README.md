# emdash-flavor — WordPress theme (benchmark control)

Hand-coded WordPress theme used as the **control site** in the *EmDash vs WordPress* benchmark published on SHIFT64.

- **Article:** [I Bought the Domain Before I Ran the Test. EmDash Still Lost to WordPress.](https://shift64.com/blog/emdash-cms-vs-wordpress-honest-benchmark)
- **Live site:** [emdash.pl](https://emdash.pl)
- **Companion repo (EmDash subject-site):** [shift64-emdash-cms-benchmark](https://github.com/mateusz-zadorozny/shift64-emdash-cms-benchmark) — contains the EmDash side of the comparison, the `perf/server-defer-widgets` optimization branch, and the full `/benchmark/` folder with the raw data, analysis scripts, and the 4,732-measurement report.

---

## What this theme is (and is not)

This is **not a production-grade multipurpose theme**. It is the answer to a single question — *"what does a hand-coded WordPress site actually look like in 2026?"* — built specifically so the EmDash benchmark had a fair control.

Design choices, on purpose:

- **No page builder.** No Elementor, no Divi, no Bricks, no Gutenberg block library gymnastics. `front-page.php`, `single.php`, `archive.php`, `page.php`, `search.php`, `404.php` are plain PHP templates. You edit PHP to change layout.
- **No plugin soup.** The only active plugins on the production site are Object Cache (Redis) and WordPress Importer during seeding. No SEO plugin, no contact form plugin, no analytics plugin, no caching plugin. The theme is the site.
- **`emdash-import.xml`** ships with the theme — 12 seed posts covering the same content set as the EmDash comparison site, so both sides render identical content. Imported automatically by `setup-seed.sh`.
- **PHP 8.4 + MySQL + Zend OPcache + Redis Object Cache** on Hetzner. Nothing fancy. Nothing proprietary.

## What it measures

Live Query Monitor numbers on production (`emdash.pl`):

| Metric | Homepage | Post page |
|---|---|---|
| **Page Generation Time** | **15.4 ms** | **37.9 ms** |
| Database Queries | 2 | 3 |
| Total query time | 0.3 ms | 0.5 ms |
| Peak Memory | 4.3 MB (1.7% of 256 MB limit) | 4.3 MB (1.7% of 256 MB limit) |
| HTTP API Calls | None | None |
| Object Cache hit rate | 93.3% | 95.1% |
| Opcode Cache | Zend OPcache | Zend OPcache |

In the full benchmark (curl-measured TTFB, server processing only), this theme averages **84 ms mean / 69 ms median** over 2,366 measurements — vs EmDash's 543 ms / 543 ms baseline on identical content. See the [benchmark report](https://github.com/mateusz-zadorozny/shift64-emdash-cms-benchmark/blob/main/benchmark/report-v2.md) for the full breakdown and the [article](https://shift64.com/blog/emdash-cms-vs-wordpress-honest-benchmark) for the interpretation.

## Files

| File | What it does |
|---|---|
| `front-page.php` | Homepage — featured post hero + recent posts grid |
| `single.php` | Single post — content + sidebar widget area + comments |
| `archive.php` | Category / tag / date archives |
| `page.php` | Static page (About, Contact, etc.) |
| `search.php` | Search results |
| `404.php` | Not found |
| `header.php`, `footer.php`, `sidebar.php` | Shared parts |
| `template-parts/` | Reusable chunks (post card, byline, etc.) |
| `functions.php` | Theme setup — menus, widget areas, excerpt length, theme supports |
| `style.css` | Compiled theme styles (no build step — served as-is) |
| `comments.php` | Native WP comments |
| `assets/` | Static images, fonts |
| `emdash-import.xml` | WXR dump of seed content (12 posts + taxonomy) |

## Reproduce the comparison site

From a fresh WordPress install with PHP 8.4 + Redis + `wp-cli`:

```bash
# 1. copy the theme into your WP themes folder
cp -R emdash-flavor /path/to/wp-content/themes/

# 2. from your WP document root, run the seed script
cd /path/to/wordpress
bash wp-content/themes/emdash-flavor/setup-seed.sh
```

`setup-seed.sh` is end-to-end idempotent — it configures site options (blog name, timezone, permalinks), activates this theme, creates the author profile, cleans default content, creates the front page + blog page, sets up the main nav menu, populates sidebar + footer widgets, and imports `emdash-import.xml`.

Then add featured images to every post:

```bash
bash wp-content/themes/emdash-flavor/import-images.sh
```

`import-images.sh` downloads one Unsplash photo per seed post (matched by slug) and assigns it as the post's featured image via `wp media import --featured_image`. If any slug doesn't match, it skips gracefully.

`fix-quick.sh` is a small touch-up — fixes a featured image for post `1016` and normalizes the author field across all posts. Only needed if you've already run the seed but hit an edge case.

## Stack summary

| Layer | Choice |
|---|---|
| Runtime | PHP 8.4 |
| Database | MySQL (whatever your host ships) |
| Object cache | Redis with a persistent object cache plugin |
| Opcode cache | Zend OPcache |
| Hosting (production) | Hetzner dedicated (Frankfurt) |
| CDN | Cloudflare (proxy mode — **not** APO, **not** Cloudflare Pages) |
| Full-page cache | None, on purpose |
| Page builder | None, on purpose |
| Theme dependencies | None |

## License

MIT for the theme code. Seed content in `emdash-import.xml` is original material by [Mateusz Zadorożny](https://shift64.com) and reusable under the same terms.

---

*Published alongside [shift64.com/blog/emdash-cms-vs-wordpress-honest-benchmark](https://shift64.com/blog/emdash-cms-vs-wordpress-honest-benchmark).*
