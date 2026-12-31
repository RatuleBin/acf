<?php
/**
 * Template Name: Home
 *
 * Home page — hero, capability ticker, industries, participation,
 * services preview, approach and closing call to action.
 *
 * @package AF_Echo_Bay
 */

$GLOBALS['afeb_title']       = af_echo_bay_content()['company']['name'] . ' | Building Capacity. Creating Opportunity. Delivering Projects.';
$GLOBALS['afeb_description'] = af_echo_bay_content()['hero']['lead'];

get_header();
$c       = af_echo_bay_content();
$hero    = $c['hero'];
$home    = $c['homeSection'];
$contact = af_echo_bay_route_link( '/contact' );
$partner = af_echo_bay_route_link( '/partners' );
$about   = af_echo_bay_route_link( '/about' );
$services_href = af_echo_bay_route_link( '/services' );
$industries_href = af_echo_bay_route_link( '/industries' );

$preview_industries = array_slice( $c['industries'], 0, 3 );
$preview_services   = array_slice( $c['services'], 0, 3 );

$arrow = '<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;flex-shrink:0;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>';
?>

	<!-- ============================= Hero ============================= -->
	<section class="home-hero">
		<div class="home-hero__media" aria-hidden="true">
			<img src="<?php echo esc_url( afeb_image( $c['images']['hero'] ) ); ?>" alt="" width="1920" height="800" fetchpriority="high" decoding="async" />
		</div>
		<div class="home-hero__overlay" aria-hidden="true"></div>
		<div class="grid-lines-light home-hero__grid" aria-hidden="true"></div>

		<div class="shell home-hero__content">
			<div class="home-hero__main">
				<p class="home-hero__eyebrow" data-hero style="--hero-delay:0.05s">
					<span class="home-hero__eyebrow-dot" aria-hidden="true"></span>
					<?php echo esc_html( $hero['eyebrow'] ); ?>
				</p>
				<h1 class="home-hero__title">
					<span class="home-hero__line" data-hero style="--hero-delay:0.15s">Building Capacity<i class="home-hero__dot" aria-hidden="true">.</i></span>
					<span class="home-hero__line home-hero__line--outline" data-hero style="--hero-delay:0.28s">Creating Opportunity<i class="home-hero__dot" aria-hidden="true">.</i></span>
					<span class="home-hero__line" data-hero style="--hero-delay:0.41s">Delivering Projects<i class="home-hero__dot" aria-hidden="true">.</i></span>
				</h1>
				<p class="home-hero__lead" data-hero style="--hero-delay:0.55s"><?php echo esc_html( $hero['lead'] ); ?></p>
				<p class="home-hero__sub" data-hero style="--hero-delay:0.68s"><?php echo esc_html( $hero['sub'] ); ?></p>
				<div class="home-hero__actions" data-hero style="--hero-delay:0.82s">
					<a class="btn btn-primary group" href="<?php echo esc_url( $contact ); ?>">
						<?php echo esc_html( $hero['primary'] ); ?><?php echo wp_kses_post( $arrow ); ?>
					</a>
					<a class="btn btn-ghost-light btn-glass group" href="<?php echo esc_url( $partner ); ?>">
						<?php echo esc_html( $hero['secondary'] ); ?><?php echo wp_kses_post( $arrow ); ?>
					</a>
				</div>
			</div>
			<p class="home-hero__coords" data-hero style="--hero-delay:0.95s" aria-hidden="true">
				<?php esc_html_e( 'Gingolx, Nisga’a Nation', 'af-echo-bay' ); ?>
				<span><?php esc_html_e( '54.99° N · 129.96° W', 'af-echo-bay' ); ?></span>
			</p>
		</div>

		<div class="home-hero__foot">
			<div class="shell home-hero__foot-inner">
				<ul class="home-hero__stats">
					<li>
						<span class="home-hero__stat-num"><?php echo esc_html( sprintf( '%02d', count( $c['services'] ) ) ); ?></span>
						<span class="home-hero__stat-label"><?php esc_html_e( 'Service scopes', 'af-echo-bay' ); ?></span>
					</li>
					<li>
						<span class="home-hero__stat-num"><?php echo esc_html( sprintf( '%02d', count( $c['partners'] ) ) ); ?></span>
						<span class="home-hero__stat-label"><?php esc_html_e( 'Industry partners', 'af-echo-bay' ); ?></span>
					</li>
					<li>
						<span class="home-hero__stat-num"><?php echo esc_html( sprintf( '%02d', count( $c['industries'] ) ) ); ?></span>
						<span class="home-hero__stat-label"><?php esc_html_e( 'Core industries', 'af-echo-bay' ); ?></span>
					</li>
					<li class="home-hero__stat--place">
						<span class="home-hero__stat-num">Nisga’a</span>
						<span class="home-hero__stat-label"><?php esc_html_e( 'Territory · Northwest BC', 'af-echo-bay' ); ?></span>
					</li>
				</ul>
				<a class="home-hero__scroll" href="#industries">
					<span><?php esc_html_e( 'Scroll', 'af-echo-bay' ); ?></span>
					<span class="home-hero__scroll-line" aria-hidden="true"></span>
				</a>
			</div>
		</div>
	</section>

	<!-- ========================= Capability ticker ========================= -->
	<div class="marquee" aria-hidden="true">
		<div class="marquee__track">
			<?php foreach ( array_merge( $c['services'], $c['services'] ) as $service ) : ?>
				<span class="marquee__item"><?php echo esc_html( $service['name'] ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>

	<!-- =========================== Industries =========================== -->
	<section id="industries" class="section bg-paper">
		<div class="shell">
			<div class="split split-head">
				<div class="col-7 reveal section-head">
					<p class="eyebrow text-echo"><?php echo esc_html( $home['industries']['eyebrow'] ); ?></p>
					<h2 class="section-head__title"><?php echo esc_html( $home['industries']['title'] ); ?></h2>
					<p class="section-head__lead"><?php echo esc_html( $home['industries']['lead'] ); ?></p>
					<p class="section-head__extra"><?php echo esc_html( $c['industriesPage']['lead'] ); ?></p>
				</div>
				<div class="col-5 reveal split-head__action">
					<a class="btn btn-ghost-dark group" href="<?php echo esc_url( $industries_href ); ?>">
						<?php echo esc_html( $home['industries']['cta'] ); ?><?php echo wp_kses_post( $arrow ); ?>
					</a>
				</div>
			</div>

			<div class="grid grid--3 cards-row reveal">
				<?php $i = 0; foreach ( $preview_industries as $industry ) : $i++; ?>
					<article class="card">
						<div class="card__media">
							<img src="<?php echo esc_url( afeb_image( $industry['image'] ) ); ?>" alt="<?php echo esc_attr( $industry['alt'] ); ?>" loading="lazy" decoding="async" />
							<div class="card__media-overlay" aria-hidden="true"></div>
							<span class="card__index"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
							<h3 class="card__caption"><?php echo esc_html( $industry['name'] ); ?></h3>
						</div>
						<div class="card__body">
							<p><?php echo esc_html( $industry['short'] ); ?></p>
							<span class="card__rule" aria-hidden="true"></span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ========================= Participation ========================= -->
	<section class="section bg-ink text-bone">
		<div class="grid-lines-light" aria-hidden="true" style="position:absolute;inset:0;opacity:0.4;"></div>
		<div class="glow" aria-hidden="true" style="right:-8rem;bottom:0;height:28rem;width:28rem;background:rgba(201,139,94,0.1);"></div>
		<div class="shell split" style="align-items:center;">
			<div class="col-6 reveal">
				<figure class="figure-frame">
					<div class="figure-frame__media">
						<img src="<?php echo esc_url( afeb_image( $c['images']['about'] ) ); ?>" alt="Northwest British Columbia landscape with construction equipment beside a lake" loading="lazy" decoding="async" />
					</div>
					<span class="figure-frame__corner" aria-hidden="true"></span>
					<figcaption class="figure-frame__cap"><?php esc_html_e( 'Nisga’a Territory', 'af-echo-bay' ); ?></figcaption>
				</figure>
			</div>

			<div class="col-6">
				<div class="reveal section-head section-head--dark">
					<p class="eyebrow text-copper"><?php echo esc_html( $home['participation']['eyebrow'] ); ?></p>
					<h2 class="section-head__title"><?php echo esc_html( $home['participation']['title'] ); ?></h2>
				</div>
				<div class="participation__text">
					<?php $pi = 0; foreach ( $home['participation']['paragraphs'] as $p ) : $pi++; ?>
						<div class="reveal"><p><?php echo esc_html( $p ); ?></p></div>
					<?php endforeach; ?>
				</div>
				<div class="reveal">
					<a class="btn btn-ghost-light group" href="<?php echo esc_url( $about ); ?>">
						<?php echo esc_html( $home['participation']['cta'] ); ?><?php echo wp_kses_post( $arrow ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- ========================= Services preview ========================= -->
	<section class="section bg-bone">
		<div class="shell">
			<div class="split split-head split-head--ruled">
				<div class="col-7 reveal section-head">
					<p class="eyebrow text-echo"><?php echo esc_html( $home['services']['eyebrow'] ); ?></p>
					<h2 class="section-head__title"><?php echo esc_html( $home['services']['title'] ); ?></h2>
					<p class="section-head__lead"><?php echo esc_html( $home['services']['lead'] ); ?></p>
				</div>
				<div class="col-5 reveal split-head__action">
					<a class="btn btn-ghost-dark group" href="<?php echo esc_url( $services_href ); ?>">
						<?php echo esc_html( $home['services']['cta'] ); ?><?php echo wp_kses_post( $arrow ); ?>
					</a>
				</div>
			</div>

			<div class="grid grid--3 cards-row--lg reveal">
				<?php $i = 0; foreach ( $preview_services as $service ) : $i++; ?>
					<article class="service-card">
						<div class="service-card__media">
							<img src="<?php echo esc_url( afeb_image( $service['image'] ) ); ?>" alt="<?php echo esc_attr( $service['alt'] ); ?>" loading="lazy" decoding="async" />
							<div class="service-card__media-overlay" aria-hidden="true"></div>
							<span class="service-card__chip"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
						</div>
						<div class="service-card__body">
							<div class="service-card__head">
								<h3 class="service-card__name"><?php echo esc_html( $service['name'] ); ?></h3>
							</div>
							<p><?php echo esc_html( isset( $service['homeText'] ) ? $service['homeText'] : $service['text'] ); ?></p>
							<?php if ( ! empty( $service['tags'] ) ) : ?>
								<ul class="svc-tags" aria-label="<?php echo esc_attr( sprintf( __( 'Capability tags for %s', 'af-echo-bay' ), $service['name'] ) ); ?>">
									<?php foreach ( array_slice( $service['tags'], 0, 3 ) as $tag ) : ?>
										<li><?php echo esc_html( $tag ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<p class="service-card__foot">
								<a class="text-link" href="<?php echo esc_url( $services_href . '#' . $service['slug'] ); ?>">
									<?php esc_html_e( 'View service', 'af-echo-bay' ); ?><?php echo wp_kses_post( $arrow ); ?>
								</a>
							</p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- =========================== Approach =========================== -->
	<section class="section bg-paper">
		<div class="grid-lines-dark" aria-hidden="true" style="position:absolute;inset:0;opacity:0.7;"></div>
		<div class="shell split">
			<div class="col-5">
				<div class="reveal section-head">
					<p class="eyebrow text-echo"><?php echo esc_html( $home['approach']['eyebrow'] ); ?></p>
					<h2 class="section-head__title"><?php echo esc_html( $home['approach']['title'] ); ?></h2>
					<p class="section-head__lead"><?php echo esc_html( $home['approach']['lead'] ); ?></p>
					<?php foreach ( $home['approach']['paragraphs'] as $p ) : ?>
						<p class="section-head__extra"><?php echo esc_html( $p ); ?></p>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="col-7">
				<?php foreach ( $c['approachItems'] as $item ) : ?>
					<div class="reveal approach-item">
						<div class="approach-item__label">
							<span class="approach-item__bar" aria-hidden="true"></span>
							<p class="approach-item__meta"><?php echo esc_html( $item['index'] . ' / ' . $item['label'] ); ?></p>
							<h3 class="approach-item__title"><?php echo esc_html( $item['title'] ); ?></h3>
						</div>
						<div class="approach-item__text"><p><?php echo esc_html( $item['text'] ); ?></p></div>
					</div>
				<?php endforeach; ?>

				<div class="reveal" style="border-top:1px solid rgba(18,16,15,0.12);padding-top:2rem;">
					<h3 class="capabilities-title"><?php echo esc_html( $home['approach']['capabilitiesTitle'] ); ?></h3>
					<ul class="capabilities">
						<?php foreach ( $home['approach']['capabilities'] as $cap ) : ?>
							<li><?php echo esc_html( $cap ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		</div>
	</section>

	<!-- =========================== CTA band =========================== -->
	<?php af_echo_bay_cta_band( $home['cta'] ); ?>

<?php get_footer(); ?>
