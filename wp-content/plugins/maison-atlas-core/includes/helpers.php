<?php
/**
 * Fonctions utilitaires : réglages, horaires, liens d'action.
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Réglages par défaut. Aucune donnée inventée : les champs inconnus restent vides.
 *
 * @return array
 */
function ma_default_settings() {
	$hours = array();
	for ( $d = 1; $d <= 7; $d++ ) {
		$hours[ $d ] = array(
			'closed' => ( 1 === $d ),
			'open'   => '10:00',
			'close'  => '20:00',
		);
	}
	return array(
		'name'             => 'Maison Atlas',
		'legal_name'       => '',
		'legal_form'       => '',
		'bce'              => '',
		'vat'              => '',
		'street'           => '',
		'postcode'         => '6600',
		'city'             => 'Bastogne',
		'phone'            => '',
		'whatsapp'         => '',
		'email'            => 'contact@maisonatlas.be',
		'parking'          => 'Parking à proximité du magasin',
		'payments'         => 'Carte bancaire, espèces',
		'maps_url'         => '',
		'lat'              => '',
		'lng'              => '',
		'facebook'         => '',
		'instagram'        => '',
		'hours'            => $hours,
		'closures'         => '',
		'order_enabled'    => 1,
		'lead_hours'       => 24,
		'slot_minutes'     => 60,
		'slot_capacity'    => 0,
		'days_ahead'       => 14,
		'weight_tolerance' => 10,
		'demo_mode'        => 0,
	);
}

/**
 * Lit un réglage (ou tous).
 *
 * @param string|null $key   Clé.
 * @param bool        $reset Recharger depuis la base.
 * @return mixed
 */
function ma_get( $key = null, $reset = false ) {
	static $cache = null;
	if ( null === $cache || $reset ) {
		$cache = wp_parse_args( (array) get_option( 'maison_atlas_settings', array() ), ma_default_settings() );
	}
	if ( null === $key ) {
		return $cache;
	}
	return $cache[ $key ] ?? '';
}

add_action(
	'update_option_maison_atlas_settings',
	static function () {
		ma_get( null, true );
	}
);
add_action(
	'add_option_maison_atlas_settings',
	static function () {
		ma_get( null, true );
	}
);

/**
 * Noms des jours (ISO 1 = lundi).
 *
 * @return array
 */
function ma_day_names() {
	return array(
		1 => __( 'Lundi', 'maison-atlas-core' ),
		2 => __( 'Mardi', 'maison-atlas-core' ),
		3 => __( 'Mercredi', 'maison-atlas-core' ),
		4 => __( 'Jeudi', 'maison-atlas-core' ),
		5 => __( 'Vendredi', 'maison-atlas-core' ),
		6 => __( 'Samedi', 'maison-atlas-core' ),
		7 => __( 'Dimanche', 'maison-atlas-core' ),
	);
}

/**
 * Formate une heure « 10:00 » en « 10 h » ou « 10 h 30 ».
 *
 * @param string $hhmm Heure.
 * @return string
 */
function ma_format_hour( $hhmm ) {
	if ( ! preg_match( '/^(\d{1,2}):(\d{2})$/', (string) $hhmm, $m ) ) {
		return '';
	}
	return (int) $m[1] . ' h' . ( '00' === $m[2] ? '' : ' ' . $m[2] );
}

/**
 * Regroupe les jours consécutifs aux horaires identiques.
 * Exemple : [ 'Lundi' => 'Fermé', 'Mardi – Dimanche' => '10:00 – 20:00' ].
 *
 * @return array Liste de [ label, value, closed ].
 */
function ma_grouped_hours() {
	$hours  = (array) ma_get( 'hours' );
	$names  = ma_day_names();
	$groups = array();
	foreach ( $names as $d => $name ) {
		$h   = $hours[ $d ] ?? array();
		$key = ! empty( $h['closed'] ) ? 'closed' : ( ( $h['open'] ?? '' ) . '-' . ( $h['close'] ?? '' ) );
		$last = end( $groups );
		if ( $last && $last['key'] === $key && $last['to'] === $d - 1 ) {
			$groups[ count( $groups ) - 1 ]['to'] = $d;
		} else {
			$groups[] = array(
				'key'  => $key,
				'from' => $d,
				'to'   => $d,
				'h'    => $h,
			);
		}
	}
	$out = array();
	foreach ( $groups as $g ) {
		$label = $names[ $g['from'] ] . ( $g['to'] > $g['from'] ? ' – ' . $names[ $g['to'] ] : '' );
		if ( 'closed' === $g['key'] ) {
			$out[] = array( $label, __( 'Fermé', 'maison-atlas-core' ), true );
		} else {
			$out[] = array( $label, $g['h']['open'] . ' – ' . $g['h']['close'], false );
		}
	}
	return $out;
}

