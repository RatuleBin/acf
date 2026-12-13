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

	$loading = 'eager' === $attributes['loading'] ? 'eager' : 'lazy';
	$class   = sanitize_html_class( $attributes['class'] );
	$priority = 'eager' === $loading ? ' fetchpriority="high"' : '';

	return sprintf(
		'<figure class="eb-media %1$s"><img src="%2$s" alt="%3$s" width="%4$d" height="%5$d" loading="%6$s" decoding="async"%7$s></figure>',
		esc_attr( $class ),
		esc_url( get_theme_file_uri( '/assets/images/' . $file ) ),
		esc_attr( $attributes['alt'] ),
		absint( $image[0] ),
		absint( $image[1] ),
		esc_attr( $loading ),
		$priority
	);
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

/** Seed pages and migrate blank starter pages to editable block content. */
function af_echo_bay_create_starter_pages() {
	if ( 2 <= (int) get_option( 'af_echo_bay_starter_content_version', 0 ) ) {
		return;
	}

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
		update_option( 'af_echo_bay_starter_content_version', 2 );
	}
}

/**
 * Theme updates do not fire after_switch_theme. Check for missing starter pages on
 * an administrator dashboard visit as well, then stop after successful setup.
 */
function af_echo_bay_maybe_create_starter_pages() {
	if ( current_user_can( 'manage_options' ) ) {
		af_echo_bay_create_starter_pages();
	}
}
add_action( 'after_switch_theme', 'af_echo_bay_create_starter_pages' );
add_action( 'admin_init', 'af_echo_bay_maybe_create_starter_pages' );
