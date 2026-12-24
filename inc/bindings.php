<?php
/**
 * Lets paragraph blocks show a business detail.
 *
 * In block markup:
 * {"metadata":{"bindings":{"content":{"source":"slatey-core/details","args":{"key":"contact"}}}}}
 *
 * @package SlateyCore
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		register_block_bindings_source(
			'slatey-core/details',
			array(
				'label'              => __( 'Business details', 'slatey-core' ),
				'get_value_callback' => function ( $args ) {
					return slatey_core_html( isset( $args['key'] ) ? (string) $args['key'] : '' );
				},
			)
		);
	}
);

/**
 * Returns one detail as safe HTML.
 *
 * An empty detail returns an empty string, so the block's demo text is not shown
 * as if it were real. An unknown key returns null, which keeps the block's text.
 *
 * @param string $key phone, email, contact, address, hours, name or copyright.
 * @return string|null
 */
function slatey_core_html( $key ) {
	$details = slatey_core_details();

	switch ( $key ) {
		case 'name':
			return esc_html( $details['name'] );

		case 'hours':
			return implode( '<br>', array_map( 'esc_html', slatey_core_lines( explode( "\n", $details['hours'] ) ) ) );

		case 'phone':
			$number = preg_replace( '/[^0-9+]/', '', $details['phone'] );
			return '' === $number ? '' : sprintf( '<a href="%s">%s</a>', esc_url( 'tel:' . $number ), esc_html( $details['phone'] ) );

		case 'email':
			return '' === $details['email'] ? '' : sprintf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $details['email'] ), esc_html( $details['email'] ) );

		case 'contact':
			return implode( '<br>', slatey_core_lines( array( slatey_core_html( 'phone' ), slatey_core_html( 'email' ) ) ) );

		case 'address':
			$town  = implode( ', ', slatey_core_lines( array( $details['city'], trim( $details['region'] . ' ' . $details['postcode'] ) ) ) );
			$lines = slatey_core_lines( array( $details['street'], $town ) );
			return $lines ? implode( '<br>', array_map( 'esc_html', array_merge( array( $details['name'] ), $lines ) ) ) : '';

		case 'copyright':
			/* translators: 1: year, 2: business name. */
			return esc_html( sprintf( __( '© %1$s %2$s. All rights reserved.', 'slatey-core' ), wp_date( 'Y' ), $details['name'] ) );
	}

	return null;
}

/**
 * Trims a list of values and drops the empty ones.
 *
 * @param string[] $values Values.
 * @return string[]
 */
function slatey_core_lines( $values ) {
	return array_values( array_filter( array_map( 'trim', $values ), 'strlen' ) );
}
