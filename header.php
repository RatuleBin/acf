<?php
/**
 * Site header.
 *
 * @package AF_Echo_Bay
 */

$content      = af_echo_bay_content();
$company      = $content['company'];
$contact_href = af_echo_bay_route_link( '/contact' );

// Determine the current route slug for active navigation state.
$current_slug = '';
if ( is_front_page() ) {
	$current_slug = '';
} elseif ( is_page() ) {
	$page_obj = get_queried_object();
	if ( $page_obj ) {
		$current_slug = $page_obj->post_name;
	}
}
?>
<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="theme-color" content="#FCFCFC" />
	<script>
		// Mark JS as active before paint so CSS only hides .reveal content
		// when JavaScript is running. Content is visible by default.
		document.documentElement.classList.add( 'js' );
		// Safety net: if the main bundle fails to load, force reveals visible.
		window.__afebRevealFallback = setTimeout( function () {
			var reveals = document.querySelectorAll( '.reveal' );
			for ( var i = 0; i < reveals.length; i++ ) {
				reveals[i].classList.add( 'is-visible' );
			}
		}, 8000 );
	</script>
	<noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>
	<?php wp_head(); ?>
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/echo-bay-logo.png' ); ?>" type="image/png" />
</head>
<body <?php body_class(); ?>>
	<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'af-echo-bay' ); ?></a>

	<header class="site-header" id="site-header">
		<div class="shell site-header__inner">
			<a class="brand" href="<?php echo esc_url( af_echo_bay_route_link( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'AF Echo Bay home', 'af-echo-bay' ); ?>">
				<img class="brand__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/echo-bay-logo.png' ); ?>" alt="<?php esc_attr_e( 'AF Echo Bay Construction Group Corp. logo', 'af-echo-bay' ); ?>" width="600" height="541" />
			</a>

			<?php af_echo_bay_render_nav( $current_slug ); ?>

			<div class="header-cta">
				<a class="btn btn-primary group" href="<?php echo esc_url( $contact_href ); ?>">
					<?php esc_html_e( 'Discuss a Project', 'af-echo-bay' ); ?>
					<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>
				</a>
			</div>

			<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="mobile-navigation">
				<span class="nav-toggle__bars" aria-hidden="true">
					<span></span>
					<span></span>
				</span>
				<span class="nav-toggle__label"><?php esc_html_e( 'Menu', 'af-echo-bay' ); ?></span>
			</button>
		</div>
		<div class="scroll-progress" aria-hidden="true"></div>

		<div class="mobile-nav" id="mobile-navigation">
			<div class="shell mobile-nav__inner">
				<nav aria-label="<?php esc_attr_e( 'Mobile navigation', 'af-echo-bay' ); ?>" class="mobile-nav__list">
					<?php $i = 0; foreach ( $content['nav'] as $item ) : $i++;
						$href   = af_echo_bay_route_link( $item['path'] );
						$slug   = ltrim( $item['path'], '/' );
						$active = ( '' === $current_slug && '/' === $item['path'] ) || ( '' !== $current_slug && $slug === $current_slug ); ?>
						<a class="mobile-nav__link" href="<?php echo esc_url( $href ); ?>"<?php echo $active ? ' aria-current="page"' : ''; ?>>
							<?php echo esc_html( $item['label'] ); ?>
							<span class="mobile-nav__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</nav>

				<div class="mobile-nav__foot">
					<a class="btn btn-primary group w-full" href="<?php echo esc_url( $contact_href ); ?>">
						<?php esc_html_e( 'Discuss a Project', 'af-echo-bay' ); ?>
						<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>
					</a>
					<div class="mobile-nav__contact">
						<p class="label"><?php echo esc_html( $company['locationLabel'] ); ?></p>
						<?php foreach ( $company['location'] as $line ) : ?>
							<p><?php echo esc_html( $line ); ?></p>
						<?php endforeach; ?>
						<a class="email" href="mailto:<?php echo esc_attr( $company['email'] ); ?>"><?php echo esc_html( $company['email'] ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</header>

	<main id="main-content" tabindex="-1" class="afeb-main">
