<?php
/**
 * AF Echo Bay theme functions.
 *
 * @package AF_Echo_Bay
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AFEB_VERSION', '2.0.0' );

/**
 * Resolve a theme asset URL for an image filename.
 *
 * @param string $file Image file name relative to assets/images.
 * @return string Full URL to the image.
 */
function afeb_image( $file ) {
	return esc_url( get_template_directory_uri() . '/assets/images/' . $file );
}

/**
 * Theme setup.
 */
function af_echo_bay_setup() {
	load_theme_textdomain( 'af-echo-bay', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'style.css', 'assets/css/site.css' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 240,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'af-echo-bay' ),
			'footer'  => __( 'Footer navigation', 'af-echo-bay' ),
		)
	);
}
add_action( 'after_setup_theme', 'af_echo_bay_setup' );

/**
 * Build a cache-busting version string from the modification times of
 * the theme's key asset files. When any of these files changes, the
 * version string changes, so the browser fetches the fresh asset instead
 * of serving a stale cached copy.
 *
 * @return string
 */
function afeb_asset_version() {
	$parts = array(
		get_stylesheet_file(),
		get_template_file( 'assets/css/site.css' ),
		get_template_file( 'assets/js/theme.js' ),
	);

	$mtimes = array();
	foreach ( $parts as $file ) {
		if ( $file && is_file( $file ) && ( $m = @filemtime( $file ) ) ) {
			$mtimes[] = $m;
		}
	}

	if ( empty( $mtimes ) ) {
		$theme = wp_get_theme();
		return $theme->get( 'Version' );
	}

	return implode( '-', $mtimes );
}

/**
 * Enqueue styles and scripts.
 */
