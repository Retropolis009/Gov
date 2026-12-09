# tmcgulberg — WordPress theme

A one-to-one WordPress rebuild of [tmcgulberg.com](https://tmcgulberg.com/) (Town
Municipal Corporation Gulberg, Karachi). The theme reproduces the live site's
structure, sections, text (English + Urdu) and links, with all images and videos
rendered as **blank placeholders** — no external media URLs anywhere.

## Theme identity

The live theme is a custom `tmcgulberg` built from:

- **[_s_ (Underscores)](https://github.com/Automattic/_s)** — theme skeleton,
  `style.css` header/body, `navigation.js`, template structure.
- **[TownPress v1.0.3](https://github.com/jColacoDev/townpress)** library assets —
  framework CSS (Bootstrap 3 grid, Font Awesome, component styles), red skin
  (with the site's dark-green `#page-header` override), `custom.css`, fonts and
  the site's `scripts.js`.

All binary/CSS/JS assets under `tmc-assets/` and `js/` were copied from the live
theme bundle (GPL v2+). The PHP layer is a clean-room reconstruction from the
rendered site, because PHP sources are not retrievable (they execute server-side).

## Structure

```
style.css / style-rtl.css     _s base + site's gallery tail (RTL companion)
js/navigation.js              _s mobile nav (live comment wording)
js/theme.js                   live copy — lightbox + scroll + slideshow hooks
tmc-assets/library/css/       TownPress framework + red skin + custom.css
tmc-assets/library/js/        scripts.js (live copy), magnific-popup
tmc-assets/library/fonts/     Font Awesome + TownPress icon fonts
functions.php                 setup, enqueues, complaint form handler
inc/helpers.php               blank media, Urdu, term/query helpers
inc/meta.php                  Urdu meta boxes + UC chairman fields
inc/complaints.php            Complaint CPT, statuses, admin list, handlers
inc/seed.php                  one-time seed on activation (pages, terms, content)
front-page.php                homepage (all 10 sections)
single.php                    update detail (Urdu body first, photo placeholders)
category.php                  department / UC archives with filters
archive.php, search.php       fallbacks
page.php, index.php, 404.php  fallbacks
template-gulberg360.php       /gulberg360/ archive search
template-advance-search.php   /advance-search/ (UC, block, dept, date range)
template-complaint.php        /complaint/ + /complaint-centre/ (file & track)
template-gallery.php          /gallery/ (filterable, inline lightbox)
template-block-map.php        /federal-b-area-block-map/
template-parts/update-card.php  shared update card
```

On activation the theme seeds: 7 pages (front page = *Home*), 12 department
terms, 8 UC terms (chairmen), 15 sample updates (titles/dates from the live
site) and 2 demo complaints (`TMC-26-00001/2`), and sets permalinks to
`/%postname%/`.

## Content model

- **Updates** = built-in `post` type, relabelled *Updates* (no archive — the
  archive is the *Gulberg 360* page).
  - English title/content/excerpt = core fields.
  - `_tmc_title_ur`, `_tmc_excerpt_ur`, `_tmc_body_ur` — Urdu (Nastaliq).
  - `_tmc_block` (1–22), `_tmc_photo_count` (blank grid tiles).
- **Departments & UCs** = `category` terms (`roads`, `water-and-sewerage`, …,
  `uc-1-shafiq-colony` … `uc-8-gulberg`). UC chairman/vice chairman live in term
  meta, edited on the category screen.
- **Complaints** = private `complaint` CPT with workflow statuses
  (`tmc_new`, `tmc_in_progress`, `tmc_resolved`, `tmc_closed`), ticket numbers
  `TMC-YY-00001`, tracking by ticket + mobile.

## Blank media

Every image/video slot renders `span.blank-media` — a neutral hatched box
defined in `tmc-assets/library/css/tmc-clone.css`. No `<img src>` points at any
external URL; Google Fonts (Noto Nastaliq Urdu) is the only external request.

## Deploy (Bash over SSH — rsync + wp-cli)

```bash
DEPLOY_HOST=user@server DEPLOY_PATH=/var/www/html wp-content/themes/tmcgulberg \
  ./deploy.sh
```

`deploy.sh` rsyncs the theme over SSH, then runs `wp theme activate
tmcgulberg`, `wp rewrite flush` and `wp cache flush` on the server.
