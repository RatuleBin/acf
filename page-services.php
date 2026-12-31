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

	<!-- ================= Scope bar (sticky) ================= -->
	<div class="scope-bar" id="services-scope">
		<div class="shell scope-bar__inner">
			<span class="scope-bar__label"><?php esc_html_e( 'Scope', 'af-echo-bay' ); ?></span>
			<nav aria-label="<?php esc_attr_e( 'Service scopes', 'af-echo-bay' ); ?>">
				<ul class="scope-bar__list">
					<?php $i = 0; foreach ( $c['services'] as $service ) : $i++; ?>
						<li>
							<button type="button" class="scope-bar__link" data-target="<?php echo esc_attr( $service['slug'] ); ?>">
								<span class="scope-bar__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
								<span class="scope-bar__name"><?php echo esc_html( $service['name'] ); ?></span>
							</button>
					</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
	</div>

	<!-- ================= Services grid ================= -->
	<section class="section bg-paper">
		<div class="shell">
			<div class="services-grid">
				<?php $i = 0; foreach ( $c['services'] as $service ) : $i++; ?>
					<article class="reveal svc-card" id="<?php echo esc_attr( $service['slug'] ); ?>">
						<div class="svc-card__media">
							<img src="<?php echo esc_url( afeb_image( $service['image'] ) ); ?>" alt="<?php echo esc_attr( $service['alt'] ); ?>" loading="lazy" decoding="async" />
							<div class="svc-card__media-overlay" aria-hidden="true"></div>
							<span class="svc-card__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
						</div>
						<div class="svc-card__body">
							<div class="svc-card__head">
								<h2 class="svc-card__name"><?php echo esc_html( $service['name'] ); ?></h2>
								<span class="svc-card__count"><?php echo esc_html( sprintf( '%02d / %02d', $i, $total ) ); ?></span>
							</div>
							<p><?php echo esc_html( $service['text'] ); ?></p>
							<span class="svc-card__rule" aria-hidden="true"></span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php af_echo_bay_cta_band( $sp['cta'] ); ?>

<?php get_footer(); ?>