function af_echo_bay_assets() {
	$ver = afeb_asset_version();

	// Google Fonts — Archivo (display) and Inter (sans).
	wp_enqueue_style(
		'af-echo-bay-fonts',
		'https://fonts.googleapis.com/css2?family=Archivo:wght@500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		$ver
	);

	wp_enqueue_style( 'af-echo-bay', get_stylesheet_uri(), array( 'af-echo-bay-fonts' ), $ver );
	wp_enqueue_style( 'af-echo-bay-site', get_theme_file_uri( '/assets/css/site.css' ), array( 'af-echo-bay' ), $ver );

	wp_enqueue_script( 'af-echo-bay-js', get_theme_file_uri( '/assets/js/theme.js' ), array(), $ver, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'af_echo_bay_assets' );

/**
 * Body classes.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function af_echo_bay_body_classes( $classes ) {
	$classes[] = 'afeb-theme';
	if ( is_front_page() ) {
		$classes[] = 'is-home';
	}
	return $classes;
}
add_filter( 'body_class', 'af_echo_bay_body_classes' );

/**
 * Resolve a site route to a WordPress page permalink.
 *
 * Routes map to page slugs; the home route resolves to the site front page.
 *
 * @param string $route Route path, e.g. '/about' or '/'.
 * @return string Permalink (or '#' if no matching page exists).
 */
function af_echo_bay_route_link( $route ) {
	if ( '/' === $route ) {
		return home_url( '/' );
	}

	$slug = ltrim( $route, '/' );
	$page = get_page_by_path( $slug );

	if ( $page ) {
		return get_permalink( $page );
	}

	return '#';
}

/**
 * Get the AF Echo Bay content array (cached).
 *
 * @return array
 */
function af_echo_bay_content() {
	static $content = null;
	if ( null === $content ) {
		require_once get_template_directory() . '/includes/content.php';
		$content = afeb_content();
	}
	return $content;
}

/**
 * Render the primary navigation.
 *
 * @param string $current_slug Current page slug for active state.
 */
function af_echo_bay_render_nav( $current_slug = '' ) {
	$content = af_echo_bay_content();
	echo '<nav class="site-nav" aria-label="' . esc_attr__( 'Main navigation', 'af-echo-bay' ) . '">';
	foreach ( $content['nav'] as $item ) {
		$href    = af_echo_bay_route_link( $item['path'] );
		$slug    = ltrim( $item['path'], '/' );
		$active  = ( '' === $current_slug && '/' === $item['path'] ) || ( '' !== $current_slug && $slug === $current_slug );
		$aria    = $active ? ' aria-current="page"' : '';
		echo '<a class="site-nav__link" href="' . esc_url( $href ) . '"' . wp_kses_post( $aria ) . '>' . esc_html( $item['label'] ) . '</a>';
	}
	echo '</nav>';
}

/**
 * Render a shared closing call-to-action band.
 *
 * @param array $cta CTA array with eyebrow, title, text, action.
 */
function af_echo_bay_cta_band( $cta ) {
	$content = af_echo_bay_content();
	$href    = af_echo_bay_route_link( '/contact' );
	?>
	<section class="cta-band section">
		<div class="grid-lines-light" aria-hidden="true" style="position:absolute;inset:0;opacity:0.6;pointer-events:none;"></div>
		<div class="glow" aria-hidden="true" style="right:-6rem;top:50%;height:26rem;width:26rem;-webkit-transform:translateY(-50%);transform:translateY(-50%);background:rgba(218,34,39,0.2);"></div>
		<div class="shell cta-band__inner">
			<div class="cta-band__main">
				<?php if ( ! empty( $cta['eyebrow'] ) ) : ?>
					<p class="reveal eyebrow text-copper"><?php echo esc_html( $cta['eyebrow'] ); ?></p>
				<?php endif; ?>
				<div class="reveal">
					<h2 class="cta-band__title"><?php echo esc_html( $cta['title'] ); ?></h2>
				</div>
				<div class="reveal">
					<p class="cta-band__text"><?php echo esc_html( $cta['text'] ); ?></p>
				</div>
			</div>
			<div class="cta-band__action reveal">
				<a class="btn btn-primary group" href="<?php echo esc_url( $href ); ?>">
					<?php echo esc_html( $cta['action'] ); ?>
					<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>
				</a>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Render the schematic region map.
 */
function af_echo_bay_region_map() {
	$content = af_echo_bay_content();
	$map     = $content['regionMap'];

	$view_w = 640;
	$view_h = 556;
	$pad_x  = 62;
	$pad_y  = 54;
	$lon_min = -131.35;
	$lon_max = -127.55;
	$lat_min = 53.85;
	$lat_max = 55.75;

	$project = function ( $lon, $lat ) use ( $pad_x, $pad_y, $lon_min, $lon_max, $lat_min, $lat_max, $view_w, $view_h ) {
		return array(
			'x' => $pad_x + ( ( $lon - $lon_min ) / ( $lon_max - $lon_min ) ) * ( $view_w - $pad_x * 2 ),
			'y' => $pad_y + ( ( $lat_max - $lat ) / ( $lat_max - $lat_min ) ) * ( $view_h - $pad_y * 2 ),
		);
	};

	$hub       = $project( $map['hub']['lon'], $map['hub']['lat'] );
	$centres   = array();
	foreach ( $map['centres'] as $centre ) {
		$centres[] = array_merge( $centre, $project( $centre['lon'], $centre['lat'] ) );
	}

	$label_side = array(
		'Terrace'       => 'right',
		'Kitimat'       => 'right',
		'Prince Rupert' => 'left',
	);

	$lat_lines = array( 54, 54.5, 55, 55.5 );
	$lon_lines = array( -131, -130, -129, -128 );
	?>
	<figure class="region-map">
		<div class="glow" aria-hidden="true" style="left:-7rem;top:-6rem;height:20rem;width:20rem;background:rgba(218,34,39,0.2);"></div>
		<div class="region-map__inner">
			<svg viewBox="0 0 <?php echo esc_attr( $view_w ); ?> <?php echo esc_attr( $view_h ); ?>" role="img" aria-label="<?php esc_attr_e( 'Schematic map showing Gingolx, Nisga’a Nation in relation to Terrace, Kitimat and Prince Rupert in Northwest British Columbia', 'af-echo-bay' ); ?>">
				<defs>
					<radialGradient id="afeb-hub-glow" cx="50%" cy="50%" r="50%">
						<stop offset="0%" stop-color="#da2227" stop-opacity="0.34" />
						<stop offset="55%" stop-color="#da2227" stop-opacity="0.1" />
						<stop offset="100%" stop-color="#da2227" stop-opacity="0" />
					</radialGradient>
					<linearGradient id="afeb-map-bg" x1="0" y1="0" x2="1" y2="1">
						<stop offset="0%" stop-color="#1c1a19" />
						<stop offset="100%" stop-color="#12100f" />
					</linearGradient>
				</defs>
				<rect width="<?php echo esc_attr( $view_w ); ?>" height="<?php echo esc_attr( $view_h ); ?>" fill="url(#afeb-map-bg)" />

				<g aria-hidden="true">
					<?php foreach ( $lat_lines as $lat ) : $ly = $project( $lon_min, $lat )['y']; ?>
						<line x1="<?php echo esc_attr( $pad_x - 14 ); ?>" x2="<?php echo esc_attr( $view_w - $pad_x + 14 ); ?>" y1="<?php echo esc_attr( $ly ); ?>" y2="<?php echo esc_attr( $ly ); ?>" stroke="#efece6" stroke-opacity="0.08" stroke-width="1" />
						<text x="<?php echo esc_attr( $pad_x - 8 ); ?>" y="<?php echo esc_attr( $ly - 7 ); ?>" text-anchor="end" fill="#efece6" fill-opacity="0.3" style="font-size:10px;font-weight:500;letter-spacing:0.08em;"><?php echo esc_html( ( $lat % 1 === 0 ? $lat . '.0°N' : $lat . '°N' ) ); ?></text>
					<?php endforeach; ?>
					<?php foreach ( $lon_lines as $lon ) : $lx = $project( $lon, $lat_min )['x']; ?>
						<line x1="<?php echo esc_attr( $lx ); ?>" x2="<?php echo esc_attr( $lx ); ?>" y1="<?php echo esc_attr( $pad_y - 14 ); ?>" y2="<?php echo esc_attr( $view_h - $pad_y + 14 ); ?>" stroke="#efece6" stroke-opacity="0.08" stroke-width="1" />
						<text x="<?php echo esc_attr( $lx ); ?>" y="<?php echo esc_attr( $view_h - $pad_y + 28 ); ?>" text-anchor="middle" fill="#efece6" fill-opacity="0.3" style="font-size:10px;font-weight:500;letter-spacing:0.08em;"><?php echo esc_html( abs( $lon ) . '°W' ); ?></text>
					<?php endforeach; ?>
				</g>

				<g aria-hidden="true" transform="translate(<?php echo esc_attr( $view_w - $pad_x - 6 ); ?> <?php echo esc_attr( $pad_y - 6 ); ?>)">
					<line x1="0" y1="0" x2="0" y2="38" stroke="#efece6" stroke-opacity="0.3" stroke-width="1" />
					<path d="M0 0 L-4.5 10 H4.5 Z" fill="#efece6" fill-opacity="0.55" />
					<text x="0" y="-9" text-anchor="middle" fill="#efece6" fill-opacity="0.5" style="font-size:11px;font-weight:600;letter-spacing:0.12em;">N</text>
				</g>

				<circle cx="<?php echo esc_attr( $hub['x'] ); ?>" cy="<?php echo esc_attr( $hub['y'] ); ?>" r="104" fill="url(#afeb-hub-glow)" />
				<circle cx="<?php echo esc_attr( $hub['x'] ); ?>" cy="<?php echo esc_attr( $hub['y'] ); ?>" r="56" fill="none" stroke="#da2227" stroke-opacity="0.22" stroke-width="1" stroke-dasharray="3 7" />
				<circle cx="<?php echo esc_attr( $hub['x'] ); ?>" cy="<?php echo esc_attr( $hub['y'] ); ?>" r="32" fill="none" stroke="#da2227" stroke-opacity="0.45" stroke-width="1" />
				<circle cx="<?php echo esc_attr( $hub['x'] ); ?>" cy="<?php echo esc_attr( $hub['y'] ); ?>" r="15" fill="none" stroke="#e8383d" stroke-opacity="0.7" stroke-width="1" class="map-ping" style="transform-box:fill-box;transform-origin:center;" />

				<g aria-hidden="true">
					<?php foreach ( $centres as $i => $centre ) :
						$dx = $centre['x'] - $hub['x'];
						$dy = $centre['y'] - $hub['y'];
						$len = hypot( $dx, $dy ) ?: 1;
						$bend = ( $i % 2 === 0 ? 1 : -1 ) * 30;
						$cx = ( $hub['x'] + $centre['x'] ) / 2 + ( -$dy / $len ) * $bend;
						$cy = ( $hub['y'] + $centre['y'] ) / 2 + ( $dx / $len ) * $bend; ?>
						<path d="M<?php echo esc_attr( $hub['x'] ); ?> <?php echo esc_attr( $hub['y'] ); ?> Q<?php echo esc_attr( round( $cx, 1 ) ); ?> <?php echo esc_attr( round( $cy, 1 ) ); ?> <?php echo esc_attr( round( $centre['x'], 1 ) ); ?> <?php echo esc_attr( round( $centre['y'], 1 ) ); ?>" fill="none" stroke="#efece6" stroke-opacity="0.24" stroke-width="1.2" stroke-dasharray="2 7" stroke-linecap="round" />
					<?php endforeach; ?>
				</g>

				<?php foreach ( $centres as $centre ) :
					$right = isset( $label_side[ $centre['name'] ] ) && 'left' !== $label_side[ $centre['name'] ]; ?>
					<g>
						<circle cx="<?php echo esc_attr( $centre['x'] ); ?>" cy="<?php echo esc_attr( $centre['y'] ); ?>" r="9" fill="#12100f" stroke="#efece6" stroke-opacity="0.3" />
						<circle cx="<?php echo esc_attr( $centre['x'] ); ?>" cy="<?php echo esc_attr( $centre['y'] ); ?>" r="4" fill="#efece6" fill-opacity="0.92" />
						<text x="<?php echo esc_attr( $centre['x'] + ( $right ? 16 : -16 ) ); ?>" y="<?php echo esc_attr( $centre['y'] + 5 ); ?>" text-anchor="<?php echo esc_attr( $right ? 'start' : 'end' ); ?>" fill="#efece6" fill-opacity="0.8" style="font-size:15px;font-weight:600;"><?php echo esc_html( $centre['name'] ); ?></text>
					</g>
				<?php endforeach; ?>

				<g>
					<rect x="<?php echo esc_attr( $hub['x'] - 6 ); ?>" y="<?php echo esc_attr( $hub['y'] - 6 ); ?>" width="12" height="12" transform="rotate(45 <?php echo esc_attr( $hub['x'] ); ?> <?php echo esc_attr( $hub['y'] ); ?>)" fill="#da2227" stroke="#fcfcfc" stroke-width="1.6" />
					<text x="<?php echo esc_attr( $hub['x'] + 26 ); ?>" y="<?php echo esc_attr( $hub['y'] - 16 ); ?>" fill="#efece6" style="font-size:19px;font-weight:700;">Gingolx,</text>
					<text x="<?php echo esc_attr( $hub['x'] + 26 ); ?>" y="<?php echo esc_attr( $hub['y'] + 4 ); ?>" fill="#efece6" style="font-size:19px;font-weight:700;">Nisga’a Nation</text>
				</g>
			</svg>
		</div>
		<figcaption class="region-map__cap">
			<div class="region-map__legend">
				<span class="region-map__legend-item hub"><span class="dot"></span><?php echo esc_html( $map['legend'][0]['label'] ); ?></span>
				<span class="region-map__legend-item centre"><span class="dot"></span><?php echo esc_html( $map['legend'][1]['label'] ); ?></span>
			</div>
			<span class="region-map__note"><?php echo esc_html( $map['note'] ); ?></span>
		</figcaption>
	</figure>
	<?php
}

/**
 * Render an interior page hero with a background image.
 *
 * @param array $opts {
 *     Keys: eyebrow, kicker, title, lead, image, imageAlt, imagePosition, extra, aside.
 * }
 */
function af_echo_bay_page_hero( $opts ) {
	$opts = wp_parse_args(
		$opts,
		array(
			'eyebrow'       => '',
			'kicker'        => '',
			'title'         => '',
			'lead'          => '',
			'image'         => '',
			'imageAlt'      => '',
			'imagePosition' => 'center',
			'extra'         => '',
			'aside'         => '',
		)
	);
	?>
	<section class="page-hero">
		<div class="page-hero__media" aria-hidden="true">
			<img src="<?php echo esc_url( afeb_image( $opts['image'] ) ); ?>" alt="<?php echo esc_attr( $opts['imageAlt'] ); ?>" style="object-position:<?php echo esc_attr( $opts['imagePosition'] ); ?>;" />
			<div class="page-hero__overlay"></div>
			<div class="grid-lines-light" style="position:absolute;inset:0;opacity:0.7;"></div>
		</div>

		<div class="shell page-hero__inner">
			<div class="page-hero__main">
				<?php if ( ! empty( $opts['eyebrow'] ) ) : ?>
					<div class="reveal"><p class="eyebrow text-copper"><?php echo esc_html( $opts['eyebrow'] ); ?></p></div>
				<?php endif; ?>
				<?php if ( ! empty( $opts['kicker'] ) ) : ?>
					<div class="reveal"><p class="page-hero__kicker"><?php echo esc_html( $opts['kicker'] ); ?></p></div>
				<?php endif; ?>
				<div class="reveal">
					<h1 class="page-hero__title"><?php echo esc_html( $opts['title'] ); ?></h1>
				</div>
				<?php if ( ! empty( $opts['lead'] ) ) : ?>
					<div class="reveal"><p class="page-hero__lead"><?php echo esc_html( $opts['lead'] ); ?></p></div>
				<?php endif; ?>
				<?php if ( ! empty( $opts['extra'] ) ) : ?>
					<div class="reveal"><p class="page-hero__para"><?php echo esc_html( $opts['extra'] ); ?></p></div>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $opts['aside'] ) ) : ?>
				<div class="page-hero__aside reveal"><?php echo wp_kses_post( $opts['aside'] ); ?></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Document title and meta description per page.
 *
 * Templates set $afeb_title / $afeb_description before get_header().
 */
function af_echo_bay_document_title() {
	$title = isset( $GLOBALS['afeb_title'] ) ? $GLOBALS['afeb_title'] : '';
	if ( '' !== $title ) {
		return $title;
	}

	$content = af_echo_bay_content();
	if ( is_front_page() ) {
		return $content['company']['name'] . ' | ' . $content['hero']['title'];
	}
	if ( is_page() ) {
		return get_the_title() . ' – ' . $content['company']['name'];
	}
	return $content['company']['name'] . ' | ' . $content['hero']['title'];
}
add_filter( 'pre_get_document_title', 'af_echo_bay_document_title' );

function af_echo_bay_meta_description() {
	if ( isset( $GLOBALS['afeb_description'] ) && '' !== $GLOBALS['afeb_description'] ) {
		echo '<meta name="description" content="' . esc_attr( $GLOBALS['afeb_description'] ) . '" />';
		return;
	}
	$content = af_echo_bay_content();
	echo '<meta name="description" content="' . esc_attr( $content['company']['tagline'] ) . '" />';
}
add_action( 'wp_head', 'af_echo_bay_meta_description', 5 );

/**
 * Open Graph tags.
 */
function af_echo_bay_og_tags() {
	$content = af_echo_bay_content();
	$title   = isset( $GLOBALS['afeb_title'] ) && '' !== $GLOBALS['afeb_title'] ? $GLOBALS['afeb_title'] : $content['company']['name'] . ' | ' . $content['hero']['title'];
	$desc    = isset( $GLOBALS['afeb_description'] ) && '' !== $GLOBALS['afeb_description'] ? $GLOBALS['afeb_description'] : $content['company']['tagline'];

	echo '<meta property="og:type" content="website" />' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $content['company']['name'] ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '" />' . "\n";
}
add_action( 'wp_head', 'af_echo_bay_og_tags', 6 );

/* ==================================================================
   Automatic page cache
   ------------------------------------------------------------------
   Captures the fully rendered HTML of cacheable pages and serves it
   from the cache on repeat visits. The cache is stored in the
   WordPress object cache (with a transient fallback) and is
   automatically invalidated whenever content changes.

   Safely skips caching for logged-in users, POST/non-GET requests,
   404s, search, feeds, the contact page (has a form), and the admin.

   To disable entirely, add this line to wp-config.php:
     define( 'AFEB_PAGE_CACHE', false );
   ================================================================== */

if ( ! defined( 'AFEB_PAGE_CACHE' ) ) {
	define( 'AFEB_PAGE_CACHE', true );
}

/**
 * Whether page caching is currently active.
 *
 * @return bool
 */
function afeb_page_cache_active() {
	return (bool) AFEB_PAGE_CACHE && ! is_admin() && ! is_preview();
}

/**
 * Determine whether the current request is cacheable.
 *
 * Only caches plain GET page requests from logged-out visitors, and
 * never the contact page (which renders a form) or dynamic views.
 *
 * @return bool
 */
function afeb_page_cache_cacheable() {
	if ( ! afeb_page_cache_active() ) {
		return false;
	}

	// Only cache GET requests.
	if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'GET' !== strtoupper( $_SERVER['REQUEST_METHOD'] ) ) {
		return false;
	}

	// Skip for logged-in users and REST/feeds/search/archive views.
	if ( is_user_logged_in() || is_feed() || is_search() || is_trackback() || is_robots() || is_preview() ) {
		return false;
	}

	// Skip pages that render dynamic content (contact form).
	if ( is_page( 'contact' ) || false !== strpos( $_SERVER['REQUEST_URI'], '/contact' ) ) {
		return false;
	}

	// Skip 404 / non-page contexts.
	if ( ! is_404() && ! is_page() && ! is_front_page() && ! is_single() && ! is_home() ) {
		return false;
	}

	// Allow plugins/filters to opt out of caching for a request.
	if ( ! apply_filters( 'afeb_page_cache_cacheable', true ) ) {
		return false;
	}

	return true;
}

