# AF Echo Bay WordPress Theme

This GitHub repository is the **complete AF Echo Bay theme** at its root. It contains one theme only; `style.css`, `functions.php`, `theme.json`, templates, parts, starter content, and assets are all in the locations WordPress expects.

## Install from GitHub

1. On GitHub, choose **Code → Download ZIP**.
2. In WordPress, open **Appearance → Themes → Add New Theme → Upload Theme**.
3. Upload the downloaded ZIP, install it, and activate **AF Echo Bay**.
4. While signed in as an administrator, visit the Dashboard or site once so guarded starter-page migrations can run.
5. Clear the site cache and confirm **Settings → Reading** points to the intended Home page.

You can also clone this repository directly into `wp-content/themes/af-echo-bay/`. Do not place it inside another nested theme folder.

## Theme details

- **Theme:** AF Echo Bay
- **Version:** 1.3.4
- **Author:** AF Echo Bay Construction Group
- **Description:** Accessible, responsive WordPress block theme for AF Echo Bay.
- **Requirements:** WordPress 6.4+ and PHP 7.4+

Version 1.3.4 refreshes Home only when the stored page exactly matches a known untouched starter, including the v1.3.3 starter. It saves a revision first; custom Home content that does not match is preserved. No live-site deployment is triggered by a GitHub merge.
