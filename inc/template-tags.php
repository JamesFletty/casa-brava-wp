<?php
/**
 * Template helpers and generated SVG artwork (emblem, stamps, glyphs).
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

/**
 * Menu-board price ("18", "9.5").
 *
 * @param int $post_id Post ID.
 */
function casabrava_price( int $post_id ): string {
	return (string) get_post_meta( $post_id, '_cb_price', true );
}

/**
 * Term slugs for a dish in a taxonomy.
 *
 * @param int    $post_id Post ID.
 * @param string $tax     Taxonomy.
 * @return string[]
 */
function casabrava_term_slugs( int $post_id, string $tax ): array {
	$terms = get_the_terms( $post_id, $tax );
	return is_array( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
}

/**
 * Dietary/kitchen terms used as filter chips, preferred order first.
 *
 * @return WP_Term[]|object[]
 */
function casabrava_filter_terms(): array {
	$terms = get_terms(
		array(
			'taxonomy'   => 'cb_dietary',
			'hide_empty' => true,
		)
	);
	if ( ! is_array( $terms ) ) {
		return array();
	}
	$order = array_flip( array( 'vegetarian', 'vegan', 'gluten-free', 'wood-fired' ) );
	usort( $terms, static fn( $a, $b ) => ( $order[ $a->slug ] ?? 99 ) <=> ( $order[ $b->slug ] ?? 99 ) );
	return $terms;
}

/**
 * Short code letters shown beside a dish (V, VG, GF, and a flame).
 *
 * @param string $slug Term slug.
 */
function casabrava_diet_badge( string $slug ): string {
	$labels = array(
		'vegetarian'  => array( 'V', __( 'Vegetarian', 'casa-brava' ) ),
		'vegan'       => array( 'VG', __( 'Vegan', 'casa-brava' ) ),
		'gluten-free' => array( 'GF', __( 'Gluten-free', 'casa-brava' ) ),
	);
	if ( 'wood-fired' === $slug ) {
		return '<abbr class="cb-badge cb-badge--fire" title="' . esc_attr__( 'Cooked over the wood fire', 'casa-brava' ) . '"><svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M8 1c2 3 4.5 5 4.5 8.2A4.5 4.5 0 0 1 3.5 9.2C3.5 7.6 4.3 6.3 5 5.6c0 1.6.8 2.4 1.6 2.4C6.6 5.8 6.4 3.4 8 1z" fill="currentColor"/></svg><span class="screen-reader-text">' . esc_html__( 'Wood-fired', 'casa-brava' ) . '</span></abbr>';
	}
	if ( ! isset( $labels[ $slug ] ) ) {
		return '';
	}
	return sprintf( '<abbr class="cb-badge" title="%2$s">%1$s</abbr>', esc_html( $labels[ $slug ][0] ), esc_attr( $labels[ $slug ][1] ) );
}

/**
 * The circular Casa Brava emblem: flame, olive branches, ring text.
 *
 * @param string $class Extra class.
 */
function casabrava_emblem( string $class = '' ): string {
	static $n = 0;
	++$n;
	$id     = 'cb-ring-' . $n;
	$leaves = '';
	foreach ( array( -1, 1 ) as $side ) {
		for ( $i = 0; $i < 7; $i++ ) {
			$theta   = 100 + $i * 17; // Degrees, y-down; mirrored for the right branch.
			$deg     = $side < 0 ? $theta : 180 - $theta;
			$a       = deg2rad( $deg );
			$cx      = 150 + cos( $a ) * 76;
			$cy      = 150 + sin( $a ) * 76;
			$rot     = $deg + 90 + ( $side < 0 ? 35 : -35 );
			$leaves .= sprintf( '<ellipse cx="%1$.1f" cy="%2$.1f" rx="10" ry="4.2" transform="rotate(%3$.1f %1$.1f %2$.1f)"/>', $cx, $cy, $rot );
		}
	}
	return sprintf(
		'<svg class="cb-emblem %1$s" viewBox="0 0 300 300" role="img" aria-label="%2$s" focusable="false">
			<defs><path id="%3$s" d="M150 150 m-112 0 a112 112 0 1 1 224 0 a112 112 0 1 1 -224 0"/></defs>
			<circle cx="150" cy="150" r="146" fill="none" stroke="currentColor" stroke-width="2"/>
			<circle cx="150" cy="150" r="138" fill="none" stroke="currentColor" stroke-width="1" stroke-dasharray="2 5"/>
			<circle cx="150" cy="150" r="94" fill="none" stroke="currentColor" stroke-width="1.5"/>
			<text class="cb-emblem__ring"><textPath href="#%3$s" startOffset="0" textLength="696" lengthAdjust="spacing">CASA BRAVA ✦ FUOCO · PANE · VINO ✦ EST. MMXIX ✦</textPath></text>
			<g class="cb-emblem__leaves" fill="#4A5D3B">%4$s</g>
			<path class="cb-emblem__flame" d="M150 86c16 20 34 36 34 62a34 34 0 0 1-68 0c0-14 6-24 12-30 0 12 6 19 13 19-1-17-3-34 9-51z" fill="#C83E2B"/>
			<path d="M150 128c8 9 14 16 14 27a14 14 0 0 1-28 0c0-6 3-11 6-13 0 5 3 8 6 8 0-8-1-14 2-22z" fill="#FBF4E4"/>
			<path d="M108 200h84M118 210h64" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
		</svg>',
		esc_attr( $class ),
		esc_attr__( 'Casa Brava emblem: a flame inside a wreath of olive leaves', 'casa-brava' ),
		esc_attr( $id ),
		$leaves
	);
}

/**
 * A rubber-stamp roundel with ring text and a short centre word.
 *
 * @param string $ring   Text around the ring.
 * @param string $centre Centre word.
 * @param string $class  Extra class.
 */
function casabrava_stamp( string $ring, string $centre, string $class = '' ): string {
	static $n = 0;
	++$n;
	$id = 'cb-stamp-' . $n;
	return sprintf(
		'<svg class="cb-stamp %4$s" viewBox="0 0 120 120" aria-hidden="true" focusable="false"><defs><path id="%3$s" d="M60 60 m-44 0 a44 44 0 1 1 88 0 a44 44 0 1 1 -88 0"/></defs><circle cx="60" cy="60" r="57" fill="none" stroke="currentColor" stroke-width="2.5"/><circle cx="60" cy="60" r="33" fill="none" stroke="currentColor" stroke-width="1.2"/><text class="cb-stamp__ring"><textPath href="#%3$s" textLength="272" lengthAdjust="spacing">%1$s</textPath></text><text x="60" y="66" text-anchor="middle" class="cb-stamp__centre">%2$s</text></svg>',
		esc_html( $ring ),
		esc_html( $centre ),
		esc_attr( $id ),
		esc_attr( $class )
	);
}

/**
 * Fallback primary/footer menu (until a menu is assigned).
 *
 * @param array $args wp_nav_menu args.
 */
function casabrava_fallback_menu( array $args = array() ): void {
	$items = array(
		__( 'Menu', 'casa-brava' )           => home_url( '/#menu' ),
		__( 'Wine', 'casa-brava' )           => home_url( '/#wine' ),
		__( 'Private dining', 'casa-brava' ) => home_url( '/#private' ),
		__( 'Visit', 'casa-brava' )          => home_url( '/#visit' ),
	);
	$class = $args['menu_class'] ?? 'cb-menu';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $label => $url ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}
