<?php
/**
 * Données structurées pour le référencement local (schema.org Store / LocalBusiness).
 * Construites uniquement à partir des Réglages : aucune donnée inventée, aucun avis ni note.
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_head', 'ma_output_local_business_schema', 20 );

/**
 * Sortie JSON-LD (page d'accueil et page Contact).
 */
function ma_output_local_business_schema() {
	$pages      = (array) get_option( 'maison_atlas_pages', array() );
	$contact_id = (int) ( $pages['contact'] ?? 0 );
	if ( ! is_front_page() && ! ( $contact_id && is_page( $contact_id ) ) ) {
		return;
	}

	$data = array(
		'@context'           => 'https://schema.org',
		'@type'              => 'Store',
		'@id'                => home_url( '/#commerce' ),
		'name'               => ma_get( 'name' ),
		'description'        => get_bloginfo( 'description' ),
		'url'                => home_url( '/' ),
		'currenciesAccepted' => 'EUR',
		'address'            => array_filter(
			array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => ma_get( 'street' ),
				'postalCode'      => ma_get( 'postcode' ),
				'addressLocality' => ma_get( 'city' ),
				'addressRegion'   => 'Province de Luxembourg',
				'addressCountry'  => 'BE',
			)
		),
		'hasMap'             => ma_directions_href(),
	);

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$data['logo']  = wp_get_attachment_image_url( $logo_id, 'full' );
		$data['image'] = $data['logo'];
	}
	if ( ma_get( 'phone' ) ) {
		$data['telephone'] = substr( ma_tel_href( ma_get( 'phone' ) ), 4 );
	}
	if ( ma_get( 'email' ) ) {
		$data['email'] = ma_get( 'email' );
	}
	if ( ma_get( 'payments' ) ) {
		$data['paymentAccepted'] = ma_get( 'payments' );
	}
	if ( ma_get( 'lat' ) && ma_get( 'lng' ) ) {
		$data['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) ma_get( 'lat' ),
			'longitude' => (float) ma_get( 'lng' ),
		);
	}
	$same_as = array_values( array_filter( array( ma_get( 'facebook' ), ma_get( 'instagram' ) ) ) );
	if ( $same_as ) {
		$data['sameAs'] = $same_as;
	}

	$map  = array( 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday' );
	$spec = array();
	foreach ( (array) ma_get( 'hours' ) as $d => $h ) {
		if ( empty( $h['closed'] ) && isset( $map[ $d ] ) ) {
			$spec[] = array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => $map[ $d ],
				'opens'     => $h['open'],
				'closes'    => $h['close'],
			);
		}
	}
	foreach ( ma_closures() as $date => $why ) {
		if ( $date >= wp_date( 'Y-m-d' ) ) {
			$spec[] = array(
				'@type'        => 'OpeningHoursSpecification',
				'validFrom'    => $date,
				'validThrough' => $date,
				'opens'        => '00:00',
				'closes'       => '00:00',
			);
		}
	}
	if ( $spec ) {
		$data['openingHoursSpecification'] = $spec;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
