<?php
/**
 * Template Name: About
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();
$about = $c['aboutPage'];

$GLOBALS['afeb_title']       = 'About – ' . $c['company']['name'];
$GLOBALS['afeb_description'] = $about['lead'];

get_header();
$arrow       = '<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;flex-shrink:0;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>';
$txaa_href   = af_echo_bay_route_link( '/txaa-nitkws' );
$contact_href = af_echo_bay_route_link( '/contact' );
?>

	<?php
	af_echo_bay_page_hero(
		array(
			'kicker'        => $about['kicker'],
			'title'         => $about['title'],
			'lead'          => $about['lead'],
			'image'         => $c['images']['about'],
			'imageAlt'      => $about['imageAlt'],
			'imagePosition' => 'center 55%',
		)
	);
	?>

	<!-- =========================== Story =========================== -->
	<section class="section bg-paper">
		<div class="shell split">
			<div class="col-7">
				<div class="reveal"><span class="approach-item__bar" style="width:3.5rem;" aria-hidden="true"></span></div>
				<div class="reveal"><p class="story-quote"><?php echo esc_html( $about['paragraphs'][0] ); ?></p></div>
				<div class="reveal story-body"><p><?php echo esc_html( $about['paragraphs'][1] ); ?></p></div>
			</div>

			<div class="col-5 reveal">
				<aside class="aside-panel">
					<div class="glow" aria-hidden="true" style="right:-4rem;top:-4rem;height:14rem;width:14rem;background:rgba(218,34,39,0.25);"></div>
					<div style="position:relative;">
						<p class="eyebrow text-copper"><?php echo esc_html( $c['txaaPage']['kicker'] ); ?></p>
						<h2 class="aside-panel__title"><?php echo esc_html( $c['txaaPage']['title'] ); ?></h2>
					</div>
					<div style="position:relative;">
						<span class="aside-panel__rule" aria-hidden="true"></span>
						<a class="text-link text-bone" href="<?php echo esc_url( $txaa_href ); ?>" style="margin-top:1.5rem;color:var(--bone);transition:color .3s;">
							<?php esc_html_e( 'Explore Txaa Ṅitkws', 'af-echo-bay' ); ?><?php echo wp_kses_post( $arrow ); ?>
						</a>
					</div>
				</aside>
			</div>
		</div>
	</section>

	<!-- ========================= What we bring ========================= -->
	<section class="section bg-ink text-bone">
		<div class="grid-lines-light" aria-hidden="true" style="position:absolute;inset:0;opacity:0.4;"></div>
		<div class="glow" aria-hidden="true" style="left:-8rem;top:8rem;height:26rem;width:26rem;background:rgba(201,139,94,0.1);"></div>
		<div class="shell split">
			<div class="col-5">
				<div class="reveal section-head section-head--dark" style="position:sticky;top:7rem;">
					<p class="eyebrow text-copper"><?php echo esc_html( strtoupper( $about['bring']['kicker'] ) ); ?></p>
					<h2 class="section-head__title"><?php echo esc_html( $about['bring']['title'] ); ?></h2>
				</div>
			</div>

			<div class="col-7">
				<ul class="bring-list">
					<?php $i = 0; foreach ( $about['bring']['items'] as $item ) : $i++; ?>
						<li class="reveal bring-item">
							<span class="bring-item__check" aria-hidden="true">
								<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" style="height:14px;width:14px;"><path d="M2.5 8.4 6.2 12l7.3-8.2" /></svg>
							</span>
							<span class="bring-item__text"><?php echo esc_html( $item ); ?></span>
							<span class="bring-item__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<div class="reveal" style="border-top:1px solid rgba(239,236,230,0.1);"></div>
			</div>
		</div>
	</section>

	<!-- ========================= Our approach ========================= -->
	<section class="section bg-bone">
		<div class="shell split">
			<div class="col-5">
				<div class="reveal"><p class="eyebrow text-echo"><?php echo esc_html( strtoupper( $about['approach']['kicker'] ) ); ?></p></div>
				<div class="reveal">
					<h2 class="section-head__title"><?php echo esc_html( $about['approach']['title'] ); ?></h2>
				</div>
				<div class="reveal"><span class="approach-item__bar" style="width:3.5rem;margin-top:2rem;" aria-hidden="true"></span></div>
			</div>

			<div class="col-7">
				<div class="reveal"><p class="story-quote" style="font-size:clamp(1.35rem,3vw,1.6rem);"><?php echo esc_html( $about['approach']['paragraphs'][0] ); ?></p></div>
				<div class="reveal story-body"><p><?php echo esc_html( $about['approach']['paragraphs'][1] ); ?></p></div>
			</div>
		</div>
	</section>

	<?php af_echo_bay_cta_band( $c['homeSection']['cta'] ); ?>

<?php get_footer(); ?>