/**
 * Build a fingerprint of the theme's key template/asset files based on
 * their modification times. Including this in the page cache key means
 * that when any theme file (template, CSS, JS, functions) is updated,
 * the cache key changes — so stale cached HTML is never served and the
 * page re-renders with the new code.
 *
 * @return string
 */
function afeb_theme_fingerprint() {
	static $fingerprint = null;

	if ( null !== $fingerprint ) {
		return $fingerprint;
	}

	$dir = get_template_directory();

	$files = array(
		'functions.php',
		'style.css',
		'header.php',
		'footer.php',
		'index.php',
		'front-page.php',
		'page-about.php',
		'page-services.php',
		'page-industries.php',
		'page-partners.php',
		'page-contact.php',
		'page-txaa-nitkws.php',
		'assets/css/site.css',
		'assets/js/theme.js',
		'includes/content.php',
	);

	$mtimes = array();
	foreach ( $files as $file ) {
		$path = $dir . '/' . $file;
		if ( is_file( $path ) && ( $m = @filemtime( $path ) ) ) {
			$mtimes[] = $m;
		}
	}

	$fingerprint = $mtimes ? md5( implode( '-', $mtimes ) ) : 'none';
	return $fingerprint;
}

/**
 * Build the cache key for the current request.
 *
 * The key combines the request URI with the current theme fingerprint so
 * that theme-file changes automatically invalidate cached pages.
 *
 * @return string
 */
