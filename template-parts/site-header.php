<?php
/**
 * Site header.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

$casabrava_menu = array(
	'theme_location' => 'primary',
	'container'      => false,
	'menu_class'     => 'cb-menu',
	'depth'          => 1,
	'fallback_cb'    => 'casabrava_fallback_menu',
);
?>
<header class="cb-header">
	<div class="cb-wrap cb-header__inner">
		<a class="cb-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo casabrava_emblem( 'cb-brand__emblem' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			<span class="cb-brand__name"><?php bloginfo( 'name' ); ?></span>
		</a>
		<nav class="cb-nav" aria-label="<?php esc_attr_e( 'Primary', 'casa-brava' ); ?>"><?php wp_nav_menu( $casabrava_menu ); ?></nav>
		<a class="cb-btn cb-btn--red cb-header__cta" href="tel:+15055550188"><?php esc_html_e( 'Book a table', 'casa-brava' ); ?></a>
		<button class="cb-toggle" type="button" aria-expanded="false" aria-controls="cb-drawer" data-cb-toggle><?php esc_html_e( 'Menu', 'casa-brava' ); ?></button>
	</div>
	<div class="cb-drawer" id="cb-drawer" data-cb-drawer hidden>
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'casa-brava' ); ?>"><?php wp_nav_menu( array_merge( $casabrava_menu, array( 'menu_class' => 'cb-drawer__menu' ) ) ); ?></nav>
		<a class="cb-btn cb-btn--red" href="tel:+15055550188"><?php esc_html_e( 'Book a table · (505) 555-0188', 'casa-brava' ); ?></a>
	</div>
</header>
