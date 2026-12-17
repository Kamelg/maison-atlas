<?php
/**
 * Formulaires de contact et de demande de devis.
 * Sécurité : jeton anti-CSRF, champ piège, délai minimal, limite d'envois par adresse IP (hachée).
 * RGPD : consentement explicite, conservation limitée (purge automatique après 12 mois).
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'ma_register_message_cpt' );
add_action( 'admin_post_nopriv_ma_form', 'ma_handle_form' );
add_action( 'admin_post_ma_form', 'ma_handle_form' );
add_action( 'ma_purge_messages', 'ma_purge_messages' );

/**
 * Type de contenu privé « Messages reçus ».
 */
function ma_register_message_cpt() {
	register_post_type(
		'ma_message',
		array(
			'labels'          => array(
				'name'          => __( 'Messages reçus', 'maison-atlas-core' ),
				'singular_name' => __( 'Message', 'maison-atlas-core' ),
				'menu_name'     => __( 'Messages', 'maison-atlas-core' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'maison-atlas',
			'show_in_rest'    => false,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}

/**
 * Rendu du formulaire.
 *
 * @param array $attrs Attributs du bloc.
 * @return string
 */
function ma_render_form( $attrs ) {
	$type    = ( $attrs['formType'] ?? 'contact' ) === 'special' ? 'special' : 'contact';
	$id      = 'ma-form-' . $type;
	$status  = isset( $_GET['ma_form'], $_GET['ma_type'] ) && $type === $_GET['ma_type'] ? sanitize_key( $_GET['ma_form'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple affichage d'un état.
	$privacy = get_privacy_policy_url();

	ob_start();
	?>
	<div <?php echo ma_wrapper( 'ma-form-wrap' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> id="<?php echo esc_attr( $id ); ?>">
		<?php if ( 'sent' === $status ) : ?>
			<p class="ma-form-notice is-success" role="status"><?php esc_html_e( 'Merci, votre message a bien été envoyé. Nous vous répondons au plus vite.', 'maison-atlas-core' ); ?></p>
		<?php elseif ( $status ) : ?>
			<p class="ma-form-notice is-error" role="alert">
				<?php
				$errors = array(
					'consent' => __( 'Merci de cocher la case de consentement pour que nous puissions vous répondre.', 'maison-atlas-core' ),
					'fields'  => __( 'Merci d’indiquer votre nom, un moyen de vous recontacter et votre message.', 'maison-atlas-core' ),
					'limit'   => __( 'Trop de messages envoyés depuis cette connexion. Merci de réessayer plus tard ou de nous appeler.', 'maison-atlas-core' ),
				);
				echo esc_html( $errors[ $status ] ?? __( 'Le message n’a pas pu être envoyé. Merci de réessayer ou de nous appeler.', 'maison-atlas-core' ) );
				?>
			</p>
		<?php endif; ?>
		<form class="ma-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="ma_form">
			<input type="hidden" name="ma_type" value="<?php echo esc_attr( $type ); ?>">
			<input type="hidden" name="ma_ts" value="<?php echo esc_attr( (string) time() ); ?>">
			<input type="hidden" name="ma_back" value="<?php echo esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ); ?>">
			<?php wp_nonce_field( 'ma_form_' . $type, 'ma_nonce' ); ?>
			<div class="ma-hp" aria-hidden="true">
				<label for="<?php echo esc_attr( $id ); ?>-site">Site web</label>
				<input type="text" id="<?php echo esc_attr( $id ); ?>-site" name="ma_site" tabindex="-1" autocomplete="off">
			</div>
			<p>
				<label for="<?php echo esc_attr( $id ); ?>-name"><?php esc_html_e( 'Nom', 'maison-atlas-core' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $id ); ?>-name" name="ma_name" required autocomplete="name" maxlength="100">
			</p>
			<p>
				<label for="<?php echo esc_attr( $id ); ?>-contact"><?php esc_html_e( 'Téléphone ou e-mail', 'maison-atlas-core' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $id ); ?>-contact" name="ma_contact" required autocomplete="email" maxlength="150">
			</p>
			<?php if ( 'special' === $type ) : ?>
				<p>
					<label for="<?php echo esc_attr( $id ); ?>-occasion"><?php esc_html_e( 'Occasion', 'maison-atlas-core' ); ?></label>
					<select id="<?php echo esc_attr( $id ); ?>-occasion" name="ma_occasion">
						<option value=""><?php esc_html_e( 'Choisir…', 'maison-atlas-core' ); ?></option>
						<?php foreach ( ma_occasions() as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<p>
					<label for="<?php echo esc_attr( $id ); ?>-date"><?php esc_html_e( 'Date souhaitée', 'maison-atlas-core' ); ?> <span class="ma-optional"><?php esc_html_e( '(facultatif)', 'maison-atlas-core' ); ?></span></label>
					<input type="date" id="<?php echo esc_attr( $id ); ?>-date" name="ma_date" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>">
				</p>
				<p>
					<label for="<?php echo esc_attr( $id ); ?>-people"><?php esc_html_e( 'Nombre de personnes', 'maison-atlas-core' ); ?> <span class="ma-optional"><?php esc_html_e( '(facultatif)', 'maison-atlas-core' ); ?></span></label>
					<input type="number" id="<?php echo esc_attr( $id ); ?>-people" name="ma_people" min="1" max="2000" inputmode="numeric">
				</p>
			<?php endif; ?>
			<p class="is-full">
				<label for="<?php echo esc_attr( $id ); ?>-message"><?php echo 'special' === $type ? esc_html__( 'Votre demande (morceaux, quantités, découpe…)', 'maison-atlas-core' ) : esc_html__( 'Message', 'maison-atlas-core' ); ?></label>
				<textarea id="<?php echo esc_attr( $id ); ?>-message" name="ma_message" required rows="5" maxlength="3000"></textarea>
			</p>
			<p class="is-full">
				<label class="ma-consent">
					<input type="checkbox" name="ma_consent" value="1" required>
					<span>
						<?php esc_html_e( 'J’accepte que Maison Atlas utilise ces informations pour répondre à ma demande. Elles ne sont ni revendues ni utilisées à d’autres fins.', 'maison-atlas-core' ); ?>
						<?php if ( $privacy ) : ?>
							<a href="<?php echo esc_url( $privacy ); ?>"><?php esc_html_e( 'Politique de confidentialité', 'maison-atlas-core' ); ?></a>
						<?php endif; ?>
					</span>
				</label>
			</p>
			<p class="is-full">
				<button type="submit" class="wp-element-button"><?php echo 'special' === $type ? esc_html__( 'Envoyer ma demande de devis', 'maison-atlas-core' ) : esc_html__( 'Envoyer le message', 'maison-atlas-core' ); ?></button>
			</p>
		</form>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Occasions proposées pour les devis.
 *
 * @return array
 */
function ma_occasions() {
	return array(
		'aid'      => __( 'Aïd', 'maison-atlas-core' ),
		'mariage'  => __( 'Mariage', 'maison-atlas-core' ),
		'barbecue' => __( 'Barbecue', 'maison-atlas-core' ),
		'colis'    => __( 'Colis de viande', 'maison-atlas-core' ),
		'agneau'   => __( 'Agneau entier ou demi-agneau', 'maison-atlas-core' ),
		'autre'    => __( 'Autre', 'maison-atlas-core' ),
	);
}

/**
 * Redirige vers le formulaire avec un état.
 *
 * @param string $back   URL de retour.
 * @param string $type   Type de formulaire.
 * @param string $status État.
 */
function ma_form_redirect( $back, $type, $status ) {
	$url = add_query_arg(
		array(
			'ma_form' => $status,
			'ma_type' => $type,
		),
		$back
	) . '#ma-form-' . $type;
	wp_safe_redirect( $url );
	exit;
}

/**
 * Traitement de l'envoi.
 */
function ma_handle_form() {
	$type = isset( $_POST['ma_type'] ) && 'special' === $_POST['ma_type'] ? 'special' : 'contact';
	$back = isset( $_POST['ma_back'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['ma_back'] ) ), home_url( '/' ) ) : home_url( '/' );

	if ( ! isset( $_POST['ma_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ma_nonce'] ) ), 'ma_form_' . $type ) ) {
		ma_form_redirect( $back, $type, 'error' );
	}

	// Robots : champ piège rempli ou envoi en moins de 3 secondes → on fait comme si tout allait bien.
	$ts = isset( $_POST['ma_ts'] ) ? absint( $_POST['ma_ts'] ) : 0;
	if ( ! empty( $_POST['ma_site'] ) || ( time() - $ts ) < 3 ) {
		ma_form_redirect( $back, $type, 'sent' );
	}

	// Limite : 5 envois par heure et par adresse IP (stockée uniquement sous forme hachée).
	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key     = 'ma_rl_' . substr( hash_hmac( 'sha256', $ip, wp_salt( 'nonce' ) ), 0, 20 );
	$count   = (int) get_transient( $key );
	if ( $count >= 5 ) {
		ma_form_redirect( $back, $type, 'limit' );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	if ( empty( $_POST['ma_consent'] ) ) {
		ma_form_redirect( $back, $type, 'consent' );
	}

	$name    = sanitize_text_field( wp_unslash( $_POST['ma_name'] ?? '' ) );
	$contact = sanitize_text_field( wp_unslash( $_POST['ma_contact'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['ma_message'] ?? '' ) );
	if ( '' === $name || '' === $contact || '' === $message ) {
		ma_form_redirect( $back, $type, 'fields' );
	}

	$details = array();
	if ( 'special' === $type ) {
		$occasion = sanitize_key( wp_unslash( $_POST['ma_occasion'] ?? '' ) );
		$date     = sanitize_text_field( wp_unslash( $_POST['ma_date'] ?? '' ) );
		$people   = absint( $_POST['ma_people'] ?? 0 );
		$occ      = ma_occasions();
		if ( isset( $occ[ $occasion ] ) ) {
			$details[ __( 'Occasion', 'maison-atlas-core' ) ] = $occ[ $occasion ];
		}
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			$details[ __( 'Date souhaitée', 'maison-atlas-core' ) ] = wp_date( 'l j F Y', strtotime( $date . ' 12:00' ) );
		}
		if ( $people ) {
			$details[ __( 'Personnes', 'maison-atlas-core' ) ] = (string) $people;
		}
	}

	$label = 'special' === $type ? __( 'Demande de devis', 'maison-atlas-core' ) : __( 'Message', 'maison-atlas-core' );
	$body  = $message . "\n\n";
	$body .= __( 'Nom', 'maison-atlas-core' ) . ' : ' . $name . "\n";
	$body .= __( 'Contact', 'maison-atlas-core' ) . ' : ' . $contact . "\n";
	foreach ( $details as $k => $v ) {
		$body .= $k . ' : ' . $v . "\n";
	}

	wp_insert_post(
		array(
			'post_type'    => 'ma_message',
			'post_status'  => 'private',
			'post_title'   => $label . ' — ' . $name,
			'post_content' => $body,
		)
	);

	$to      = ma_get( 'email' ) ? ma_get( 'email' ) : get_option( 'admin_email' );
	$headers = array();
	if ( is_email( $contact ) ) {
		$headers[] = 'Reply-To: ' . str_replace( array( "\r", "\n" ), '', $name ) . ' <' . $contact . '>';
	}
	/* translators: 1: form label, 2: sender name. */
	wp_mail( $to, sprintf( '[Site Maison Atlas] %1$s de %2$s', $label, $name ), $body, $headers );

	ma_form_redirect( $back, $type, 'sent' );
}

/**
 * Purge des messages de plus de 12 mois (minimisation des données).
 */
function ma_purge_messages() {
	$old = get_posts(
		array(
			'post_type'      => 'ma_message',
			'post_status'    => 'any',
			'date_query'     => array( array( 'before' => '12 months ago' ) ),
			'fields'         => 'ids',
			'posts_per_page' => 200,
		)
	);
	foreach ( $old as $id ) {
		wp_delete_post( $id, true );
	}
}
