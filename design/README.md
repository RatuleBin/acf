# AF Echo Bay modern UI concept

This is the design phase for the next website refresh. `af-echo-bay-modern-ui.html` is a clickable, responsive prototype showing Home, About, Services, Industries, Partners, Txaa Ṅitkws, and Contact as separate page states. It is not a replacement for the live WordPress site and its contact form is a non-submitting visual mock.

## Direction

- **Visual language:** modern construction portfolio inspired by the supplied reference—compact navigation, a panoramic image-led masthead, oversized clean typography, white and pale-grey sections, dark editorial breaks, large construction photos, crisp red calls to action, and restrained borders/shadows.
- **Page rhythm:** image-led industry tiles, a dark split story section, three featured service cards, an editorial approach section, and a clear contact action. Internal pages reuse the same type, image, and spacing system.
- **Truthfulness:** the reference uses stats, articles, and customer reviews, but none were added because no approved figures, published articles, or testimonials were supplied. Use first-copy content and verified company details only.
- **Brand tokens:** red `#D71D22`, charcoal `#201F1E`, dark charcoal `#2E2D2C`, warm grey `#5A4F50`, off-white `#FCFCFC`.
- **Hero:** show the approved AF Echo Bay panoramic artwork uncropped and unaltered; place live HTML text and CTA below it, not over the emblem.
- **Content:** use the approved first-copy language, semantic headings, concise capability cards and clear calls to action. No text is baked into imagery.
- **Imagery:** use only the supplied construction, industrial, workforce and Northwest BC landscape assets. Do not create or add cultural imagery or unverified partner marks.
- **Partners:** text-led cards preserve names/capabilities while making no visual claim that a generic image is an official company logo. Confirm live partner status before launch.
- **Mobile/accessibility:** responsive cards and forms, keyboard-accessible page navigation, visible focus, reduced-motion support, proper image alt text and large touch targets.

## Implementation status

The revised direction has been applied across the WordPress theme stylesheet and all seven states in the clickable concept: stronger editorial hierarchy, an asymmetric hero, clear page-title treatment, quieter full-width section surfaces, image-led service cards, lighter partner/capability lists, fine dividers, restrained red accents, reduced shadows, cleaner controls, responsive layouts, and reduced-motion handling. Theme styles live in `assets/css/site.css` and are mirrored into `echo-bay-theme/`. Existing Gutenberg page copy, image selections, and semantic markup remain the content source; copy and partner claims have not been rewritten as part of styling.

The clickable prototype remains a separate design reference; it is not the WordPress theme and its form is non-submitting. The installable theme archive should be reviewed on a WordPress staging site before any live deployment. No Hostinger changes have been made.

## Review sequence

1. Review the implemented theme direction in the clickable prototype and the packaged WordPress theme.
2. Send any visual or responsive feedback for adjustment.
3. Test the installable theme on a staging WordPress site, including contact form, page routes, and mobile layouts.
4. Deploy to Hostinger separately after approval; this repository work does not change the live site.
