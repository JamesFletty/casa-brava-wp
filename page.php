<?php
/**
 * Default page.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'cb-section cb-page' ); ?>>
		<div class="cb-wrap cb-wrap--narrow">
			<h1 class="cb-section__title"><?php the_title(); ?></h1>
			<div class="cb-prose"><?php the_content(); ?></div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
