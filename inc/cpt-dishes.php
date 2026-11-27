<?php
/**
 * Dishes: cb_dish post type, cb_course + cb_dietary taxonomies, and a
 * native price / pairing / allergen meta box.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'casabrava_register_dishes' );

/**
 * Register post type, taxonomies and meta.
 */
function casabrava_register_dishes(): void {
	register_post_type(
		'cb_dish',
		array(
			'labels'        => array(
				'name'           => _x( 'Dishes', 'post type general name', 'casa-brava' ),
				'singular_name'  => _x( 'Dish', 'post type singular name', 'casa-brava' ),
				'add_new_item'   => __( 'Add new dish', 'casa-brava' ),
				'edit_item'      => __( 'Edit dish', 'casa-brava' ),
				'all_items'      => __( 'Menu', 'casa-brava' ),
				'featured_image' => __( 'Dish photograph', 'casa-brava' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'menu',
			'rewrite'       => array(
				'slug'       => 'menu',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-carrot',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
		)
	);

	register_taxonomy(
		'cb_course',
		array( 'cb_dish' ),
		array(
			'labels'            => array(
				'name'          => _x( 'Courses', 'taxonomy general name', 'casa-brava' ),
				'singular_name' => _x( 'Course', 'taxonomy singular name', 'casa-brava' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'course' ),
		)
	);

	register_taxonomy(
		'cb_dietary',
		array( 'cb_dish' ),
		array(
			'labels'            => array(
				'name'          => _x( 'Dietary & kitchen tags', 'taxonomy general name', 'casa-brava' ),
				'singular_name' => _x( 'Tag', 'taxonomy singular name', 'casa-brava' ),
			),
			'hierarchical'      => false,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'dietary' ),
		)
	);

	foreach ( casabrava_dish_fields() as $key => $field ) {
		register_post_meta(
			'cb_dish',
			$key,
			array(
				'type'              => 'checkbox' === $field['type'] ? 'boolean' : 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => $field['sanitize'],
				'auth_callback'     => static fn(): bool => current_user_can( 'edit_posts' ),
			)
		);
	}
}

/**
 * Dish meta schema: drives registration, the meta box and saving.
 *
 * @return array<string, array{label: string, type: string, sanitize: callable, placeholder?: string, help?: string}>
 */
function casabrava_dish_fields(): array {
	return array(
		'_cb_price'     => array(
			'label'       => __( 'Price', 'casa-brava' ),
			'type'        => 'text',
			'sanitize'    => 'casabrava_sanitize_price',
			'placeholder' => '18',
			'help'        => __( 'Number only. Shown on the menu board without a currency sign.', 'casa-brava' ),
		),
		'_cb_pairing'   => array(
			'label'       => __( 'Wine pairing', 'casa-brava' ),
			'type'        => 'text',
			'sanitize'    => 'sanitize_text_field',
			'placeholder' => 'Skin-contact Malvasia',
		),
		'_cb_allergens' => array(
			'label'       => __( 'Allergens', 'casa-brava' ),
			'type'        => 'text',
			'sanitize'    => 'casabrava_sanitize_list',
			'placeholder' => 'gluten, dairy, nuts',
			'help'        => __( 'Comma-separated.', 'casa-brava' ),
		),
		'_cb_signature' => array(
			'label'    => __( 'House signature (gets a stamp on the menu)', 'casa-brava' ),
			'type'     => 'checkbox',
			'sanitize' => 'rest_sanitize_boolean',
		),
	);
}

/**
 * Digits and one decimal point; empty if not a number.
 *
 * @param mixed $value Raw.
 */
function casabrava_sanitize_price( $value ): string {
	$clean = preg_replace( '/[^0-9.]/', '', (string) $value );
	return is_numeric( $clean ) ? rtrim( rtrim( number_format( (float) $clean, 2, '.', '' ), '0' ), '.' ) : '';
}

/**
 * Normalise a comma-separated list: trimmed, lowercased, de-duplicated.
 *
 * @param mixed $value Raw.
 */
function casabrava_sanitize_list( $value ): string {
	$items = array_filter( array_map( static fn( $i ) => strtolower( sanitize_text_field( $i ) ), explode( ',', (string) $value ) ) );
	return implode( ', ', array_unique( $items ) );
}

add_action( 'add_meta_boxes_cb_dish', 'casabrava_add_dish_meta_box' );

/**
 * Register the meta box.
 */
function casabrava_add_dish_meta_box(): void {
	add_meta_box( 'casabrava-dish', __( 'Menu details', 'casa-brava' ), 'casabrava_render_dish_meta_box', 'cb_dish', 'side', 'high' );
}

/**
 * Meta box UI.
 *
 * @param WP_Post $post Post.
 */
function casabrava_render_dish_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'casabrava_save_dish', 'casabrava_dish_nonce' );
	foreach ( casabrava_dish_fields() as $key => $field ) {
		$id    = 'casabrava' . $key;
		$value = get_post_meta( $post->ID, $key, true );
		echo '<p>';
		if ( 'checkbox' === $field['type'] ) {
			printf( '<label><input type="checkbox" id="%1$s" name="%1$s" value="1"%2$s> %3$s</label>', esc_attr( $id ), checked( (bool) $value, true, false ), esc_html( $field['label'] ) );
		} else {
			printf( '<label for="%1$s"><strong>%2$s</strong></label><br><input class="widefat" type="text" id="%1$s" name="%1$s" value="%3$s" placeholder="%4$s">', esc_attr( $id ), esc_html( $field['label'] ), esc_attr( (string) $value ), esc_attr( $field['placeholder'] ?? '' ) );
			if ( ! empty( $field['help'] ) ) {
				printf( '<span class="description">%s</span>', esc_html( $field['help'] ) );
			}
		}
		echo '</p>';
	}
}

add_action( 'save_post_cb_dish', 'casabrava_save_dish', 10, 2 );

/**
 * Save with nonce, autosave, revision and capability checks.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 */
function casabrava_save_dish( int $post_id, WP_Post $post ): void {
	$nonce = isset( $_POST['casabrava_dish_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['casabrava_dish_nonce'] ) ) : '';
	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'casabrava_save_dish' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( casabrava_dish_fields() as $key => $field ) {
		$name = 'casabrava' . $key;
		if ( 'checkbox' === $field['type'] ) {
			update_post_meta( $post_id, $key, isset( $_POST[ $name ] ) );
			continue;
		}
		if ( ! isset( $_POST[ $name ] ) ) {
			continue;
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by schema.
		$value = call_user_func( $field['sanitize'], wp_unslash( $_POST[ $name ] ) );
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}

add_filter( 'query_vars', 'casabrava_query_vars' );

/**
 * Public query var for the no-JS dietary filter (?diet=vegetarian).
 *
 * @param string[] $vars Vars.
 * @return string[]
 */
function casabrava_query_vars( array $vars ): array {
	$vars[] = 'diet';
	return $vars;
}

/**
 * The requested dietary filter, validated against real terms.
 */
function casabrava_current_diet(): string {
	$diet = sanitize_key( (string) get_query_var( 'diet' ) );
	if ( '' === $diet ) {
		return '';
	}
	$slugs = wp_list_pluck( casabrava_filter_terms(), 'slug' );
	return in_array( $diet, $slugs, true ) ? $diet : '';
}

add_action( 'pre_get_posts', 'casabrava_menu_query' );

/**
 * Menu archive: whole menu in kitchen order, optionally filtered server-side
 * (this is what makes the filter work with JavaScript turned off).
 *
 * @param WP_Query $query Query.
 */
function casabrava_menu_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! ( $query->is_post_type_archive( 'cb_dish' ) || $query->is_tax( 'cb_course' ) ) ) {
		return;
	}
	$query->set( 'posts_per_page', 100 );
	$query->set( 'orderby', 'menu_order' );
	$query->set( 'order', 'ASC' );
	$query->set( 'no_found_rows', true );

	$diet = casabrava_current_diet();
	if ( $diet ) {
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'cb_dietary',
					'field'    => 'slug',
					'terms'    => $diet,
				),
			)
		);
	}
}
