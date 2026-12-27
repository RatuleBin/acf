<?php
/**
 * Fallback template for archives, search and other non-page views.
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();

$GLOBALS['afeb_title']       = is_search() ? ( __( 'Search results', 'af-echo-bay' ) . ' – ' . $c['company']['name'] ) : $c['company']['name'];
$GLOBALS['afeb_description'] = $c['company']['tagline'];

get_header();
?>

	<section class="section bg-paper">
		<div class="shell" style="max-width:56rem;">
			<div class="reveal section-head">
				<p class="eyebrow text-echo">
					<?php echo esc_html( is_search() ? __( 'Search', 'af-echo-bay' ) : ( is_archive() ? __( 'Archive', 'af-echo-bay' ) : __( 'Content', 'af-echo-bay' ) ) ); ?>
				</p>
				<h1 class="section-head__title"><?php echo esc_html( wp_get_archive_title() ?: $c['company']['name'] ); ?></h1>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="reveal" style="margin-top:3rem;">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article style="border-top:1px solid rgba(18,16,15,0.12);padding-block:2rem;">
							<h2 style="font-family:var(--font-display);font-size:1.5rem;font-weight:700;letter-spacing:-0.025em;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div style="margin-top:0.75rem;"><?php the_excerpt(); ?></div>
						</article>
					<?php
					endwhile;
					the_posts_navigation();
					?>
				</div>
			<?php else : ?>
				<div class="reveal" style="margin-top:3rem;">
					<p class="text-ash"><?php esc_html_e( 'No content found. Try the navigation above to find what you need.', 'af-echo-bay' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</section>

<?php get_footer(); ?>
