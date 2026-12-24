<?php
/**
 * Structured data for the business, on the home page only.
 *
 * @package SlateyCore
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	function () {
		$details = slatey_core_details();

		if ( ! is_front_page() || is_paged() || empty( $details['schema'] ) ) {
			return;
		}

		$address = array_filter(
			array(
				'streetAddress'   => $details['street'],
				'addressLocality' => $details['city'],
				'addressRegion'   => $details['region'],
				'postalCode'      => $details['postcode'],
				'addressCountry'  => $details['country'],
			),
			'strlen'
		);
		$logo    = get_theme_mod( 'custom_logo' );

		// Google expects an address for a LocalBusiness, so use Organization without one.
		$has_address = isset( $address['streetAddress'], $address['addressLocality'] );
		$data        = array_filter(
			array(
				'@context'  => 'https://schema.org',
				'@type'     => $has_address ? 'LocalBusiness' : 'Organization',
				'@id'       => home_url( '/#business' ),
				'name'      => $details['name'],
				'url'       => home_url( '/' ),
				'logo'      => $logo ? wp_get_attachment_image_url( $logo, 'full' ) : '',
				'telephone' => $details['phone'],
				'email'     => $details['email'],
				'address'   => $address ? array( '@type' => 'PostalAddress' ) + $address : '',
			)
		);

		wp_print_inline_script_tag(
			wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
			array( 'type' => 'application/ld+json' )
		);
	}
);
