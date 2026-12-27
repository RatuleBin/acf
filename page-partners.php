<?php
/**
 * Template Name: Partners
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();
$pp = $c['partnersPage'];

$GLOBALS['afeb_title']       = 'Partners – ' . $c['company']['name'];
$GLOBALS['afeb_description'] = $pp['lead'];

get_header();
?>

	<?php
	af_echo_bay_page_hero(
		array(
			'kicker'        => $pp['kicker'],
			'title'         => $pp['title'],
			'lead'          => $pp['lead'],
			'image'         => $c['images']['electrical'],
			'imageAlt'      => 'Electrical substation and industrial power infrastructure',
			'imagePosition' => 'center 60%',
		)
	);
	?>

	<!-- ============== Partner grid + broader capability panel ============== -->
	<section class="section bg-paper">
		<div class="shell">
			<div class="grid grid--2">
				<?php $i = 0; foreach ( $c['partners'] as $partner ) : $i++; ?>
					<div class="reveal">
						<article class="partner-card">
							<div class="partner-card__head">
								<span class="partner-card__num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
								<span class="partner-card__diamond" aria-hidden="true"></span>
							</div>
							<h2 class="partner-card__name"><?php echo esc_html( $partner['name'] ); ?></h2>
							<p class="partner-card__text"><?php echo esc_html( $partner['text'] ); ?></p>
							<ul class="partner-card__caps">
								<?php foreach ( $partner['capabilities'] as $cap ) : ?>
									<li class="partner-card__cap"><?php echo esc_html( $cap ); ?></li>
								<?php endforeach; ?>
							</ul>
						</article>
					</div>
				<?php endforeach; ?>

				<!-- Broader capability — completes the grid -->
				<div class="reveal">
					<article class="broader-panel">
						<div class="grid-lines-light" aria-hidden="true" style="position:absolute;inset:0;opacity:0.5;"></div>
						<div class="glow" aria-hidden="true" style="right:-5rem;top:-5rem;height:16rem;width:16rem;background:rgba(218,34,39,0.25);"></div>
						<div style="position:relative;">
							<p class="eyebrow text-copper"><?php echo esc_html( $pp['broader']['eyebrow'] ); ?></p>
							<h2 class="broader-panel__title"><?php echo esc_html( $pp['broader']['title'] ); ?></h2>
						</div>
						<p class="broader-panel__text" style="position:relative;"><?php echo esc_html( $pp['broader']['text'] ); ?></p>
					</article>
				</div>
			</div>
		</div>
	</section>

	<?php af_echo_bay_cta_band( $c['homeSection']['cta'] ); ?>

<?php get_footer(); ?>
