<?php
/**
 * Page « Réglages Maison Atlas » : source unique des informations du commerce.
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'ma_settings_menu' );
add_action( 'admin_init', 'ma_settings_register' );

/**
 * Menu d'administration.
 */
function ma_settings_menu() {
	add_menu_page(
		__( 'Maison Atlas', 'maison-atlas-core' ),
		__( 'Maison Atlas', 'maison-atlas-core' ),
		'manage_options',
		'maison-atlas',
		'ma_settings_page',
		'dashicons-store',
		3
	);
}

/**
 * Enregistrement de l'option.
 */
function ma_settings_register() {
	register_setting(
		'maison_atlas',
		'maison_atlas_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'ma_settings_sanitize',
			'default'           => ma_default_settings(),
		)
	);
}

/**
 * Nettoyage et validation de toutes les valeurs saisies.
 *
 * @param mixed $input Données brutes.
 * @return array
 */
function ma_settings_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();
	$d     = ma_default_settings();
	$out   = array();

	foreach ( array( 'name', 'legal_name', 'legal_form', 'bce', 'vat', 'street', 'postcode', 'city', 'phone', 'whatsapp', 'parking', 'payments' ) as $k ) {
		$out[ $k ] = sanitize_text_field( wp_unslash( $input[ $k ] ?? '' ) );
	}
	$out['email']     = sanitize_email( wp_unslash( $input['email'] ?? '' ) );
	$out['maps_url']  = esc_url_raw( wp_unslash( $input['maps_url'] ?? '' ) );
	$out['facebook']  = esc_url_raw( wp_unslash( $input['facebook'] ?? '' ) );
	$out['instagram'] = esc_url_raw( wp_unslash( $input['instagram'] ?? '' ) );
	foreach ( array( 'lat', 'lng' ) as $k ) {
		$v         = str_replace( ',', '.', sanitize_text_field( wp_unslash( $input[ $k ] ?? '' ) ) );
		$out[ $k ] = is_numeric( $v ) ? $v : '';
	}

	$out['hours'] = array();
	for ( $day = 1; $day <= 7; $day++ ) {
		$row   = $input['hours'][ $day ] ?? array();
		$open  = sanitize_text_field( $row['open'] ?? '' );
		$close = sanitize_text_field( $row['close'] ?? '' );
		$valid = preg_match( '/^\d{2}:\d{2}$/', $open ) && preg_match( '/^\d{2}:\d{2}$/', $close ) && $open < $close;
		$out['hours'][ $day ] = array(
			'closed' => ! empty( $row['closed'] ) || ! $valid,
			'open'   => $valid ? $open : $d['hours'][ $day ]['open'],
			'close'  => $valid ? $close : $d['hours'][ $day ]['close'],
		);
	}
	$out['closures'] = sanitize_textarea_field( wp_unslash( $input['closures'] ?? '' ) );

	$out['order_enabled']    = empty( $input['order_enabled'] ) ? 0 : 1;
	$out['demo_mode']        = empty( $input['demo_mode'] ) ? 0 : 1;
	$out['lead_hours']       = min( 168, max( 0, absint( $input['lead_hours'] ?? 24 ) ) );
	$out['slot_minutes']     = in_array( absint( $input['slot_minutes'] ?? 60 ), array( 30, 60, 120 ), true ) ? absint( $input['slot_minutes'] ) : 60;
	$out['slot_capacity']    = min( 100, absint( $input['slot_capacity'] ?? 0 ) );
	$out['days_ahead']       = min( 60, max( 1, absint( $input['days_ahead'] ?? 14 ) ) );
	$out['weight_tolerance'] = min( 50, absint( $input['weight_tolerance'] ?? 10 ) );

	return $out;
}

/**
 * Champ texte.
 *
 * @param string $key   Clé.
 * @param string $label Libellé.
 * @param string $help  Aide.
 * @param string $type  Type HTML.
 */
function ma_field( $key, $label, $help = '', $type = 'text' ) {
	$id = 'ma-' . $key;
	printf(
		'<tr><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="%3$s" id="%1$s" name="maison_atlas_settings[%4$s]" value="%5$s" class="regular-text"%6$s>%7$s</td></tr>',
		esc_attr( $id ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $key ),
		esc_attr( ma_get( $key ) ),
		$help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '',
		$help ? '<p class="description" id="' . esc_attr( $id ) . '-help">' . esc_html( $help ) . '</p>' : ''
	);
}

