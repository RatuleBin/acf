<?php
/**
 * Template Name: Services
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();
$sp = $c['servicesPage'];

$GLOBALS['afeb_title']       = 'Services – ' . $c['company']['name'];
$GLOBALS['afeb_description'] = $sp['lead'];

get_header();
$arrow       = '<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;flex-shrink:0;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>';
$contact_href = af_echo_bay_route_link( '/contact' );
$total = count( $c['services'] );
?>

	<?php
	af_echo_bay_page_hero(
		array(
			'eyebrow'        => $sp['eyebrow'],
			'title'          => $sp['title'],
			'lead'           => $sp['lead'],
			'image'          => $c['images']['quarry'],
			'imageAlt'       => 'Heavy civil construction equipment at a Northwest BC site',
			'imagePosition'  => 'center 60%',
		)
	);
	?>

	<!-- ================= Scope index + capability rows ================= -->
	<section class="section bg-paper section--tight">
		<div class="shell split" style="gap:3rem;align-items:start;">
			<!-- Scope index (desktop sticky) -->
			<aside class="col-4 reveal scope-index">
				<p class="scope-index__label"><?php esc_html_e( 'Scope Index', 'af-echo-bay' ); ?></p>
				<nav aria-label="<?php esc_attr_e( 'Service scopes', 'af-echo-bay' ); ?>">
					<ul class="scope-index__list">
						<?php $i = 0; foreach ( $c['services'] as $service ) : $i++; ?>
							<li>
								<button type="button" class="scope-index__link" data-target="<?php echo esc_attr( $service['slug'] ); ?>">
									<span class="scope-index__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
									<span class="scope-index__name"><?php echo esc_html( $service['name'] ); ?></span>
								</button>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
				<div style="margin-top:2rem;border-top:1px solid rgba(18,16,15,0.12);padding-top:1.5rem;">
					<a class="text-link" href="<?php echo esc_url( $contact_href ); ?>">
						<?php esc_html_e( 'Discuss a Project', 'af-echo-bay' ); ?><?php echo wp_kses_post( $arrow ); ?>
					</a>
				</div>
			</aside>

			<!-- Capability rows -->
			<div class="col-8">
				<?php $i = 0; foreach ( $c['services'] as $service ) : $i++; ?>
					<article class="reveal service-row" id="<?php echo esc_attr( $service['slug'] ); ?>">
						<div class="service-row__text">
							<div class="service-row__head">
								<span class="service-row__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
								<span class="service-row__rule" aria-hidden="true"></span>
							</div>
							<h2 class="service-row__title"><?php echo esc_html( $service['name'] ); ?></h2>
							<p><?php echo esc_html( $service['text'] ); ?></p>
						</div>
						<div class="service-row__media">
							<img src="<?php echo esc_url( afeb_image( $service['image'] ) ); ?>" alt="<?php echo esc_attr( $service['alt'] ); ?>" loading="lazy" decoding="async" />
							<div class="service-row__media-overlay" aria-hidden="true"></div>
							<span class="service-row__count"><?php echo esc_html( sprintf( '%02d / %02d', $i, $total ) ); ?></span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php af_echo_bay_cta_band( $sp['cta'] ); ?>

<?php get_footer(); ?>
