<?php
/**
 * Default page template (fallback for any page without a specific template).
 *
 * @package AF_Echo_Bay
 */

$c = af_echo_bay_content();

$GLOBALS['afeb_title']       = get_the_title() . ' – ' . $c['company']['name'];
$GLOBALS['afeb_description'] = wp_strip_all_tags( get_the_excerpt() ?: get_the_content() );

get_header();
?>

	<?php
	af_echo_bay_page_hero(
		array(
			'title'         => get_the_title(),
			'image'         => $c['images']['about'],
			'imageAlt'      => 'Northwest British Columbia mountain landscape and construction site',
			'imagePosition' => 'center 55%',
		)
	);
	?>

	<section class="section bg-paper">
		<div class="shell" style="max-width:56rem;">
			<div class="reveal">
				<?php
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
				?>
			</div>
	</section>

<?php get_footer(); ?>