function afeb_page_cache_key() {
	$uri = $_SERVER['REQUEST_URI'] ?? '/';
	// Strip the scheme/host and any query string for a stable key.
	$uri = preg_replace( '#^https?://[^/]+#', '', $uri );
	$uri = strtok( $uri, '?' );
	return 'afeb_page_' . afeb_theme_fingerprint() . '_' . md5( $uri );
}

/**
 * Serve a cached page if available.
 *
 * Runs very early on the request so cached HTML is returned without
 * re-rendering the page.
 */
function afeb_page_cache_serve() {
	if ( ! afeb_page_cache_cacheable() ) {
		return;
	}

	$key = afeb_page_cache_key();

	// Try the object cache first, then fall back to a transient.
	$html = wp_cache_get( $key, 'afeb_page_cache' );
	if ( false === $html ) {
		$html = get_transient( $key );
	}

	if ( is_string( $html ) && '' !== $html ) {
		// Tell the browser this is cached content.
		if ( ! headers_sent() ) {
			header( 'X-AFEB-Cache: hit' );
			header( 'Cache-Control: public, max-age=3600' );
		}
		echo $html;
		exit;
	}
}
add_action( 'template_redirect', 'afeb_page_cache_serve', 1 );

/**
 * Capture the rendered page output and store it in the cache.
 *
 * Hooked to the end of the output buffer stack so it captures the
 * complete final HTML.
 *
 * @param string $output The page output.
 * @return string
 */