/**
 * Case à cocher.
 *
 * @param string $key   Clé.
 * @param string $label Libellé.
 * @param string $help  Aide.
 */
function ma_checkbox( $key, $label, $help = '' ) {
	printf(
		'<tr><th scope="row">%1$s</th><td><label><input type="checkbox" name="maison_atlas_settings[%2$s]" value="1"%3$s> %4$s</label></td></tr>',
		esc_html( $label ),
		esc_attr( $key ),
		checked( (int) ma_get( $key ), 1, false ),
		esc_html( $help )
	);
}

/**
 * Affichage de la page.
 */
function ma_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$hours = (array) ma_get( 'hours' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Réglages Maison Atlas', 'maison-atlas-core' ); ?></h1>
		<p><?php esc_html_e( 'Ces informations alimentent tout le site : en-tête, pied de page, page Contact, boutons d’appel, données pour Google. Modifiez-les ici une seule fois.', 'maison-atlas-core' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'maison_atlas' ); ?>

			<h2><?php esc_html_e( 'Coordonnées', 'maison-atlas-core' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				ma_field( 'name', __( 'Nom commercial', 'maison-atlas-core' ) );
				ma_field( 'street', __( 'Rue et numéro', 'maison-atlas-core' ) );
				ma_field( 'postcode', __( 'Code postal', 'maison-atlas-core' ) );
				ma_field( 'city', __( 'Localité', 'maison-atlas-core' ) );
				ma_field( 'phone', __( 'Téléphone', 'maison-atlas-core' ), __( 'Format belge accepté, ex. 061 00 00 00. Le bouton « Appeler » fonctionne sur smartphone.', 'maison-atlas-core' ), 'tel' );
				ma_field( 'whatsapp', __( 'Numéro WhatsApp', 'maison-atlas-core' ), __( 'Laisser vide pour masquer le bouton WhatsApp.', 'maison-atlas-core' ), 'tel' );
				ma_field( 'email', __( 'E-mail de contact', 'maison-atlas-core' ), __( 'Reçoit aussi les messages des formulaires.', 'maison-atlas-core' ), 'email' );
				ma_field( 'parking', __( 'Parking', 'maison-atlas-core' ) );
				ma_field( 'payments', __( 'Moyens de paiement', 'maison-atlas-core' ) );
				ma_field( 'maps_url', __( 'Lien Google Maps (facultatif)', 'maison-atlas-core' ), __( 'Lien « Partager » de votre fiche Google. Sinon, l’itinéraire est calculé depuis l’adresse.', 'maison-atlas-core' ), 'url' );
				ma_field( 'lat', __( 'Latitude (facultatif)', 'maison-atlas-core' ) );
				ma_field( 'lng', __( 'Longitude (facultatif)', 'maison-atlas-core' ) );
				ma_field( 'facebook', __( 'Page Facebook', 'maison-atlas-core' ), '', 'url' );
				ma_field( 'instagram', __( 'Compte Instagram', 'maison-atlas-core' ), '', 'url' );
				?>
			</table>

			<h2><?php esc_html_e( 'Horaires', 'maison-atlas-core' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php foreach ( ma_day_names() as $d => $name ) : ?>
					<?php $h = $hours[ $d ] ?? array(); ?>
					<tr>
						<th scope="row"><?php echo esc_html( $name ); ?></th>
						<td>
							<label><input type="checkbox" name="maison_atlas_settings[hours][<?php echo (int) $d; ?>][closed]" value="1" <?php checked( ! empty( $h['closed'] ) ); ?>> <?php esc_html_e( 'Fermé', 'maison-atlas-core' ); ?></label>
							&nbsp;
							<label><?php esc_html_e( 'de', 'maison-atlas-core' ); ?> <input type="time" name="maison_atlas_settings[hours][<?php echo (int) $d; ?>][open]" value="<?php echo esc_attr( $h['open'] ?? '' ); ?>"></label>
							<label><?php esc_html_e( 'à', 'maison-atlas-core' ); ?> <input type="time" name="maison_atlas_settings[hours][<?php echo (int) $d; ?>][close]" value="<?php echo esc_attr( $h['close'] ?? '' ); ?>"></label>
						</td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><label for="ma-closures"><?php esc_html_e( 'Fermetures exceptionnelles', 'maison-atlas-core' ); ?></label></th>
					<td>
						<textarea id="ma-closures" name="maison_atlas_settings[closures]" rows="4" class="large-text code" aria-describedby="ma-closures-help"><?php echo esc_textarea( ma_get( 'closures' ) ); ?></textarea>
						<p class="description" id="ma-closures-help"><?php esc_html_e( 'Une date par ligne, au format AAAA-MM-JJ | motif. Exemple : 2027-01-01 | Jour de l’an. Ces jours ne sont pas proposés pour le retrait.', 'maison-atlas-core' ); ?></p>
					</td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Commande et retrait', 'maison-atlas-core' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				ma_checkbox( 'order_enabled', __( 'Commande en ligne', 'maison-atlas-core' ), __( 'Activer la commande avec retrait en magasin. Décoché : les produits restent visibles, sans bouton d’achat.', 'maison-atlas-core' ) );
				ma_field( 'lead_hours', __( 'Délai minimum (heures)', 'maison-atlas-core' ), __( 'Temps de préparation minimum entre la commande et le retrait.', 'maison-atlas-core' ), 'number' );
				?>
				<tr>
					<th scope="row"><label for="ma-slot"><?php esc_html_e( 'Durée d’un créneau', 'maison-atlas-core' ); ?></label></th>
					<td><select id="ma-slot" name="maison_atlas_settings[slot_minutes]">
						<?php foreach ( array( 30, 60, 120 ) as $m ) : ?>
							<option value="<?php echo (int) $m; ?>" <?php selected( (int) ma_get( 'slot_minutes' ), $m ); ?>><?php echo esc_html( $m . ' min' ); ?></option>
						<?php endforeach; ?>
					</select></td>
				</tr>
				<?php
				ma_field( 'slot_capacity', __( 'Commandes max. par créneau', 'maison-atlas-core' ), __( '0 = pas de limite.', 'maison-atlas-core' ), 'number' );
				ma_field( 'days_ahead', __( 'Réservation jusqu’à (jours)', 'maison-atlas-core' ), '', 'number' );
				ma_field( 'weight_tolerance', __( 'Écart de poids annoncé (%)', 'maison-atlas-core' ), __( 'Affiché aux clients : le montant final est calculé à la pesée.', 'maison-atlas-core' ), 'number' );
				?>
			</table>

			<h2><?php esc_html_e( 'Informations légales', 'maison-atlas-core' ); ?></h2>
			<p><?php esc_html_e( 'Obligatoires avant la mise en ligne publique (Code de droit économique). Elles apparaissent dans les mentions légales.', 'maison-atlas-core' ); ?></p>
			<table class="form-table" role="presentation">
				<?php
				ma_field( 'legal_name', __( 'Dénomination de la société', 'maison-atlas-core' ) );
				ma_field( 'legal_form', __( 'Forme juridique', 'maison-atlas-core' ), __( 'Ex. SRL', 'maison-atlas-core' ) );
				ma_field( 'bce', __( 'Numéro d’entreprise (BCE)', 'maison-atlas-core' ) );
				ma_field( 'vat', __( 'Numéro de TVA', 'maison-atlas-core' ) );
				?>
			</table>

			<h2><?php esc_html_e( 'Démonstration', 'maison-atlas-core' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php ma_checkbox( 'demo_mode', __( 'Mode démonstration', 'maison-atlas-core' ), __( 'Affiche un bandeau « site de démonstration » et empêche l’indexation par les moteurs de recherche.', 'maison-atlas-core' ) ); ?>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Mode démonstration : bandeau visible + pas d'indexation.
 */
add_action(
	'wp_body_open',
	static function () {
		if ( ! ma_get( 'demo_mode' ) ) {
			return;
		}
		echo '<div class="ma-demo-banner" role="note">' . esc_html__( 'Site de démonstration : produits, prix et photos sont provisoires. Les commandes passées ici ne sont pas traitées.', 'maison-atlas-core' ) . '</div>';
	}
);
add_filter(
	'wp_robots',
	static function ( $robots ) {
		if ( ma_get( 'demo_mode' ) ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		return $robots;
	}
);
