<?php
/**
 * Menu archive (/menu/). Filters server-side via ?diet= and ?cb_course=
 * so the board works with JavaScript disabled.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

get_header();
global $wp_query;
?>
<section class="cb-section cb-menu-section cb-menu-page" aria-labelledby="cb-menu-title">
	<div class="cb-wrap">
		<header class="cb-section__head">
			<p class="cb-eyebrow"><?php esc_html_e( 'Tonight’s board', 'casa-brava' ); ?></p>
			<h1 id="cb-menu-title" class="cb-section__title cb-menu-page__title"><?php esc_html_e( 'The full menu', 'casa-brava' ); ?></h1>
			<p class="cb-section__intro"><?php esc_html_e( 'Printed fresh each afternoon. Prices in dollars; 20% service is shared by the whole team.', 'casa-brava' ); ?></p>
		</header>
		<?php get_template_part( 'template-parts/menu-board', null, array( 'posts' => $wp_query->posts ) ); ?>
	</div>
</section>
<?php
get_footer();
