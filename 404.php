<?php
/**
 * 404 template.
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();

$GLOBALS['afeb_title']       = __( 'Page not found', 'af-echo-bay' ) . ' – ' . $c['company']['name'];
$GLOBALS['afeb_description'] = '';

get_header();
?>

	<section class="not-found">
		<div class="grid-lines-light" aria-hidden="true" style="position:absolute;inset:0;opacity:0.5;"></div>
		<div class="glow" aria-hidden="true" style="left:-8rem;top:8rem;height:26rem;width:26rem;background:rgba(218,34,39,0.2);"></div>
		<div class="shell not-found__inner">
			<p class="eyebrow text-copper"><?php esc_html_e( 'Error 404', 'af-echo-bay' ); ?></p>
			<h1 class="not-found__title"><?php esc_html_e( 'Page not found', 'af-echo-bay' ); ?></h1>
			<p class="not-found__text"><?php esc_html_e( 'The page you were looking for isn’t here. Use the links below to find your way back.', 'af-echo-bay' ); ?></p>
			<nav class="not-found__links" aria-label="<?php esc_attr_e( 'Site pages', 'af-echo-bay' ); ?>">
				<?php foreach ( $c['nav'] as $item ) :
					$href = af_echo_bay_route_link( $item['path'] ); ?>
					<a class="not-found__link" href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				<?php endforeach; ?>
			</nav>
		</div>
	</section>

<?php get_footer(); ?>
