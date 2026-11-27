<?php
/**
 * One dish on the menu board. Expects $args['post'].
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

$casabrava_dish = $args['post'] ?? get_post();
if ( ! $casabrava_dish ) {
	return;
}
$casabrava_id        = $casabrava_dish->ID;
$casabrava_diet      = casabrava_term_slugs( $casabrava_id, 'cb_dietary' );
$casabrava_course    = casabrava_term_slugs( $casabrava_id, 'cb_course' );
$casabrava_pairing   = (string) get_post_meta( $casabrava_id, '_cb_pairing', true );
$casabrava_allergens = (string) get_post_meta( $casabrava_id, '_cb_allergens', true );
$casabrava_signature = (bool) get_post_meta( $casabrava_id, '_cb_signature', true );
?>
<li class="cb-dish<?php echo $casabrava_signature ? ' is-signature' : ''; ?>" data-diet="<?php echo esc_attr( implode( ' ', $casabrava_diet ) ); ?>" data-course="<?php echo esc_attr( implode( ' ', $casabrava_course ) ); ?>">
	<div class="cb-dish__line">
		<h4 class="cb-dish__name"><a href="<?php echo esc_url( get_permalink( $casabrava_dish ) ); ?>"><?php echo esc_html( get_the_title( $casabrava_dish ) ); ?></a></h4>
		<span class="cb-dish__leader" aria-hidden="true"></span>
		<span class="cb-dish__price"><span class="screen-reader-text"><?php esc_html_e( 'Price:', 'casa-brava' ); ?> $</span><?php echo esc_html( casabrava_price( $casabrava_id ) ); ?></span>
	</div>
	<p class="cb-dish__desc"><?php echo esc_html( get_the_excerpt( $casabrava_dish ) ); ?></p>
	<p class="cb-dish__meta">
		<?php
		foreach ( $casabrava_diet as $casabrava_slug ) {
			echo casabrava_diet_badge( $casabrava_slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
		}
		?>
		<?php if ( $casabrava_pairing ) : ?>
			<span class="cb-dish__pair"><?php echo esc_html( sprintf( /* translators: %s wine */ __( 'Pour: %s', 'casa-brava' ), $casabrava_pairing ) ); ?></span>
		<?php endif; ?>
		<?php if ( $casabrava_allergens ) : ?>
			<span class="cb-dish__allergens"><?php echo esc_html( sprintf( /* translators: %s allergens */ __( 'Contains %s', 'casa-brava' ), $casabrava_allergens ) ); ?></span>
		<?php endif; ?>
	</p>
	<?php if ( $casabrava_signature ) : ?>
		<?php echo casabrava_stamp( __( 'HOUSE ✦ SIGNATURE ✦ ', 'casa-brava' ), '★', 'cb-dish__stamp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
</li>
