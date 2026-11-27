<?php
/**
 * Customizer: nightly hours + private-dining banner.
 * Everything is read back through casabrava_option() so defaults live in
 * exactly one place.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

/**
 * Days of the week keyed by ISO-8601 number (1 = Monday).
 *
 * @return array<int, string>
 */
function casabrava_days(): array {
	return array(
		1 => __( 'Monday', 'casa-brava' ),
		2 => __( 'Tuesday', 'casa-brava' ),
		3 => __( 'Wednesday', 'casa-brava' ),
		4 => __( 'Thursday', 'casa-brava' ),
		5 => __( 'Friday', 'casa-brava' ),
		6 => __( 'Saturday', 'casa-brava' ),
		7 => __( 'Sunday', 'casa-brava' ),
	);
}

/**
 * Setting defaults.
 *
 * @return array<string, string|bool>
 */
function casabrava_option_defaults(): array {
	return array(
		'hours_1'          => __( 'Closed', 'casa-brava' ),
		'hours_2'          => '5 – 10 pm',
		'hours_3'          => '5 – 10 pm',
		'hours_4'          => '5 – 11 pm',
		'hours_5'          => '5 pm – midnight',
		'hours_6'          => '4 pm – midnight',
		'hours_7'          => '11 am – 3 pm · 5 – 9 pm',
		'hours_note'       => __( 'Kitchen closes 45 minutes before the bar. Walk-ins always welcome at the counter.', 'casa-brava' ),
		'private_enabled'  => true,
		'private_title'    => __( 'The Cellar Room', 'casa-brava' ),
		'private_text'     => __( 'A candle-lit table for up to 18 beside the oven, with a fire-to-table menu and a wine flight chosen with you.', 'casa-brava' ),
		'private_capacity' => '18',
		'private_email'    => 'events@casabrava.example',
	);
}

/**
 * Read a theme option with its default.
 *
 * @param string $key Key without prefix.
 * @return string|bool
 */
function casabrava_option( string $key ) {
	$defaults = casabrava_option_defaults();
	return get_theme_mod( 'casabrava_' . $key, $defaults[ $key ] ?? '' );
}

/**
 * Tonight's hours, in the site timezone.
 *
 * @return array{day: string, hours: string, closed: bool}
 */
function casabrava_tonight(): array {
	$n     = (int) wp_date( 'N' );
	$hours = (string) casabrava_option( 'hours_' . $n );
	return array(
		'day'    => casabrava_days()[ $n ],
		'hours'  => $hours,
		'closed' => 0 === strcasecmp( trim( $hours ), __( 'Closed', 'casa-brava' ) ),
	);
}

/**
 * Checkbox sanitizer for the Customizer.
 *
 * @param mixed $value Raw.
 */
function casabrava_sanitize_checkbox( $value ): bool {
	return (bool) $value;
}

add_action( 'customize_register', 'casabrava_customize_register' );

/**
 * Register sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function casabrava_customize_register( WP_Customize_Manager $wp_customize ): void {
	$defaults = casabrava_option_defaults();

	$wp_customize->add_panel(
		'casabrava',
		array(
			'title'    => __( 'Casa Brava', 'casa-brava' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_section(
		'casabrava_hours',
		array(
			'title'       => __( 'Nightly hours', 'casa-brava' ),
			'panel'       => 'casabrava',
			'description' => __( 'Type "Closed" for nights you are shut. Tonight’s line in the header updates automatically.', 'casa-brava' ),
		)
	);
	foreach ( casabrava_days() as $n => $day ) {
		$wp_customize->add_setting(
			"casabrava_hours_{$n}",
			array(
				'default'           => $defaults[ "hours_{$n}" ],
				'sanitize_callback' => 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			"casabrava_hours_{$n}",
			array(
				'label'   => $day,
				'section' => 'casabrava_hours',
				'type'    => 'text',
			)
		);
	}
	$wp_customize->add_setting(
		'casabrava_hours_note',
		array(
			'default'           => $defaults['hours_note'],
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'casabrava_hours_note',
		array(
			'label'   => __( 'Note under the hours', 'casa-brava' ),
			'section' => 'casabrava_hours',
			'type'    => 'text',
		)
	);

	$wp_customize->add_section(
		'casabrava_private',
		array(
			'title' => __( 'Private dining banner', 'casa-brava' ),
			'panel' => 'casabrava',
		)
	);
	$fields = array(
		'private_enabled'  => array( __( 'Show the banner', 'casa-brava' ), 'checkbox', 'casabrava_sanitize_checkbox' ),
		'private_title'    => array( __( 'Title', 'casa-brava' ), 'text', 'sanitize_text_field' ),
		'private_text'     => array( __( 'Text', 'casa-brava' ), 'textarea', 'sanitize_textarea_field' ),
		'private_capacity' => array( __( 'Seats', 'casa-brava' ), 'number', 'absint' ),
		'private_email'    => array( __( 'Enquiries email', 'casa-brava' ), 'email', 'sanitize_email' ),
	);
	foreach ( $fields as $key => [ $label, $type, $sanitize ] ) {
		$wp_customize->add_setting(
			"casabrava_{$key}",
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			"casabrava_{$key}",
			array(
				'label'   => $label,
				'section' => 'casabrava_private',
				'type'    => $type,
			)
		);
	}
}
