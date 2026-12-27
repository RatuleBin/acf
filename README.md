# AF Echo Bay WordPress Theme

This GitHub repository is the **complete AF Echo Bay theme** at its root. It contains one
theme only — `style.css`, `functions.php`, `header.php`, `footer.php`, page templates,
shared template parts, content store, and assets — all in the locations WordPress expects.

This is a **classic (PHP) theme**, faithfully converted from the
`restructure-website-pages` source site. All copy, layout, imagery and interactivity from
the source have been preserved.

## Pages

- **Home** (`front-page.php`) — hero, capability ticker, industries, Indigenous
  participation, services preview, approach & capabilities, closing CTA.
- **About** (`page-about.php`) — story, "What We Bring", "Our Approach".
- **Services** (`page-services.php`) — sticky scope index + capability rows.
- **Industries** (`page-industries.php`) — industry sectors + schematic region map.
- **Partners** (`page-partners.php`) — partner grid + broader capability panel.
- **Txaa Ṅitkws** (`page-txaa-nitkws.php`) — story + areas of capability.
- **Contact** (`page-contact.php`) — validated contact form, contact card, find-us map.
- **404** (`404.php`) — branded not-found page.

## Install from GitHub

1. On GitHub, choose **Code → Download ZIP**.
2. In WordPress, open **Appearance → Themes → Add New Theme → Upload Theme**.
3. Upload the downloaded ZIP, install it, and activate **AF Echo Bay**.
4. Create WordPress pages matching the routes below (or import the content), then assign
   each page its template under **Page → Page Attributes → Template**.
5. Set **Settings → Reading** so a static page is the Home page.
6. Assign the **Primary navigation** menu (Appearance → Menus) — the header reads the
   theme's route list and resolves each route to the matching page permalink, so menu
   assignment is optional for the built-in links to resolve correctly.

You can also clone this repository directly into `wp-content/themes/af-echo-bay/`. Do not
place it inside another nested theme folder.

### Expected page slugs

The theme resolves routes to pages by slug. Create pages with these slugs so navigation
links resolve:

| Route            | Page slug       | Template             |
|------------------|-----------------|----------------------|
| `/`              | front page      | Home                 |
| `/about`         | `about`         | About                |
| `/services`      | `services`      | Services             |
| `/industries`    | `industries`    | Industries           |
| `/partners`      | `partners`      | Partners             |
| `/txaa-nitkws`   | `txaa-nitkws`   | Txaa Ṅitkws         |
| `/contact`       | `contact`       | Contact              |

## Theme details

- **Theme:** AF Echo Bay
- **Version:** 2.0.0
- **Author:** AF Echo Bay Construction Group
- **Description:** Accessible, responsive WordPress theme for AF Echo Bay, a Nisga’a-connected
  construction and industrial services business in Northwest British Columbia.
- **Requirements:** WordPress 6.4+ and PHP 7.4+

## Assets

- `assets/css/site.css` — the full design system (colors, typography, components, motion).
- `assets/js/theme.js` — header/scroll progress, mobile nav, reveal-on-scroll, services
  scope index, contact form validation + mailto composition, back-to-top.
- `assets/images/` — hero and section imagery (WebP) plus the logo.

## Content

All site copy lives in `includes/content.php` in a single structured array so it can be
edited in one place. Image paths are resolved automatically through the `afeb_image()`
helper.
