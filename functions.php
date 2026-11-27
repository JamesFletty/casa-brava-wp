<?php
/**
 * Casa Brava — theme bootstrap. Thin loader; concerns live in inc/.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

define( 'CASABRAVA_VERSION', '1.0.0' );
define( 'CASABRAVA_DIR', get_template_directory() );

foreach ( array( 'setup', 'assets', 'cpt-dishes', 'customizer', 'hardening', 'template-tags' ) as $casabrava_module ) {
	require_once CASABRAVA_DIR . '/inc/' . $casabrava_module . '.php';
}
unset( $casabrava_module );
