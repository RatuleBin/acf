AF ECHO BAY — INSTALLABLE WORDPRESS BLOCK THEME
Version 1.3.4

INSTALL
1. In WordPress, go to Appearance > Themes > Add New Theme > Upload Theme.
2. Upload echo-bay-construction.zip, install it, and activate AF Echo Bay.
3. On first activation—or the next administrator dashboard visit after a theme update—the theme creates the Home, About, Services, Industries, Partners, Txaa Ṅitkws, and Contact pages if they do not already exist. It imports Gutenberg content into blank pages, preserves existing page content and media, and appends readable partner text to image-only Partners pages.
4. Existing `/txaanitkws/` pages are normalized to `/txaa-nitkws/`; WordPress keeps its old-slug redirect where available. Home is selected as the front page only if a static front page has not already been configured. During the v1.3.4 update, the theme refreshes Home only when it matches a known untouched legacy starter signature, including the exact v1.3.3 starter. It first saves a WordPress revision; custom content that does not match is preserved.
5. Contact includes the current WPForms form shortcode, which requires WPForms and the matching form to be present.
6. Review the pages, navigation, footer location, map, and contact email before publishing. If old Site Editor templates still display duplicate headings or raw shortcodes, activate this theme and reset those template overrides to the theme defaults.

UPDATING A LIVE SITE
Merging to GitHub does not deploy to Hostinger automatically. Upload the latest echo-bay-construction.zip through Appearance > Themes > Add New > Upload Theme, replace the installed AF Echo Bay theme when prompted, and activate it. Then visit the site or WordPress Dashboard as an administrator; the theme runs a guarded migration on the next authenticated request. It refreshes recognized legacy Home starter content after saving a revision and preserves unmatched custom content. If URLs still fail, save Settings > Permalinks.

THEME CONTENT
- Supplied AF Echo Bay hero artwork, preserved pixel-for-pixel with a lossless WebP source and original PNG fallback.
- Separate optimized WebP imagery for Northwest BC, construction, infrastructure, and service areas.
- WordPress block templates for the supplied Home, About, Services, Industries, Partners, Txaa Ṅitkws, and Contact content.
- Accessible, responsive navigation, semantic headings, descriptive image alt text, and reduced-motion support.
- Footer location: Gingolx, Nisga’a Nation; Nisga’a Territory, British Columbia, Canada.
- Contact: info@afechobay.com. The embedded Google map is centred on Gingolx.

CONTENT REVIEW
This is the supplied initial website copy. AF Echo Bay should verify all public claims and confirm the partner listings before launch, especially proposed or developing relationships. Partner marks are not included; add only official partner logos when supplied/approved. No generic or unverified Indigenous cultural imagery has been added.

The theme uses no plugin dependency for the page layouts. WordPress core provides the XML sitemap when public indexing is enabled.