/**
 * Résumé court des horaires : « Ouvert du mardi au dimanche, de 10 h à 20 h ».
 *
 * @return string
 */
function ma_hours_summary() {
	$open = array_values( array_filter( ma_grouped_hours(), static fn( $g ) => ! $g[2] ) );
	if ( 1 !== count( $open ) ) {
		return __( 'Consultez nos horaires d’ouverture', 'maison-atlas-core' );
	}
	$hours = (array) ma_get( 'hours' );
	$days  = explode( ' – ', $open[0][0] );
	$h     = null;
	foreach ( $hours as $row ) {
		if ( empty( $row['closed'] ) ) {
			$h = $row;
			break;
		}
	}
	if ( 2 === count( $days ) ) {
		/* translators: 1: first day, 2: last day, 3: opening hour, 4: closing hour. */
		return sprintf( __( 'Ouvert du %1$s au %2$s, de %3$s à %4$s', 'maison-atlas-core' ), mb_strtolower( $days[0] ), mb_strtolower( $days[1] ), ma_format_hour( $h['open'] ), ma_format_hour( $h['close'] ) );
	}
	/* translators: 1: day, 2: opening hour, 3: closing hour. */
	return sprintf( __( 'Ouvert le %1$s, de %2$s à %3$s', 'maison-atlas-core' ), mb_strtolower( $days[0] ), ma_format_hour( $h['open'] ), ma_format_hour( $h['close'] ) );
}

/**
 * Fermetures exceptionnelles, une par ligne : « AAAA-MM-JJ | motif ».
 *
 * @return array date => motif
 */
function ma_closures() {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) ma_get( 'closures' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $parts[0] ) ) {
			$out[ $parts[0] ] = $parts[1] ?? '';
		}
	}
	return $out;
}

/**
 * Adresse sur une ligne.
 *
 * @return string
 */
function ma_address_line() {
	$street = trim( (string) ma_get( 'street' ) );
	$city   = trim( ma_get( 'postcode' ) . ' ' . ma_get( 'city' ) );
	return $street ? $street . ', ' . $city : $city;
}

/**
 * Lien tel: au format international.
 *
 * @param string $number Numéro.
 * @return string
 */
function ma_tel_href( $number ) {
	$digits = preg_replace( '/[^\d+]/', '', (string) $number );
	if ( '' === $digits ) {
		return '';
	}
	if ( str_starts_with( $digits, '0' ) && ! str_starts_with( $digits, '00' ) ) {
		$digits = '+32' . substr( $digits, 1 );
	}
	return 'tel:' . $digits;
}

/**
 * Lien WhatsApp (wa.me).
 *
 * @return string
 */
function ma_whatsapp_href() {
	$tel = ma_tel_href( ma_get( 'whatsapp' ) );
	return $tel ? 'https://wa.me/' . ltrim( substr( $tel, 4 ), '+' ) : '';
}

/**
 * Lien d'itinéraire Google Maps (ouvre l'application sur smartphone).
 *
 * @return string
 */
function ma_directions_href() {
	$custom = trim( (string) ma_get( 'maps_url' ) );
	if ( $custom ) {
		return $custom;
	}
	$dest = ma_get( 'lat' ) && ma_get( 'lng' ) ? ma_get( 'lat' ) . ',' . ma_get( 'lng' ) : ma_get( 'name' ) . ', ' . ma_address_line() . ', Belgique';
	return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $dest );
}

/**
 * URL d'une page par son identifiant interne (enregistré lors de l'installation du contenu).
 *
 * @param string $key Clé (contact, viandes, epicerie...).
 * @return string
 */
function ma_page_url( $key ) {
	$pages = (array) get_option( 'maison_atlas_pages', array() );
	if ( ! empty( $pages[ $key ] ) && get_post_status( $pages[ $key ] ) ) {
		return get_permalink( $pages[ $key ] );
	}
	return home_url( '/' );
}

/**
 * Valeur « à compléter » visible uniquement si la donnée manque.
 *
 * @param string $value Valeur.
 * @param string $label Libellé du champ manquant.
 * @return string HTML échappé.
 */
function ma_or_todo( $value, $label ) {
	if ( '' !== trim( (string) $value ) ) {
		return esc_html( $value );
	}
	/* translators: %s: missing field name. */
	return '<span class="ma-todo">' . esc_html( sprintf( __( '[%s à compléter]', 'maison-atlas-core' ), $label ) ) . '</span>';
}
