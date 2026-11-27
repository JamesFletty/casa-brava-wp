<?php
/**
 * Assets: filemtime() cache busting, defer strategy, no jQuery.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache-busting version for a theme-relative file.
 *
 * @param string $relative Relative path.
 */
function casabrava_asset_version( string $relative ): string {
	$path = CASABRAVA_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : CASABRAVA_VERSION;
}

add_action( 'wp_enqueue_scripts', 'casabrava_enqueue_assets' );

/**
 * Enqueue styles and scripts.
 */
function casabrava_enqueue_assets(): void {
	$deps = array();
	foreach ( array( 'base', 'layout', 'components' ) as $name ) {
		$relative = "assets/css/{$name}.css";
		wp_enqueue_style( "casabrava-{$name}", get_theme_file_uri( $relative ), $deps, casabrava_asset_version( $relative ) );
		$deps = array( "casabrava-{$name}" );
	}

	$args = array(
		'strategy'  => 'defer',
		'in_footer' => true,
	);
	wp_enqueue_script( 'casabrava-main', get_theme_file_uri( 'assets/js/main.js' ), array(), casabrava_asset_version( 'assets/js/main.js' ), $args );

	// The menu filter is registered here and enqueued by the menu-board part.
	wp_register_script( 'casabrava-menu-filter', get_theme_file_uri( 'assets/js/menu-filter.js' ), array(), casabrava_asset_version( 'assets/js/menu-filter.js' ), $args );

	wp_dequeue_style( 'classic-theme-styles' );
}

add_action( 'wp_head', 'casabrava_preload_fonts', 3 );

/**
 * Preload the two above-the-fold font files (self-hosted, no font CDN).
 */
function casabrava_preload_fonts(): void {
	foreach ( array( 'gloock.woff2', 'figtree-wght.woff2' ) as $font ) {
		printf( "<link rel=\"preload\" href=\"%s\" as=\"font\" type=\"font/woff2\" crossorigin>\n", esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) ) );
	}
}
