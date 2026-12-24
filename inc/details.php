<?php
/**
 * The business details: fields, storage and clean-up.
 *
 * @package SlateyCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * The fields, in the order the settings page shows them.
 *
 * @return array<string, array<string, string>>
 */
function slatey_core_fields() {
	return array(
		'name'     => array(
			'label' => __( 'Business name', 'slatey-core' ),
			'help'  => __( 'Leave empty to use the site title.', 'slatey-core' ),
		),
		'phone'    => array(
			'label' => __( 'Phone', 'slatey-core' ),
			'help'  => __( 'Include the country code, for example +1 202 555 0142.', 'slatey-core' ),
		),
		'email'    => array(
			'label' => __( 'Email', 'slatey-core' ),
			'type'  => 'email',
			'help'  => __( 'This address is shown publicly.', 'slatey-core' ),
		),
		'street'   => array( 'label' => __( 'Street address', 'slatey-core' ) ),
		'city'     => array( 'label' => __( 'City', 'slatey-core' ) ),
		'region'   => array( 'label' => __( 'State or region', 'slatey-core' ) ),
		'postcode' => array( 'label' => __( 'Postcode', 'slatey-core' ) ),
		'country'  => array(
			'label' => __( 'Country code', 'slatey-core' ),
			'help'  => __( 'Two letters, for example IN or US. Used in structured data only.', 'slatey-core' ),
		),
		'hours'    => array(
			'label' => __( 'Opening hours', 'slatey-core' ),
			'type'  => 'textarea',
			'help'  => __( 'One line per entry.', 'slatey-core' ),
		),
	);
}

/**
 * Returns the saved details, with an empty string for anything not filled in.
 *
 * @return array<string, mixed>
 */
function slatey_core_details() {
	$defaults           = array_fill_keys( array_keys( slatey_core_fields() ), '' );
	$defaults['schema'] = true;
	$details            = wp_parse_args( (array) get_option( SLATEY_CORE_OPTION, array() ), $defaults );

	if ( '' === $details['name'] ) {
		$details['name'] = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	}

	return $details;
}

/**
 * Cleans the details before they are saved.
 *
 * @param mixed $input Submitted values.
 * @return array<string, mixed>
 */
function slatey_core_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();
	$clean = array();

	foreach ( array_keys( slatey_core_fields() ) as $key ) {
		$value = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? (string) $input[ $key ] : '';

		if ( 'email' === $key ) {
			$clean[ $key ] = sanitize_email( $value );
		} elseif ( 'hours' === $key ) {
			$clean[ $key ] = sanitize_textarea_field( $value );
		} elseif ( 'country' === $key ) {
			$value         = strtoupper( trim( $value ) );
			$clean[ $key ] = preg_match( '/^[A-Z]{2}$/', $value ) ? $value : '';
		} else {
			$clean[ $key ] = sanitize_text_field( $value );
		}
	}

	$clean['schema'] = ! empty( $input['schema'] );

	return $clean;
}

add_action(
	'init',
	function () {
		$properties           = array_fill_keys( array_keys( slatey_core_fields() ), array( 'type' => 'string' ) );
		$properties['schema'] = array( 'type' => 'boolean' );

		register_setting(
			'slatey_core',
			SLATEY_CORE_OPTION,
			array(
				'type'              => 'object',
				'sanitize_callback' => 'slatey_core_sanitize',
				'show_in_rest'      => array(
					'schema' => array(
						'type'                 => 'object',
						'properties'           => $properties,
						'additionalProperties' => false,
					),
				),
			)
		);
	}
);
