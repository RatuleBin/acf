<?php
/**
 * AF Echo Bay theme setup and theme-native image helper.
 *
 * @package AF_Echo_Bay
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function af_echo_bay_theme_setup() {
	load_theme_textdomain( 'af-echo-bay', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 240, 'width' => 360, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'style.css', 'assets/css/site.css' ) );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'af-echo-bay' ), 'footer' => __( 'Footer navigation', 'af-echo-bay' ) ) );
}
add_action( 'after_setup_theme', 'af_echo_bay_theme_setup' );

function af_echo_bay_theme_assets() {
	$theme = wp_get_theme();
	wp_enqueue_style( 'af-echo-bay', get_stylesheet_uri(), array(), $theme->get( 'Version' ) );
	wp_enqueue_style( 'af-echo-bay-site', get_theme_file_uri( '/assets/css/site.css' ), array( 'af-echo-bay' ), $theme->get( 'Version' ) );
	wp_enqueue_script( 'af-echo-bay-navigation', get_theme_file_uri( '/assets/js/navigation.js' ), array(), $theme->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'af_echo_bay_theme_assets' );

/** Render an image from this theme, keeping paths independent of the install folder name. */
function af_echo_bay_image_shortcode( $attributes ) {
	$attributes = shortcode_atts(
		array(
			'file'    => '',
			'alt'     => '',
			'class'   => '',
			'loading' => 'lazy',
		),
		$attributes,
		'echo_bay_image'
	);

	$allowed_images = array(
		'af-echo-bay-hero.png',
		'about-northwest-bc.webp',
		'crane-heavy-lift.webp',
		'water-management-dewatering.webp',
		'electrical-instrumentation.webp',
		'millwright-mechanical.webp',
		'heavy-civil-quarry.webp',
		'structural-steel-rebar.webp',
		'pipeline-transmission.webp',
		'environmental-water-treatment.webp',
		'contact-northwest-bc.webp',
	);
	$file = sanitize_file_name( wp_basename( $attributes['file'] ) );
	if ( ! in_array( $file, $allowed_images, true ) ) {
		return '';
	}

	$path = get_theme_file_path( '/assets/images/' . $file );
	if ( ! is_file( $path ) ) {
		return '';
	}
	$image = getimagesize( $path );
	if ( ! $image ) {
		return '';
	}

	$loading  = 'eager' === $attributes['loading'] ? 'eager' : 'lazy';
	$class    = sanitize_html_class( $attributes['class'] );
	$priority = 'eager' === $loading ? ' fetchpriority="high"' : '';
	$img      = sprintf(
		'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" loading="%5$s" decoding="async"%6$s>',
		esc_url( get_theme_file_uri( '/assets/images/' . $file ) ),
		esc_attr( $attributes['alt'] ),
		absint( $image[0] ),
		absint( $image[1] ),
		esc_attr( $loading ),
		$priority
	);

	// Serve the lossless WebP banner where supported, retaining the approved PNG fallback.
	if ( 'png' === strtolower( pathinfo( $file, PATHINFO_EXTENSION ) ) ) {
		$webp_file = pathinfo( $file, PATHINFO_FILENAME ) . '.webp';
		$webp_path = get_theme_file_path( '/assets/images/' . $webp_file );
		if ( is_file( $webp_path ) ) {
			$img = sprintf(
				'<picture><source srcset="%1$s" type="image/webp">%2$s</picture>',
				esc_url( get_theme_file_uri( '/assets/images/' . $webp_file ) ),
				$img
			);
		}
	}

	return sprintf( '<figure class="eb-media %1$s">%2$s</figure>', esc_attr( $class ), $img );
}
add_shortcode( 'echo_bay_image', 'af_echo_bay_image_shortcode' );

/** Treat empty Gutenberg wrappers as blank while preserving authored text and media. */
function af_echo_bay_page_content_is_blank( $content ) {
	$content_without_block_comments = preg_replace( '/<!--.*?-->/s', '', (string) $content );
	$has_media = preg_match( '/<(img|video|audio|iframe|svg|figure)\b/i', $content );
	$has_shortcode = preg_match( '/\[(gallery|video|audio|embed|echo_bay_image)\b/i', $content );
	$plain_text = trim( wp_strip_all_tags( $content_without_block_comments ) );

	return '' === $plain_text && ! $has_media && ! $has_shortcode;
}

