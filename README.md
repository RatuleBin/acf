# AF Echo Bay WordPress Theme

A responsive, accessible WordPress block theme for AF Echo Bay Construction Group, built from the supplied first-copy content and image package. The modern industrial/editorial UI direction is documented in `design/README.md` and reflected in the shared theme stylesheet; the clickable multi-page concept is available at `design/af-echo-bay-modern-ui.html`.

## Install

- **WordPress dashboard:** upload `echo-bay-construction.zip` from **Appearance → Themes → Add New → Upload Theme**.
- **Manual install:** copy the theme folder into `wp-content/themes/` and activate **AF Echo Bay**.
- On first activation—or the next administrator dashboard visit after a theme update—the theme creates the Home, About, Services, Industries, Partners, Txaa Ṅitkws, and Contact pages if they do not already exist. It imports the supplied Gutenberg blocks into blank starter pages so content is stored in WordPress, not only in theme templates. It preserves existing page content and media, appends partner copy to image-only Partners pages, normalizes the legacy Txaa Ṅitkws slug, and sets Home as the front page only when the site does not already have a selected static front page. In v1.3.2, it refreshes Home only when the existing content exactly matches the untouched bundled v1.2 or v1.3.1 starter; edited content is not overwritten.
- The Contact starter page can render the existing WPForms form (`[wpforms id="13"]`) when WPForms is installed and that form is present.

The repository root is also a complete theme folder, with `style.css` and `theme.json` at its root. `echo-bay-theme/` contains the same installable theme source for earlier folder-based workflows.

## Updating a live WordPress site

Merging changes to GitHub does **not** deploy them to Hostinger automatically; this repository has no Hostinger deployment workflow. After a theme update is approved, upload the latest `echo-bay-construction.zip` in WordPress under **Appearance → Themes → Add New → Upload Theme**, replace the installed AF Echo Bay theme when prompted, and activate it. Then visit the WordPress Dashboard once as an administrator so the theme can create missing pages, restore blank starter pages, and apply the guarded v1.3.2 Home migration when the old bundled content is still unedited. Check **Settings → Reading** and **Settings → Permalinks** if the live homepage or page URLs still point to older settings. WordPress may also have saved old Site Editor templates in its database; reset only stale template overrides to the theme defaults if they keep showing old layouts/content.

## What is included

- The provided AF Echo Bay banner, kept unaltered and displayed without cropping on mobile so the emblem remains visible.
- Separate, optimized WebP photos for the About, service, industry, and Contact content.
- WordPress-native page templates with real heading, paragraph, and list blocks.
- A responsive navigation, skip link, accessible image descriptions, reduced-motion support, and responsive layouts.
- A footer and Contact page identifying **Gingolx, Nisga’a Nation** and **Nisga’a Territory, British Columbia, Canada**, with `info@afechobay.com` and a Google map centred on Gingolx.
- Theme-native image shortcode paths, so assets resolve whether the folder is installed from the ZIP or under a different directory name.

## Live-site content inventory

`docs/live-website-content-inventory.md` records the publicly visible page copy, active/legacy URLs, and original media references reviewed from the Hostinger preview. The site inventory is included for preservation; WordPress demo pages and unverified generic partner marks are not republished as business content.

## Before publishing

This is the supplied first-copy content and should be reviewed by AF Echo Bay. Confirm the public partner listing—especially any proposed or developing relationships—before launch. Partner names are text only; no unapproved or AI-generated partner logos are included. Verify all capability and relationship claims, and update page copy as the client review proceeds.

No generic or unverified Indigenous cultural imagery has been added. The supplied hero artwork is used as provided; it has not been redrawn or altered. The WordPress core XML sitemap is available when the site is publicly indexable.
