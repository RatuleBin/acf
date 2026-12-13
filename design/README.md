# AF Echo Bay modern UI concept

This is the design phase for the next website refresh. `af-echo-bay-modern-ui.html` is a clickable, responsive prototype showing Home, About, Services, Industries, Partners, Txaa Ṅitkws, and Contact as separate page states. It is not a replacement for the live WordPress site and its contact form is a non-submitting visual mock.

## Direction

- **Visual language:** modern industrial/editorial—quiet off-white surfaces, strong charcoal typography, restrained red accents, generous spacing, crisp borders and measured shadows.
- **Brand tokens:** red `#D71D22`, charcoal `#201F1E`, dark charcoal `#2E2D2C`, warm grey `#5A4F50`, off-white `#FCFCFC`.
- **Hero:** show the approved AF Echo Bay panoramic artwork uncropped and unaltered; place live HTML text and CTA below it, not over the emblem.
- **Content:** use the approved first-copy language, semantic headings, concise capability cards and clear calls to action. No text is baked into imagery.
- **Imagery:** use only the supplied construction, industrial, workforce and Northwest BC landscape assets. Do not create or add cultural imagery or unverified partner marks.
- **Partners:** text-led cards preserve names/capabilities while making no visual claim that a generic image is an official company logo. Confirm live partner status before launch.
- **Mobile/accessibility:** responsive cards and forms, keyboard-accessible page navigation, visible focus, reduced-motion support, proper image alt text and large touch targets.

## Implementation status

The selected direction has been translated into the WordPress theme stylesheet: the shared brand tokens, editorial type hierarchy, uncropped image-led hero, quieter page surfaces, rounded cards and controls, red accent/focus treatments, responsive layouts, and reduced-motion handling are implemented in `assets/css/site.css` (mirrored into `echo-bay-theme/`). Existing Gutenberg page copy, image selections, and semantic markup remain the content source; copy and partner claims have not been rewritten as part of styling.

The clickable prototype remains a separate design reference; it is not the WordPress theme and its form is non-submitting. The installable theme archive should be reviewed on a WordPress staging site before any live deployment. No Hostinger changes have been made.

## Review sequence

1. Review the implemented theme direction in the clickable prototype and the packaged WordPress theme.
2. Send any visual or responsive feedback for adjustment.
3. Test the installable theme on a staging WordPress site, including contact form, page routes, and mobile layouts.
4. Deploy to Hostinger separately after approval; this repository work does not change the live site.