/** Detect media-only starter pages so text can be added without discarding existing media. */
function af_echo_bay_page_content_is_media_only( $content ) {
	$content_without_block_comments = preg_replace( '/<!--.*?-->/s', '', (string) $content );
	$has_media = preg_match( '/<(img|video|audio|iframe|svg|figure)\b/i', $content );
	$has_media = $has_media || preg_match( '/<!--\s*wp:(image|gallery|cover|media-text|depicter)\b/i', $content );
	$has_media = $has_media || preg_match( '/\[(gallery|depicter|smartslider3)\b/i', $content );
	$has_media = $has_media || preg_match( '/(?:background(?:-image)?\s*:|url\s*\()/i', $content );
	$plain_text = trim( wp_strip_all_tags( $content_without_block_comments ) );

	return '' === $plain_text && (bool) $has_media;
}

/** Read the bundled WordPress block content for one of the approved starter page slugs. */
function af_echo_bay_get_starter_page_content( $slug ) {
	$allowed_slugs = array( 'home', 'about', 'services', 'industries', 'partners', 'txaa-nitkws', 'contact' );
	if ( ! in_array( $slug, $allowed_slugs, true ) ) {
		return '';
	}

	$path = get_theme_file_path( '/starter-content/' . $slug . '.html' );
	if ( ! is_readable( $path ) ) {
		return '';
	}

	$content = file_get_contents( $path );
	return is_string( $content ) ? trim( $content ) : '';
}

/** Identify an untouched legacy Home page even if WordPress normalized its block markup. */
function af_echo_bay_is_legacy_home_content( $content, $legacy_hashes ) {
	if ( in_array( hash( 'sha256', trim( $content ) ), $legacy_hashes, true ) ) {
		return true;
	}

	$charset    = get_bloginfo( 'charset' );
	$plain_text = html_entity_decode(
		wp_strip_all_tags( $content ),
		ENT_QUOTES | ENT_HTML5,
		$charset ? $charset : 'UTF-8'
	);
	$plain_text = preg_replace( '/\\s+/u', ' ', $plain_text );
	if ( ! is_string( $plain_text ) ) {
		return false;
	}

	// Require the full distinct legacy Home content signature, not a single phrase.
	$required_markers = array(
		'Building Capacity. Creating Opportunity. Delivering Projects.',
		'Local Relationships. Proven Industry Capability.',
		'Our Business Services Include:',
		'Heavy Civil & Infrastructure',
		'Electrical & Instrumentation',
		'Water Management & Dewatering',
		'Crane, Rigging & Heavy Lift',
		'Millwright, Welding & Mechanical Services',
		'Reinforcing Steel & Concrete Support',
		'Industrial Coatings, Fireproofing & Insulation',
		'Environmental, Remediation & Waste Management',
		'Pipeline & Transmission Infrastructure',
		'Quarry, Aggregate, Roads & Rail',
		'Equipment, Logistics & Site Services',
		'Workforce & Industrial Support',
		'Industries We Support',
		'Meaningful Indigenous Participation',
		'Have a project in mind?',
	);

	foreach ( $required_markers as $marker ) {
		if ( false === strpos( $plain_text, $marker ) ) {
			return false;
		}
	}

	return true;
}