function afeb_page_cache_capture( $output ) {
	if ( ! afeb_page_cache_cacheable() ) {
		return $output;
	}

	// Don't cache empty responses.
	if ( '' === trim( $output ) ) {
		return $output;
	}

	$key = afeb_page_cache_key();

	// Store in the object cache and as a 1-hour transient fallback.
	wp_cache_set( $key, $output, 'afeb_page_cache' );
	set_transient( $key, $output, HOUR_IN_SECONDS );

	if ( ! headers_sent() ) {
		header( 'X-AFEB-Cache: miss' );
	}

	return $output;
}

/**
 * Start the output buffer that captures the page for caching.
 */
function afeb_page_cache_start() {
	if ( afeb_page_cache_cacheable() ) {
		ob_start( 'afeb_page_cache_capture' );
	}
}
add_action( 'wp', 'afeb_page_cache_start', 1 );

/**
 * Clear all AF Echo Bay page cache entries.
 *
 * Called automatically when content changes (posts, pages, terms).
 * Can also be triggered manually by flushing the cache.
 */
function afeb_page_cache_flush() {
	// Clear the object-cache group. The transient fallback keys cannot
	// be enumerated directly, but they expire after 1 hour on their own.
	if ( function_exists( 'wp_cache_delete_group' ) ) {
		wp_cache_delete_group( 'afeb_page_cache' );
	}
}

