<?php
/**
 * Template Name: Txaa Ṅitkws
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();
$tx = $c['txaaPage'];

$GLOBALS['afeb_title']       = 'Txaa Ṅitkws – ' . $c['company']['name'];
$GLOBALS['afeb_description'] = $tx['lead'];

get_header();
$arrow       = '<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;flex-shrink:0;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>';
$services_href = af_echo_bay_route_link( '/services' );
?>

	<?php
	af_echo_bay_page_hero(
		array(
			'kicker'        => $tx['kicker'],
			'title'         => $tx['title'],
			'lead'          => $tx['lead'],
			'image'         => $c['images']['about'],
			'imageAlt'      => $tx['imageAlt'],
			'imagePosition' => 'center 55%',
		)
	);
	?>

	<!-- =========================== Story =========================== -->
	<section class="section bg-paper">
		<div class="shell split" style="align-items:center;">
			<div class="col-5 reveal">
				<figure class="figure-frame">
					<div class="figure-frame__media" style="border-radius:1rem;border:1px solid rgba(18,16,15,0.1);background:var(--bone);">
						<img src="<?php echo esc_url( afeb_image( $c['images']['about'] ) ); ?>" alt="<?php echo esc_attr( $tx['imageAlt'] ); ?>" loading="lazy" decoding="async" style="aspect-ratio:4/3;width:100%;object-fit:cover;" />
					</div>
					<span class="figure-frame__corner" style="bottom:-0.75rem;right:-0.75rem;left:auto;border:none;border-bottom:2px solid var(--echo);border-right:2px solid var(--echo);" aria-hidden="true"></span>
				</figure>
			</div>

			<div class="col-7">
				<div class="reveal"><span class="approach-item__bar" style="width:3.5rem;" aria-hidden="true"></span></div>
				<div class="reveal"><p class="story-quote"><?php echo esc_html( $tx['paragraph'] ); ?></p></div>

				<div class="reveal" style="margin-top:2.25rem;border-top:1px solid rgba(18,16,15,0.12);padding-top:1.75rem;">
					<span class="scope-index__label"><?php esc_html_e( 'Formed by', 'af-echo-bay' ); ?></span>
					<div style="margin-top:1rem;display:flex;flex-wrap:wrap;align-items:center;gap:1.25rem 1.25rem;">
						<span class="story-quote" style="font-size:1.08rem;font-weight:700;"><?php esc_html_e( 'AF Echo Bay Construction Group', 'af-echo-bay' ); ?></span>
						<span style="display:none;height:1.25rem;width:1px;background:var(--echo);" class="formed-sep" aria-hidden="true"></span>
						<span class="story-quote" style="font-size:1.08rem;font-weight:700;"><?php esc_html_e( 'WB Melback', 'af-echo-bay' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ===================== Areas of capability ===================== -->
	<section class="section bg-ink text-bone">
		<div class="grid-lines-light" aria-hidden="true" style="position:absolute;inset:0;opacity:0.4;"></div>
		<div class="glow" aria-hidden="true" style="right:-8rem;top:2.5rem;height:26rem;width:26rem;background:rgba(218,34,39,0.15);"></div>
		<div class="shell">
			<div class="split" style="align-items:end;justify-content:space-between;">
				<div class="col-7 reveal section-head section-head--dark">
					<p class="eyebrow text-copper"><?php echo esc_html( strtoupper( $tx['capability']['kicker'] ) ); ?></p>
					<h2 class="section-head__title"><?php echo esc_html( $tx['capability']['title'] ); ?></h2>
				</div>
				<div class="col-5 reveal" style="flex-shrink:0;">
					<a class="btn btn-ghost-light group" href="<?php echo esc_url( $services_href ); ?>">
						<?php echo esc_html( $c['homeSection']['services']['cta'] ); ?><?php echo wp_kses_post( $arrow ); ?>
					</a>
				</div>
			</div>

			<div class="grid grid--3 reveal" style="margin-top:4rem;">
				<?php $i = 0; foreach ( $tx['capability']['items'] as $item ) : $i++; ?>
					<div class="reveal txaa-cap">
						<div class="txaa-cap__head">
							<span class="txaa-cap__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
							<span class="txaa-cap__rule" aria-hidden="true"></span>
						</div>
						<h3 class="txaa-cap__title"><?php echo esc_html( $item ); ?></h3>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php af_echo_bay_cta_band( $c['homeSection']['cta'] ); ?>

<?php get_footer(); ?>
