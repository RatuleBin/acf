<?php
/**
 * Template Name: Services
 *
 * Services page — intro hero with capability stats, a searchable scope
 * index, a filterable card grid (featured first scope + closing CTA
 * tile) and a short "how engagement works" strip.
 *
 * @package AF_Echo_Bay
 */

$c         = af_echo_bay_content();
$sp        = $c['servicesPage'];
$contact   = af_echo_bay_route_link( '/contact' );
$arrow     = '<svg class="btn-arrow" viewBox="0 0 20 10" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="square" style="height:9px;width:18px;flex-shrink:0;"><path d="M0 5h18M13.6 1 18 5l-4.4 4" /></svg>';

$GLOBALS['afeb_title']       = 'Services – ' . $c['company']['name'];
$GLOBALS['afeb_description'] = $sp['lead'];

get_header();
$total = count( $c['services'] );

// Hero aside: capability counts derived from the content store, so the
// numbers can never drift out of sync with the cards below.
$hero_stats = '
	<dl class="page-hero__stats">
		<div>
			<dt>' . esc_html__( 'Service scopes', 'af-echo-bay' ) . '</dt>
			<dd>' . esc_html( sprintf( '%02d', $total ) ) . '</dd>
		</div>
		<div>
			<dt>' . esc_html__( 'Industry partners', 'af-echo-bay' ) . '</dt>
			<dd>' . esc_html( sprintf( '%02d', count( $c['partners'] ) ) ) . '</dd>
		</div>
		<div>
			<dt>' . esc_html__( 'Core industries', 'af-echo-bay' ) . '</dt>
			<dd>' . esc_html( sprintf( '%02d', count( $c['industries'] ) ) ) . '</dd>
		</div>
	</dl>';

