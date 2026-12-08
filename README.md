# Wabi sabi

A WordPress theme for painter and book artist Urszula Wolska, built on the
[_s/Underscores](https://underscores.me/) starter theme. It ports the design from the sibling
`../open-design-prototype/` static export: a home page, an Aktualności (studio journal) post
list/single, an Artwork gallery with a large-view lightbox, and an "O artystce" (about/contact)
page.

See `../AGENTS.md` for how to run and test this theme locally.

## Structure

- `front-page.php` — home: bio hero, 4-item artwork teaser, 3 latest journal excerpts.
- `home.php` / `single.php` — Aktualności journal list and article view.
- `template-about.php` — "O artystce" page template (bio + portrait + contact block).
- `archive-artwork.php` — gallery grid and `<dialog>` lightbox for the `artwork` post type.
- `inc/artwork.php` — registers the `artwork` custom post type, `artwork_type` taxonomy
  (Malarstwo / Sztuka książki), and the rok/technika/wymiary meta box.
- `style.css` — design tokens (colors, type scale, spacing) and components ported from the
  prototype's `css/style.css`, under the required WordPress theme header block.
- `fonts/`, `fonts.css` — self-hosted Cormorant Garamond and Work Sans (the prototype links
  Google's font CDN directly; this theme bundles the files instead).
- `js/site.js` — phone menu toggle and gallery lightbox, ported from the prototype's `js/site.js`.

## Requirements

- PHP 7.4+, WordPress 6.0+.

## Setup

```sh
composer install
npm install
```

## Available CLI commands

- `composer lint:wpcs` — WordPress PHP Coding Standards.
- `composer lint:php` — PHP syntax check.
- `composer make-pot` — regenerate `languages/wabi-sabi.pot`.
- `npm run lint:js` — lint `js/*.js`.

## License

Copyright (c) 2026 [Jakub T. Jankiewicz](https://jakub.jankiewicz.org/)

Released under the GNU General Public License v2 or later. See [LICENSE](LICENSE) for details.
This theme is a derivative of [_s](https://github.com/Automattic/_s), (C) 2012-2020 Automattic,
Inc., also GPLv2 or later — WordPress themes must stay GPL-compatible, so this isn't MIT-licensed
like my other projects.