/** Seed missing pages and apply guarded starter-content upgrades. */
function af_echo_bay_create_starter_pages() {
	if ( 7 <= (int) get_option( 'af_echo_bay_starter_content_version', 0 ) ) {
		return;
	}

	// These fingerprints cover untouched starter content shipped in previous releases.
	$legacy_home_content_hashes = array(
		'7770ebc24ef6a23ab5af6728e2d9aa5b0092aeda4f8c0670d5f2b26908059133', // v1.1.2.
		'e6fb23914ad3e96c9753a1063e9cae941ad58e63aff80418725fd041ee34493d', // v1.2.
		'4ab26cd94ee4d4c5206e6eb477ff060961ef0c6f85f3dfc02bf48b49dd9f481d', // v1.3.1.
		'cc59ee5409f825534544fcabc4683e827cc995084c6f0ea4d4ccc84fe9bd7538', // v1.3.3.
	);

	$pages = array(
		'home'        => 'Home',
		'about'       => 'About',
		'services'    => 'Services',
		'industries'  => 'Industries',
		'partners'    => 'Partners',
		'txaa-nitkws' => 'Txaa Ṅitkws',
		'contact'     => 'Contact',
	);
	$home_id = 0;
	$complete = true;

	foreach ( $pages as $slug => $title ) {
		$content = af_echo_bay_get_starter_page_content( $slug );
		if ( '' === $content ) {
			$complete = false;
			continue;
		}

		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page && 'txaa-nitkws' === $slug ) {
			// Normalize the existing public slug while WordPress retains its old-slug redirect.
			$legacy_page = get_page_by_path( 'txaanitkws', OBJECT, 'page' );
			if ( $legacy_page ) {
				$rename_result = wp_update_post(
					array(
						'ID'        => (int) $legacy_page->ID,
						'post_name' => $slug,
					),
					true
				);
				if ( is_wp_error( $rename_result ) || ! $rename_result ) {
					$complete = false;
					continue;
				}
				$page = get_post( (int) $legacy_page->ID );
			}
		}
		if ( $page ) {
			$page_id = (int) $page->ID;
			if ( 'home' === $slug ) {
				$home_id = $page_id;
			}

			// Only restore pages that are blank; never replace existing editor content.
			if ( af_echo_bay_page_content_is_blank( $page->post_content ) ) {
				$result = wp_update_post(
					array(
						'ID'           => $page_id,
						'post_content' => $content,
					),
					true
				);
				if ( is_wp_error( $result ) || ! $result ) {
					$complete = false;
				}
			} elseif (
				'home' === $slug
				&& af_echo_bay_is_legacy_home_content( $page->post_content, $legacy_home_content_hashes )
			) {
				// Save a revision before replacing recognized legacy Home starter content.
				if ( function_exists( 'wp_save_post_revision' ) ) {
					wp_save_post_revision( $page_id );
				}
				$result = wp_update_post(
					array(
						'ID'           => $page_id,
						'post_content' => $content,
					),
					true
				);
				if ( is_wp_error( $result ) || ! $result ) {
					$complete = false;
				}
			} elseif (
				'partners' === $slug
				&& af_echo_bay_page_content_is_media_only( $page->post_content )
				&& false === strpos( $page->post_content, 'af-echo-bay-partner-details-v1' )
			) {
				// Keep the existing logo/media block and add readable, editable partner copy after it.
				$combined_content = rtrim( $page->post_content ) . "\n<!-- af-echo-bay-partner-details-v1 -->\n" . $content;
				$result = wp_update_post(
					array(
						'ID'           => $page_id,
						'post_content' => $combined_content,
					),
					true
				);
				if ( is_wp_error( $result ) || ! $result ) {
					$complete = false;
				}
			}
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $content,
			),
			true
		);
		if ( is_wp_error( $page_id ) || ! $page_id ) {
			$complete = false;
			continue;
		}
		if ( 'home' === $slug ) {
			$home_id = (int) $page_id;
		}
	}

	if ( $home_id && 'posts' === get_option( 'show_on_front' ) && ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	if ( $complete ) {
		update_option( 'af_echo_bay_starter_pages_seeded', 1 );
		update_option( 'af_echo_bay_starter_content_version', 7 );
	}
}

/**
 * Theme updates do not fire after_switch_theme. Run guarded migrations for an
 * authenticated administrator on the dashboard or front end, then stop after setup.
 */
function af_echo_bay_maybe_create_starter_pages() {
	if ( current_user_can( 'manage_options' ) ) {
		af_echo_bay_create_starter_pages();
	}
}
add_action( 'after_switch_theme', 'af_echo_bay_create_starter_pages' );
add_action( 'init', 'af_echo_bay_maybe_create_starter_pages', 20 );
