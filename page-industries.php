<?php
/**
 * Template Name: Industries
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();
$ip = $c['industriesPage'];

$GLOBALS['afeb_title']       = 'Industries – ' . $c['company']['name'];
$GLOBALS['afeb_description'] = $ip['lead'];

get_header();
$arrow       = '<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;flex-shrink:0;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>';
$contact_href = af_echo_bay_route_link( '/contact' );
?>

	<?php
	af_echo_bay_page_hero(
		array(
			'title'         => $ip['title'],
			'lead'          => $ip['lead'],
			'image'         => $c['images']['pipeline'],
			'imageAlt'      => 'Pipeline and transmission infrastructure in a Northwest BC mountain landscape',
			'imagePosition' => 'center 55%',
		)
	);
	?>

	<!-- ======================= Discuss a Project CTA ======================= -->
	<section class="section bg-ink section--tight">
		<div class="shell" style="display:flex;flex-direction:column;align-items:center;gap:1.25rem;text-align:center;">
			<p class="eyebrow text-copper reveal"><?php esc_html_e( 'START A CONVERSATION', 'af-echo-bay' ); ?></p>
			<h2 class="reveal" style="font-family:var(--font-display);font-size:clamp(1.5rem,3vw,2rem);font-weight:700;line-height:1.2;letter-spacing:-0.025em;color:var(--bone);max-width:48rem;"><?php esc_html_e( 'Have an industrial project in mind?', 'af-echo-bay' ); ?></h2>
			<div class="reveal">
				<a class="btn btn-primary group" href="<?php echo esc_url( $contact_href ); ?>" style="width:auto;">
					<?php esc_html_e( 'Discuss a Project', 'af-echo-bay' ); ?><?php echo wp_kses_post( $arrow ); ?>
				</a>
			</div>
		</div>
	</section>

	<!-- ======================= Industry sectors ======================= -->
	<section class="section bg-paper">
		<div class="shell">
			<div class="grid grid--2">
				<?php $i = 0; foreach ( $c['industries'] as $industry ) : $i++; ?>
					<div class="reveal">
						<article class="card">
							<div class="card__media">
								<img src="<?php echo esc_url( afeb_image( $industry['image'] ) ); ?>" alt="<?php echo esc_attr( $industry['alt'] ); ?>" loading="lazy" decoding="async" />
								<div class="card__media-overlay" aria-hidden="true" style="background:linear-gradient(to top, rgba(18,16,15,0.6), rgba(18,16,15,0.05) 50%, transparent);"></div>
								<span class="card__index" style="display:inline-flex;align-items:center;gap:0.75rem;"><span style="display:inline-block;height:1px;width:1.5rem;background:var(--echo);" aria-hidden="true"></span><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
							</div>
							<div class="card__body" style="justify-content:flex-start;">
								<h2 class="section-head__title" style="font-size:clamp(1.65rem,3vw,2rem);"><?php echo esc_html( $industry['name'] ); ?></h2>
								<p style="margin-top:1rem;max-width:40rem;"><?php echo esc_html( $industry['long'] ); ?></p>
								<span class="card__rule" style="margin-top:1.75rem;" aria-hidden="true"></span>
							</div>
						</article>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ===================== Regional connection ===================== -->
	<section class="section bg-bone">
		<div class="shell split" style="align-items:center;">
			<div class="col-5">
				<div class="reveal section-head">
					<p class="eyebrow text-echo"><?php echo esc_html( $ip['regional']['eyebrow'] ); ?></p>
					<h2 class="section-head__title"><?php echo esc_html( $ip['regional']['title'] ); ?></h2>
					<p class="section-head__lead"><?php echo esc_html( $ip['regional']['text'] ); ?></p>
				</div>
				<div class="reveal">
					<a class="btn btn-ink group" href="<?php echo esc_url( $contact_href ); ?>">
						<?php echo esc_html( $c['homeSection']['cta']['action'] ); ?><?php echo wp_kses_post( $arrow ); ?>
					</a>
				</div>
			</div>

			<div class="col-7 reveal">
				<?php af_echo_bay_region_map(); ?>
			</div>
		</div>
	</section>

	<?php af_echo_bay_cta_band( $c['homeSection']['cta'] ); ?>

<?php get_footer(); ?>
