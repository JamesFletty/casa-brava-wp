<?php
/**
 * 404.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="cb-section cb-404" aria-labelledby="cb-404-title">
	<div class="cb-wrap cb-wrap--narrow">
		<?php echo casabrava_stamp( __( 'NOT ON TONIGHT’S MENU ✦ ', 'casa-brava' ), '404', 'cb-404__stamp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<h1 id="cb-404-title" class="cb-section__title"><?php esc_html_e( 'That plate went out already.', 'casa-brava' ); ?></h1>
		<p><?php esc_html_e( 'The page you wanted isn’t here. Tonight’s menu is, though.', 'casa-brava' ); ?></p>
		<p class="cb-hero__actions"><a class="cb-btn cb-btn--red" href="<?php echo esc_url( get_post_type_archive_link( 'cb_dish' ) ); ?>"><?php esc_html_e( 'See the menu', 'casa-brava' ); ?></a><a class="cb-btn cb-btn--line" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'casa-brava' ); ?></a></p>
	</div>
</section>
<?php
get_footer();
