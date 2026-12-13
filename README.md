# AF Echo Bay WordPress Theme

A responsive WordPress block theme for AF Echo Bay. The canonical theme source is in `echo-bay-theme/`; `echo-bay-construction.zip` is the installable package built from that folder.

## Install or update

1. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
2. Upload `echo-bay-construction.zip`, replace the installed AF Echo Bay theme if prompted, then activate it.
3. Visit the Dashboard once as an administrator so guarded starter-page migrations can run.
4. Clear the site cache and verify **Settings → Reading** points to the intended Home page.

Theme version **1.3.2** updates Home only when it exactly matches the untouched bundled v1.2 or v1.3.1 starter. Edited Home content is preserved. Stale Site Editor template overrides may need to be reset if WordPress continues to show an older layout.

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
