# AF Echo Bay WordPress Theme

A responsive WordPress block theme for AF Echo Bay. The canonical theme source is in `echo-bay-theme/`; `echo-bay-construction.zip` is the installable package built from that folder. This repository contains only the AF Echo Bay theme.

## Choose the deployment folder

For folder-based deployment, select `echo-bay-theme/` as the theme folder. Do not select the repository root: it contains project documentation and build files, and is not itself a WordPress theme. If the deployment flow accepts an archive instead, use `echo-bay-construction.zip`; it contains one theme folder with `style.css` at its root.

## Install or update

1. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
2. Upload `echo-bay-construction.zip`, replace the installed AF Echo Bay theme if prompted, then activate it.
3. While signed in as an administrator, visit the Dashboard or the site front end once so guarded starter-page migrations can run.
4. Clear the site cache and verify **Settings → Reading** points to the intended Home page.

Theme version **1.3.4** refreshes Home when it matches a known untouched legacy starter signature, including the exact v1.3.3 starter, saving a WordPress revision first. Custom content that does not match is preserved. The update also introduces a compact split hero, dual project/partner calls to action, responsive native mobile navigation, simplified home service cards, and a lossless WebP hero source with PNG fallback. Stale Site Editor template overrides may still need to be reset if WordPress shows an older layout.

## Rebuild the installable ZIP

From the repository root:

```sh
./build-theme.sh
```

Merging to GitHub does not deploy to Hostinger automatically; this repository has no Hostinger deployment workflow.

## Included

- Home, About, Services, Industries, Partners, Txaa Ṅitkws, and Contact starter content.
- The approved AF Echo Bay hero artwork, kept unaltered, plus optimized construction, industrial, and Northwest BC imagery.
- Responsive block templates, navigation, footer, contact form shortcode, accessibility focus styles, and reduced-motion support.

Review partner claims and the contact form on staging before publishing. Only official partner marks and approved cultural imagery should be added.