af_echo_bay_page_hero(
	array(
		'eyebrow'       => $sp['eyebrow'],
		'title'         => $sp['title'],
		'lead'          => $sp['lead'],
		'image'         => $c['images']['quarry'],
		'imageAlt'      => '',
		'imagePosition' => 'center 60%',
		'aside'         => $hero_stats,
	)
);
?>

	<!-- ===================== Intro + search ===================== -->
	<section class="services-intro" aria-labelledby="services-intro-title">
		<div class="shell services-intro__inner">
			<div class="reveal">
				<p class="eyebrow text-echo"><?php echo esc_html( $sp['intro']['eyebrow'] ); ?></p>
				<h2 class="services-intro__title" id="services-intro-title"><?php echo esc_html( $sp['intro']['title'] ); ?></h2>
				<p class="services-intro__text"><?php echo esc_html( $sp['intro']['text'] ); ?></p>
			</div>

			<div class="svc-search reveal">
				<label class="form-label" for="svc-search"><?php echo esc_html( $sp['search']['label'] ); ?></label>
				<div class="svc-search__field">
					<svg class="svc-search__icon" viewBox="0 0 20 20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"><circle cx="9" cy="9" r="6.5" /><path d="m14 14 4.5 4.5" /></svg>
					<input class="svc-search__input" id="svc-search" name="svc-search" type="search" autocomplete="off" placeholder="<?php echo esc_attr( $sp['search']['placeholder'] ); ?>" aria-describedby="svc-search-hint svc-search-count" />
					<button type="button" class="svc-search__clear" data-svc-clear aria-label="<?php echo esc_attr( $sp['search']['clear'] ); ?>" hidden>
						<svg viewBox="0 0 14 14" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" style="height:12px;width:12px;"><path d="M2 2l10 10M12 2L2 12" /></svg>
					</button>
				</div>
				<p class="svc-search__hint" id="svc-search-hint"><?php echo esc_html( $sp['search']['hint'] ); ?></p>
				<p class="svc-search__count" id="svc-search-count" role="status" aria-live="polite">
					<?php echo esc_html( sprintf( __( 'Showing all %d scopes', 'af-echo-bay' ), $total ) ); ?>
				</p>
			</div>
		</div>
	</section>

	<!-- ================= Scope bar (sticky) ================= -->
	<div class="scope-bar" id="services-scope">
		<div class="shell scope-bar__inner">
			<span class="scope-bar__label"><?php esc_html_e( 'Scope index', 'af-echo-bay' ); ?></span>
			<span class="scope-bar__count" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $total ) ); ?></span>
			<nav aria-label="<?php esc_attr_e( 'Service scopes', 'af-echo-bay' ); ?>">
				<ul class="scope-bar__list">
					<?php $i = 0; foreach ( $c['services'] as $service ) : $i++; ?>
						<li>
							<button type="button" class="scope-bar__link" data-target="<?php echo esc_attr( $service['slug'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Jump to %s', 'af-echo-bay' ), $service['name'] ) ); ?>">
								<span class="scope-bar__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
								<span class="scope-bar__name"><?php echo esc_html( $service['name'] ); ?></span>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
	</div>

	<!-- ================= Services grid ================= -->
	<section class="section bg-paper services-section">
		<div class="shell">
			<div class="services-grid" id="services-grid">
				<?php $i = 0; foreach ( $c['services'] as $service ) : $i++;
					$featured   = ( 1 === $i );
					$search_src = strtolower( $service['name'] . ' ' . $service['text'] . ' ' . ( isset( $service['tags'] ) ? implode( ' ', $service['tags'] ) : '' ) );
				?>
					<article class="reveal svc-card<?php echo $featured ? ' svc-card--featured' : ''; ?>" id="<?php echo esc_attr( $service['slug'] ); ?>" data-search="<?php echo esc_attr( $search_src ); ?>">
						<div class="svc-card__media">
							<img src="<?php echo esc_url( afeb_image( $service['image'] ) ); ?>" alt="<?php echo esc_attr( $service['alt'] ); ?>" loading="lazy" decoding="async" />
							<div class="svc-card__media-overlay" aria-hidden="true"></div>
							<span class="svc-card__num"><span aria-hidden="true"></span><?php echo esc_html( sprintf( '%02d', $i ) ); ?><?php echo $featured ? '<em class="svc-card__featured-tag">' . esc_html__( 'Start here', 'af-echo-bay' ) . '</em>' : ''; ?></span>
						</div>
						<div class="svc-card__body">
							<div class="svc-card__head">
								<h2 class="svc-card__name"><?php echo esc_html( $service['name'] ); ?></h2>
								<span class="svc-card__count" aria-hidden="true"><?php echo esc_html( sprintf( '%02d / %02d', $i, $total ) ); ?></span>
							</div>
							<p><?php echo esc_html( $service['text'] ); ?></p>
							<?php if ( ! empty( $service['tags'] ) ) : ?>
								<ul class="svc-tags" aria-label="<?php echo esc_attr( sprintf( __( 'Capability tags for %s', 'af-echo-bay' ), $service['name'] ) ); ?>">
									<?php foreach ( $service['tags'] as $tag ) : ?>
										<li><?php echo esc_html( $tag ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<div class="svc-card__foot">
								<span class="svc-card__rule" aria-hidden="true"></span>
								<a class="svc-card__cta" href="<?php echo esc_url( add_query_arg( 'service', $service['name'], $contact ) ); ?>">
									<?php echo esc_html( $sp['cardCta'] ); ?><?php echo wp_kses_post( $arrow ); ?>
								</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>

				<!-- Closing tile: fills the final grid cell (11 scopes in a
				     3-column grid) and gives searches a way forward. -->
				<article class="svc-cta-tile" id="svc-cta-tile">
					<div class="grid-lines-light" aria-hidden="true"></div>
					<div class="svc-cta-tile__body">
						<p class="eyebrow text-copper"><?php echo esc_html( $sp['ctaTile']['eyebrow'] ); ?></p>
						<h2 class="svc-cta-tile__title"><?php echo esc_html( $sp['ctaTile']['title'] ); ?></h2>
						<p class="svc-cta-tile__text"><?php echo esc_html( $sp['ctaTile']['text'] ); ?></p>
						<a class="btn btn-primary group" href="<?php echo esc_url( $contact ); ?>">
							<?php echo esc_html( $sp['ctaTile']['action'] ); ?><?php echo wp_kses_post( $arrow ); ?>
						</a>
					</div>
				</article>
			</div>

			<div class="svc-empty" id="svc-empty" hidden>
				<h2 class="svc-empty__title"><?php echo esc_html( $sp['search']['emptyTitle'] ); ?></h2>
				<p class="svc-empty__text"><?php echo esc_html( $sp['search']['emptyText'] ); ?></p>
				<button type="button" class="btn btn-ghost-dark" data-svc-clear><?php echo esc_html( $sp['search']['clear'] ); ?></button>
			</div>
		</div>
	</section>

	<!-- ==================== How engagement works ==================== -->
	<section class="section bg-bone engage" aria-labelledby="engage-title">
		<div class="shell">
			<div class="reveal section-head engage__head">
				<p class="eyebrow text-echo"><?php echo esc_html( $sp['engage']['eyebrow'] ); ?></p>
				<h2 class="section-head__title" id="engage-title"><?php echo esc_html( $sp['engage']['title'] ); ?></h2>
				<p class="section-head__lead"><?php echo esc_html( $sp['engage']['text'] ); ?></p>
			</div>
			<ol class="engage__steps">
				<?php $s = 0; foreach ( $sp['engage']['steps'] as $step ) : $s++; ?>
					<li class="engage__step reveal">
						<span class="engage__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $s ) ); ?></span>
						<h3 class="engage__step-title"><?php echo esc_html( $step['title'] ); ?></h3>
						<p><?php echo esc_html( $step['text'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<?php af_echo_bay_cta_band( $sp['cta'] ); ?>

<?php get_footer(); ?>
