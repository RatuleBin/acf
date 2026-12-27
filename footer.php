<?php
/**
 * Site footer.
 *
 * @package AF_Echo_Bay
 */

$content      = af_echo_bay_content();
$company      = $content['company'];
$contact_href = af_echo_bay_route_link( '/contact' );

// Footer navigation excludes Home and Contact.
$footer_links = array_values(
	array_filter(
		$content['nav'],
		function ( $item ) {
			return '/' !== $item['path'] && '/contact' !== $item['path'];
		}
	)
);
?>
	</main><!-- /#main-content -->

	<footer class="site-footer">
		<div class="grid-lines-dark" aria-hidden="true" style="position:absolute;inset:0;"></div>
		<div class="shell site-footer__main">
			<div class="footer-brand">
				<a class="brand" href="<?php echo esc_url( af_echo_bay_route_link( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'AF Echo Bay home', 'af-echo-bay' ); ?>">
					<img class="brand__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/echo-bay-logo.png' ); ?>" alt="<?php esc_attr_e( 'AF Echo Bay Construction Group Corp. logo', 'af-echo-bay' ); ?>" width="600" height="541" />
					<span class="brand__text">
						<span class="brand__name"><?php echo esc_html( $company['name'] ); ?></span>
						<span class="brand__sub"><?php esc_html_e( 'Construction Group Corp.', 'af-echo-bay' ); ?></span>
					</span>
				</a>
				<p class="footer-brand__tagline"><?php echo esc_html( $company['footerTagline'] ); ?></p>
			</div>

			<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'af-echo-bay' ); ?>">
				<h2 class="footer-nav__head"><?php esc_html_e( 'Explore', 'af-echo-bay' ); ?></h2>
				<ul class="footer-nav__list">
					<?php foreach ( $footer_links as $item ) :
						$href = af_echo_bay_route_link( $item['path'] ); ?>
						<li>
							<a class="footer-nav__link" href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="footer-contact">
				<h2 class="footer-contact__head"><?php echo esc_html( $company['locationLabel'] ); ?></h2>
				<address class="footer-contact__addr">
					<p><strong><?php echo esc_html( $company['location'][0] ); ?></strong></p>
					<p><?php echo esc_html( $company['location'][1] ); ?></p>
				</address>

				<h2 class="footer-contact__head" style="margin-top:2rem;"><?php esc_html_e( 'Email', 'af-echo-bay' ); ?></h2>
				<a class="footer-contact__email" href="mailto:<?php echo esc_attr( $company['email'] ); ?>"><?php echo esc_html( $company['email'] ); ?></a>
			</div>
		</div>

		<div class="shell site-footer__bar">
			<div class="site-footer__bar-inner">
				<p class="site-footer__copy"><?php echo esc_html( $company['copyright'] ); ?></p>
				<a class="text-link" href="<?php echo esc_url( $contact_href ); ?>">
					<?php esc_html_e( 'Start a conversation', 'af-echo-bay' ); ?>
					<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>
				</a>
			</div>
		</div>

		<div class="site-footer__watermark" aria-hidden="true">
			<p>AF ECHO BAY</p>
		</div>
	</footer>

	<button type="button" class="back-to-top is-hidden" aria-label="<?php esc_attr_e( 'Back to top', 'af-echo-bay' ); ?>">
		<svg viewBox="0 0 16 16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="square" style="height:16px;width:16px;"><path d="M8 13V3M3.5 7.5 8 3l4.5 4.5" /></svg>
	</button>

	<?php wp_footer(); ?>
</body>
</html>
