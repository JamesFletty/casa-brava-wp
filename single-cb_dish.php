<?php
/**
 * Single dish.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$casabrava_id        = get_the_ID();
	$casabrava_course    = get_the_terms( $casabrava_id, 'cb_course' );
	$casabrava_pairing   = (string) get_post_meta( $casabrava_id, '_cb_pairing', true );
	$casabrava_allergens = (string) get_post_meta( $casabrava_id, '_cb_allergens', true );
	?>
	<article <?php post_class( 'cb-section cb-single' ); ?>>
		<div class="cb-wrap cb-single__grid">
			<div class="cb-single__card">
				<p class="cb-eyebrow"><a href="<?php echo esc_url( get_post_type_archive_link( 'cb_dish' ) ); ?>"><?php esc_html_e( 'Menu', 'casa-brava' ); ?></a><?php echo $casabrava_course ? ' / ' . esc_html( $casabrava_course[0]->name ) : ''; ?></p>
				<h1 class="cb-single__title"><?php the_title(); ?></h1>
				<p class="cb-single__price"><span class="screen-reader-text"><?php esc_html_e( 'Price:', 'casa-brava' ); ?></span>$<?php echo esc_html( casabrava_price( $casabrava_id ) ); ?></p>
				<p class="cb-single__badges">
					<?php
					foreach ( casabrava_term_slugs( $casabrava_id, 'cb_dietary' ) as $casabrava_slug ) {
						echo casabrava_diet_badge( $casabrava_slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</p>
				<div class="cb-prose"><?php the_content(); ?></div>
				<dl class="cb-single__facts">
					<?php if ( $casabrava_pairing ) : ?>
						<div><dt><?php esc_html_e( 'We’d pour', 'casa-brava' ); ?></dt><dd><?php echo esc_html( $casabrava_pairing ); ?></dd></div>
					<?php endif; ?>
					<div><dt><?php esc_html_e( 'Allergens', 'casa-brava' ); ?></dt><dd><?php echo esc_html( $casabrava_allergens ?: __( 'None of the major 14 — but please ask.', 'casa-brava' ) ); ?></dd></div>
				</dl>
				<a class="cb-btn cb-btn--red" href="<?php echo esc_url( get_post_type_archive_link( 'cb_dish' ) ); ?>"><?php esc_html_e( 'Back to the menu', 'casa-brava' ); ?></a>
			</div>
			<figure class="cb-single__art">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'cb-dish' ); ?>
				<?php else : ?>
					<?php echo casabrava_emblem( 'cb-single__emblem' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php endif; ?>
			</figure>
		</div>
	</article>
	<?php
endwhile;

get_footer();
