<?php
/**
 * Theme setup.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'casabrava_setup' );

/**
 * Register theme features.
 */
function casabrava_setup(): void {
	load_theme_textdomain( 'casa-brava', CASABRAVA_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 120, 'flex-width' => true ) );
	remove_theme_support( 'core-block-patterns' );
	add_editor_style( array( 'assets/css/base.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'casa-brava' ),
			'footer'  => __( 'Footer navigation', 'casa-brava' ),
		)
	);

	add_image_size( 'cb-dish', 900, 900, true );
}

add_filter( 'excerpt_length', static fn(): int => 22, 20 );

add_action( 'wp_head', 'casabrava_head_meta', 2 );

/**
 * Meta description + favicon (yields to SEO plugins / Site Icon).
 */
function casabrava_head_meta(): void {
	if ( ! defined( 'WPSEO_VERSION' ) && ! defined( 'RANK_MATH_VERSION' ) ) {
		$description = is_singular() && has_excerpt() ? get_the_excerpt() : get_bloginfo( 'description' );
		if ( $description ) {
			printf( "<meta name=\"description\" content=\"%s\">\n", esc_attr( wp_strip_all_tags( $description ) ) );
		}
	}
	if ( ! ( function_exists( 'has_site_icon' ) && has_site_icon() ) ) {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><circle cx="16" cy="16" r="15" fill="#C83E2B"/><path d="M16 6c3 4 6 7 6 11a6 6 0 0 1-12 0c0-2 1-4 2-5 0 2 1 3 2 3 0-3 0-6 2-9z" fill="#FBF4E4"/></svg>';
		printf( "<link rel=\"icon\" href=\"data:image/svg+xml,%s\">\n", rawurlencode( $svg ) );
	}
}