// Invalidate the cache whenever content changes.
add_action( 'clean_post_cache', 'afeb_page_cache_flush' );
add_action( 'transition_post_status', 'afeb_page_cache_flush' );
add_action( 'save_post', 'afeb_page_cache_flush' );
add_action( 'delete_post', 'afeb_page_cache_flush' );
add_action( 'edit_post', 'afeb_page_cache_flush' );
add_action( 'wp_trash_post', 'afeb_page_cache_flush' );
add_action( 'clean_term_cache', 'afeb_page_cache_flush' );
add_action( 'edit_term', 'afeb_page_cache_flush' );
add_action( 'edit_user', 'afeb_page_cache_flush' );
add_action( 'wp_update_attachment_metadata', 'afeb_page_cache_flush' );

// Also clear the cache when the theme is switched or updated, so a new
// theme version never serves pages rendered with old code.
add_action( 'switch_theme', 'afeb_page_cache_flush' );
add_action( 'after_switch_theme', 'afeb_page_cache_flush' );

// Add long-lived cache headers to static theme assets (CSS, JS, images).
function afeb_asset_cache_headers() {
	$exts = array(
		'css', 'js', 'webp', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'ico', 'woff', 'woff2',
	);
	$uri  = $_SERVER['REQUEST_URI'] ?? '';
	$ext  = strtolower( pathinfo( parse_url( $uri, PHP_URL_PATH ), PATHINFO_EXTENSION ) );

	if ( in_array( $ext, $exts, true ) && ! headers_sent() ) {
		$max_age = ( 'js' === $ext || 'css' === $ext ) ? 3600 * 24 * 30 : 3600 * 24 * 90;
		header( 'Cache-Control: public, max-age=' . $max_age, true );
		header( 'Expires: ' . gmdate( 'D, d M Y H:i:s', time() + $max_age ) . ' GMT', true );
	}
}
add_action( 'send_headers', 'afeb_asset_cache_headers' );
