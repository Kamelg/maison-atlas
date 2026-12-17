<?php
/**
 * Blocs dynamiques alimentés par les Réglages Maison Atlas.
 * Rendu côté serveur (PHP) : aucune compilation JavaScript nécessaire.
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Définition des blocs : nom => [ titre, icône, attributs, rendu ].
 *
 * @return array
 */
function ma_blocks_definitions() {
	return array(
		'hours-summary' => array(
			'title'      => __( 'Résumé des horaires', 'maison-atlas-core' ),
			'icon'       => 'clock',
			'attributes' => array(),
			'render'     => 'ma_render_hours_summary',
		),
		'contact-info'  => array(
			'title'      => __( 'Coordonnées', 'maison-atlas-core' ),
			'icon'       => 'location',
			'attributes' => array(
				'compact' => array(
					'type'    => 'boolean',
					'default' => false,
					'label'   => __( 'Version courte (pied de page)', 'maison-atlas-core' ),
				),
			),
			'render'     => 'ma_render_contact_info',
		),
		'hours'         => array(
			'title'      => __( 'Horaires d’ouverture', 'maison-atlas-core' ),
			'icon'       => 'calendar-alt',
			'attributes' => array(
				'showStatus' => array(
					'type'    => 'boolean',
					'default' => true,
					'label'   => __( 'Afficher « Ouvert / Fermé »', 'maison-atlas-core' ),
				),
			),
			'render'     => 'ma_render_hours',
		),
		'actions'       => array(
			'title'      => __( 'Boutons Appeler / WhatsApp / Itinéraire', 'maison-atlas-core' ),
			'icon'       => 'phone',
			'attributes' => array(
				'light' => array(
					'type'    => 'boolean',
					'default' => false,
					'label'   => __( 'Version claire (sur fond sombre)', 'maison-atlas-core' ),
				),
			),
			'render'     => 'ma_render_actions',
		),
		'call-button'   => array(
			'title'      => __( 'Bouton Appeler (en-tête)', 'maison-atlas-core' ),
			'icon'       => 'phone',
			'attributes' => array(),
			'render'     => 'ma_render_call_button',
		),
		'mobile-bar'    => array(
			'title'      => __( 'Barre d’actions mobile', 'maison-atlas-core' ),
			'icon'       => 'smartphone',
			'attributes' => array(),
			'render'     => 'ma_render_mobile_bar',
		),
		'map'           => array(
			'title'      => __( 'Plan d’accès', 'maison-atlas-core' ),
			'icon'       => 'location-alt',
			'attributes' => array(
				'mediaId' => array(
					'type'    => 'number',
					'default' => 0,
					'label'   => __( 'ID de l’image du plan (médiathèque)', 'maison-atlas-core' ),
				),
			),
			'render'     => 'ma_render_map',
		),
		'form'          => array(
			'title'      => __( 'Formulaire de contact', 'maison-atlas-core' ),
			'icon'       => 'email',
			'attributes' => array(
				'formType' => array(
					'type'    => 'string',
					'default' => 'contact',
					'label'   => __( 'Type : contact ou devis', 'maison-atlas-core' ),
					'options' => array(
						'contact' => __( 'Question / contact', 'maison-atlas-core' ),
						'special' => __( 'Demande de devis (fêtes, grosses quantités)', 'maison-atlas-core' ),
					),
				),
			),
			'render'     => 'ma_render_form',
		),
		'promotions'    => array(
			'title'      => __( 'Offres du moment', 'maison-atlas-core' ),
			'icon'       => 'tag',
			'attributes' => array(
				'limit'     => array(
					'type'    => 'number',
					'default' => 3,
					'label'   => __( 'Nombre d’offres affichées', 'maison-atlas-core' ),
				),
				'showEmpty' => array(
					'type'    => 'boolean',
					'default' => false,
					'label'   => __( 'Afficher un message s’il n’y a aucune offre (sinon la section disparaît)', 'maison-atlas-core' ),
				),
			),
			'render'     => 'ma_render_promotions',
		),
		'legal-info'    => array(
			'title'      => __( 'Identification de l’entreprise', 'maison-atlas-core' ),
			'icon'       => 'id',
			'attributes' => array(),
			'render'     => 'ma_render_legal_info',
		),
		'allergens'     => array(
			'title'      => __( 'Tableau des allergènes', 'maison-atlas-core' ),
			'icon'       => 'warning',
			'attributes' => array(),
			'render'     => 'ma_render_allergens',
		),
	);
}

add_action( 'init', 'ma_register_blocks' );

/**
 * Enregistrement des blocs et du script d'éditeur commun.
 */
function ma_register_blocks() {
	wp_register_script(
		'ma-blocks-editor',
		MA_CORE_URL . 'assets/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-i18n' ),
		MA_CORE_VERSION,
		true
	);
	wp_register_style( 'ma-blocks', MA_CORE_URL . 'assets/blocks.css', array(), MA_CORE_VERSION );
	wp_register_script( 'ma-open-status', MA_CORE_URL . 'assets/open-status.js', array(), MA_CORE_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	$defs = array();
	foreach ( ma_blocks_definitions() as $slug => $def ) {
		$attributes = array();
		foreach ( $def['attributes'] as $key => $attr ) {
			$attributes[ $key ] = array(
				'type'    => $attr['type'],
				'default' => $attr['default'],
			);
		}
		register_block_type(
			'maison-atlas/' . $slug,
			array(
				'api_version'     => 3,
				'title'           => $def['title'],
				'category'        => 'widgets',
				'attributes'      => $attributes,
				'render_callback' => $def['render'],
				'editor_script'   => 'ma-blocks-editor',
				'style'           => 'ma-blocks',
				'supports'        => array(
					'html'  => false,
					'align' => array( 'wide', 'full' ),
				),
			)
		);
		$defs[] = array(
			'name'       => 'maison-atlas/' . $slug,
			'title'      => $def['title'],
			'icon'       => $def['icon'],
			'attributes' => $def['attributes'],
		);
	}
	wp_add_inline_script( 'ma-blocks-editor', 'window.maBlocks = ' . wp_json_encode( $defs ) . ';', 'before' );
}

/**
 * Feuille de style des blocs également en front si un bloc est présent dans les parties de modèle.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'ma-blocks' );
	}
);

/* ------------------------------------------------------------------ */
/* Rendus                                                             */
/* ------------------------------------------------------------------ */

/**
 * Attributs du conteneur (classes d'alignement, etc.).
 *
 * @param string $class Classe propre au bloc.
 * @return string
 */
function ma_wrapper( $class ) {
	return get_block_wrapper_attributes( array( 'class' => $class ) );
}

/**
 * Résumé des horaires (bandeau supérieur).
 */
function ma_render_hours_summary() {
	return '<p ' . ma_wrapper( 'ma-hours-summary' ) . '>' . esc_html( ma_hours_summary() ) . '</p>';
}

/**
 * Coordonnées.
 *
 * @param array $attrs Attributs.
 */
function ma_render_contact_info( $attrs ) {
	$phone = ma_get( 'phone' );
	$email = ma_get( 'email' );
	if ( ! empty( $attrs['compact'] ) ) {
		$lines   = array();
		$lines[] = ma_get( 'street' ) ? esc_html( ma_address_line() ) : ma_or_todo( '', __( 'Adresse', 'maison-atlas-core' ) ) . ', ' . esc_html( trim( ma_get( 'postcode' ) . ' ' . ma_get( 'city' ) ) );
		$lines[] = $phone ? '<a href="' . esc_url( ma_tel_href( $phone ) ) . '">' . esc_html( $phone ) . '</a>' : ma_or_todo( '', __( 'Téléphone', 'maison-atlas-core' ) );
		if ( $email ) {
			$lines[] = '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>';
		}
		$lines[] = esc_html( ma_hours_summary() );
		return '<p ' . ma_wrapper( 'ma-contact-compact' ) . '>' . implode( '<br>', $lines ) . '</p>';
	}

	$rows = array(
		__( 'Adresse', 'maison-atlas-core' )   => ( ma_get( 'street' ) ? esc_html( ma_get( 'street' ) ) : ma_or_todo( '', __( 'Rue et numéro', 'maison-atlas-core' ) ) ) . '<br>' . esc_html( trim( ma_get( 'postcode' ) . ' ' . ma_get( 'city' ) ) ),
		__( 'Téléphone', 'maison-atlas-core' ) => $phone ? '<a href="' . esc_url( ma_tel_href( $phone ) ) . '">' . esc_html( $phone ) . '</a>' : ma_or_todo( '', __( 'Téléphone', 'maison-atlas-core' ) ),
	);
	if ( ma_get( 'whatsapp' ) ) {
		$rows['WhatsApp'] = '<a href="' . esc_url( ma_whatsapp_href() ) . '">' . esc_html( ma_get( 'whatsapp' ) ) . '</a>';
	}
	if ( $email ) {
		$rows[ __( 'E-mail', 'maison-atlas-core' ) ] = '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>';
	}
	if ( ma_get( 'parking' ) ) {
		$rows[ __( 'Parking', 'maison-atlas-core' ) ] = esc_html( ma_get( 'parking' ) );
	}
	if ( ma_get( 'payments' ) ) {
		$rows[ __( 'Paiement', 'maison-atlas-core' ) ] = esc_html( ma_get( 'payments' ) );
	}
	$html = '<dl ' . ma_wrapper( 'ma-contact-info' ) . '>';
	foreach ( $rows as $label => $value ) {
		$html .= '<dt>' . esc_html( $label ) . '</dt><dd>' . $value . '</dd>';
	}
	return $html . '</dl>';
}

/**
 * Données d'horaires pour le script « Ouvert / Fermé ».
 *
 * @return string JSON.
 */
function ma_hours_json() {
	$data = array();
	foreach ( (array) ma_get( 'hours' ) as $d => $h ) {
		$data[ $d ] = empty( $h['closed'] ) ? array( $h['open'], $h['close'] ) : null;
	}
	return wp_json_encode(
		array(
			'hours'    => $data,
			'closures' => array_keys( ma_closures() ),
			'tz'       => wp_timezone_string(),
		)
	);
}

/**
 * Badge « Ouvert / Fermé » calculé dans le navigateur (compatible avec la mise en cache des pages).
 *
 * @return string
 */
function ma_open_status_badge() {
	wp_enqueue_script( 'ma-open-status' );
	return '<p class="ma-open-status" data-ma-hours="' . esc_attr( ma_hours_json() ) . '" aria-live="polite"><span class="ma-open-status__dot" aria-hidden="true"></span><span class="ma-open-status__text">' . esc_html( ma_hours_summary() ) . '</span></p>';
}

/**
 * Tableau des horaires.
 *
 * @param array $attrs Attributs.
 */
function ma_render_hours( $attrs ) {
	$html = '<div ' . ma_wrapper( 'ma-hours' ) . '>';
	if ( ! empty( $attrs['showStatus'] ) ) {
		$html .= ma_open_status_badge();
	}
	$html .= '<table class="ma-hours__table"><caption>' . esc_html__( 'Horaires', 'maison-atlas-core' ) . '</caption><tbody>';
	foreach ( ma_grouped_hours() as $row ) {
		$html .= '<tr><th scope="row">' . esc_html( $row[0] ) . '</th><td' . ( $row[2] ? ' class="is-closed"' : '' ) . '>' . esc_html( $row[1] ) . '</td></tr>';
	}
	$html .= '</tbody></table>';
	$closures = array_filter(
		ma_closures(),
		static fn( $date ) => $date >= wp_date( 'Y-m-d' ),
		ARRAY_FILTER_USE_KEY
	);
	if ( $closures ) {
		$html .= '<p class="ma-hours__closures"><strong>' . esc_html__( 'Fermetures exceptionnelles :', 'maison-atlas-core' ) . '</strong> ';
		$items = array();
		foreach ( array_slice( $closures, 0, 5, true ) as $date => $why ) {
			$items[] = esc_html( wp_date( 'l j F', strtotime( $date . ' 12:00' ) ) . ( $why ? ' (' . $why . ')' : '' ) );
		}
		$html .= implode( ', ', $items ) . '</p>';
	}
	return $html . '</div>';
}

/**
 * Icône SVG décorative.
 *
 * @param string $name Nom.
 * @return string
 */
function ma_svg( $name ) {
	$p = array(
		'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'chat'  => '<path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.1-5.6A8.4 8.4 0 1 1 21 11.5z"/>',
		'route' => '<path d="M3 11 21 3l-8 18-2-8z"/>',
		'bag'   => '<path d="M5 8h14l-1.2 12H6.2z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/>',
	);
	return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( $p[ $name ] ?? '' ) . '</svg>';
}

/**
 * Liste des actions disponibles selon les réglages.
 *
 * @return array
 */
function ma_action_links() {
	$links = array();
	$tel   = ma_tel_href( ma_get( 'phone' ) );
	$links['call'] = array(
		'label' => __( 'Appeler', 'maison-atlas-core' ),
		'href'  => $tel ? $tel : ma_page_url( 'contact' ),
		'icon'  => 'phone',
	);
	if ( ma_whatsapp_href() ) {
		$links['whatsapp'] = array(
			'label' => 'WhatsApp',
			'href'  => ma_whatsapp_href(),
			'icon'  => 'chat',
		);
	}
	$links['directions'] = array(
		'label' => __( 'Itinéraire', 'maison-atlas-core' ),
		'href'  => ma_directions_href(),
		'icon'  => 'route',
	);
	return $links;
}

/**
 * Boutons d'action.
 *
 * @param array $attrs Attributs.
 */
function ma_render_actions( $attrs ) {
	$html  = '<div ' . ma_wrapper( 'ma-actions' . ( ! empty( $attrs['light'] ) ? ' is-light' : '' ) ) . '>';
	$first = true;
	foreach ( ma_action_links() as $key => $link ) {
		$external = 'directions' === $key || 'whatsapp' === $key;
		$html    .= sprintf(
			'<a class="ma-action%s" href="%s"%s>%s<span>%s</span></a>',
			$first ? ' is-primary' : '',
			esc_url( $link['href'] ),
			$external ? ' target="_blank" rel="noopener"' : '',
			ma_svg( $link['icon'] ),
			esc_html( $link['label'] ) . ( $external ? '<span class="screen-reader-text"> ' . esc_html__( '(nouvel onglet)', 'maison-atlas-core' ) . '</span>' : '' )
		);
		$first = false;
	}
	return $html . '</div>';
}

/**
 * Bouton Appeler compact pour l'en-tête.
 */
function ma_render_call_button() {
	$link = ma_action_links()['call'];
	return '<a ' . ma_wrapper( 'ma-call-button' ) . ' href="' . esc_url( $link['href'] ) . '">' . ma_svg( 'phone' ) . '<span>' . esc_html( $link['label'] ) . '</span></a>';
}

/**
 * Barre d'actions fixe sur mobile.
 */
function ma_render_mobile_bar() {
	$links          = ma_action_links();
	$links['order'] = array(
		'label' => __( 'Commander', 'maison-atlas-core' ),
		'href'  => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : ma_page_url( 'contact' ),
		'icon'  => 'bag',
	);
	$html = '<nav class="ma-mobile-bar" aria-label="' . esc_attr__( 'Actions rapides', 'maison-atlas-core' ) . '">';
	foreach ( $links as $key => $link ) {
		$html .= sprintf(
			'<a href="%s"%s%s>%s%s</a>',
			esc_url( $link['href'] ),
			'order' === $key ? ' class="is-primary"' : '',
			'directions' === $key || 'whatsapp' === $key ? ' target="_blank" rel="noopener"' : '',
			ma_svg( $link['icon'] ),
			esc_html( $link['label'] )
		);
	}
	return $html . '</nav>';
}

/**
 * Plan d'accès : image statique (aucun cookie tiers) + lien d'itinéraire.
 *
 * @param array $attrs Attributs.
 */
function ma_render_map( $attrs ) {
	$img  = ! empty( $attrs['mediaId'] ) ? wp_get_attachment_image( (int) $attrs['mediaId'], 'large', false, array( 'loading' => 'lazy' ) ) : '';
	$link = '<a class="ma-map__link" href="' . esc_url( ma_directions_href() ) . '" target="_blank" rel="noopener">' . esc_html__( 'Ouvrir l’itinéraire dans Google Maps', 'maison-atlas-core' ) . '<span class="screen-reader-text"> ' . esc_html__( '(nouvel onglet)', 'maison-atlas-core' ) . '</span></a>';
	if ( ! $img ) {
		$img = '<div class="ma-map__placeholder"><p>' . esc_html__( 'Plan d’accès', 'maison-atlas-core' ) . '</p><p class="ma-note">' . esc_html__( '[Image du plan à ajouter une fois l’adresse connue]', 'maison-atlas-core' ) . '</p></div>';
	}
	return '<div ' . ma_wrapper( 'ma-map' ) . '>' . $img . $link . '</div>';
}

/**
 * Identification de l'entreprise (mentions légales).
 */
function ma_render_legal_info() {
	$rows = array(
		__( 'Nom commercial', 'maison-atlas-core' )           => esc_html( ma_get( 'name' ) ),
		__( 'Dénomination et forme juridique', 'maison-atlas-core' ) => ma_or_todo( trim( ma_get( 'legal_name' ) . ' ' . ma_get( 'legal_form' ) ), __( 'Société', 'maison-atlas-core' ) ),
		__( 'Siège / établissement', 'maison-atlas-core' )    => ma_get( 'street' ) ? esc_html( ma_address_line() ) : ma_or_todo( '', __( 'Adresse', 'maison-atlas-core' ) ),
		__( 'Numéro d’entreprise (BCE)', 'maison-atlas-core' ) => ma_or_todo( ma_get( 'bce' ), 'BCE' ),
		__( 'Numéro de TVA', 'maison-atlas-core' )            => ma_or_todo( ma_get( 'vat' ), __( 'TVA', 'maison-atlas-core' ) ),
		__( 'E-mail', 'maison-atlas-core' )                   => ma_or_todo( ma_get( 'email' ), 'E-mail' ),
		__( 'Téléphone', 'maison-atlas-core' )                => ma_or_todo( ma_get( 'phone' ), __( 'Téléphone', 'maison-atlas-core' ) ),
	);
	$html = '<dl ' . ma_wrapper( 'ma-contact-info ma-legal-info' ) . '>';
	foreach ( $rows as $label => $value ) {
		$html .= '<dt>' . esc_html( $label ) . '</dt><dd>' . $value . '</dd>';
	}
	return $html . '</dl>';
}

/**
 * Tableau des allergènes des produits (règlement UE 1169/2011).
 */
function ma_render_allergens() {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return '';
	}
	$products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => -1,
			'orderby' => 'title',
			'order'   => 'ASC',
		)
	);
	$rows = '';
	foreach ( $products as $product ) {
		$allergens = (string) $product->get_meta( '_ma_allergens' );
		if ( '' === trim( $allergens ) ) {
			continue;
		}
		$rows .= '<tr><th scope="row"><a href="' . esc_url( $product->get_permalink() ) . '">' . esc_html( $product->get_name() ) . '</a></th><td>' . esc_html( $allergens ) . '</td></tr>';
	}
	if ( ! $rows ) {
		return '<p ' . ma_wrapper( 'ma-note' ) . '>' . esc_html__( 'Aucune information sur les allergènes n’a encore été saisie. Renseignez-la dans chaque fiche produit (onglet « Maison Atlas »).', 'maison-atlas-core' ) . '</p>';
	}
	return '<div ' . ma_wrapper( 'ma-table-wrap' ) . '><table class="ma-table"><thead><tr><th scope="col">' . esc_html__( 'Produit', 'maison-atlas-core' ) . '</th><th scope="col">' . esc_html__( 'Allergènes', 'maison-atlas-core' ) . '</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

/**
 * Offres du moment : produits en promotion. La section disparaît s'il n'y en a aucune.
 *
 * @param array $attrs Attributs.
 */
function ma_render_promotions( $attrs ) {
	if ( ! function_exists( 'wc_get_product_ids_on_sale' ) ) {
		return '';
	}
	$ids = array_filter( array_map( 'absint', wc_get_product_ids_on_sale() ) );
	$products = $ids ? wc_get_products(
		array(
			'include' => $ids,
			'status'  => 'publish',
			'limit'   => max( 1, (int) ( $attrs['limit'] ?? 3 ) ),
			'orderby' => 'date',
		)
	) : array();
	$products = array_values( array_filter( $products, static fn( $p ) => $p->get_parent_id() === 0 && $p->is_visible() ) );

	if ( ! $products ) {
		if ( empty( $attrs['showEmpty'] ) ) {
			return '';
		}
		return '<p ' . ma_wrapper( 'ma-promotions-empty' ) . '>' . esc_html__( 'Aucune offre en cours pour le moment. Revenez bientôt, ou passez nous voir en magasin.', 'maison-atlas-core' ) . '</p>';
	}

	$html = '<div ' . ma_wrapper( 'ma-promotions' ) . '><ul class="ma-product-grid">';
	foreach ( $products as $product ) {
		$cats  = wc_get_product_category_list( $product->get_id(), ', ' );
		$until = $product->get_date_on_sale_to();
		$html .= '<li class="ma-product-card">';
		$html .= '<div class="ma-product-card__media">' . $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ) . '<span class="ma-badge">' . esc_html__( 'Promo', 'maison-atlas-core' ) . '</span></div>';
		$html .= '<div class="ma-product-card__body">';
		if ( $cats ) {
			$html .= '<p class="ma-product-card__cat">' . wp_strip_all_tags( $cats ) . '</p>';
		}
		$html .= '<h3 class="ma-product-card__title"><a href="' . esc_url( $product->get_permalink() ) . '">' . esc_html( $product->get_name() ) . '</a></h3>';
		$html .= '<p class="ma-product-card__price">' . wp_kses_post( $product->get_price_html() ) . '</p>';
		if ( $until ) {
			/* translators: %s: end date. */
			$html .= '<p class="ma-product-card__until">' . esc_html( sprintf( __( 'Jusqu’au %s', 'maison-atlas-core' ), wp_date( 'j F', $until->getTimestamp() ) ) ) . '</p>';
		}
		if ( $product->is_purchasable() && $product->is_in_stock() ) {
			$html .= '<a class="ma-product-card__add wp-element-button" href="' . esc_url( $product->add_to_cart_url() ) . '" rel="nofollow">' . esc_html__( 'Ajouter à ma commande', 'maison-atlas-core' ) . '<span class="screen-reader-text"> : ' . esc_html( $product->get_name() ) . '</span></a>';
		} else {
			$html .= '<a class="ma-product-card__add is-secondary" href="' . esc_url( $product->get_permalink() ) . '">' . esc_html__( 'Voir le produit', 'maison-atlas-core' ) . '</a>';
		}
		$html .= '</div></li>';
	}
	return $html . '</ul></div>';
}

/**
 * Y a-t-il au moins une offre en cours ?
 *
 * @return bool
 */
function ma_has_promotions() {
	return '' !== ma_render_promotions( array( 'limit' => 1 ) );
}

/**
 * Masque entièrement une section (groupe avec la classe « ma-si-promotions »)
 * lorsqu'aucune offre n'est en cours : jamais de section vide ni de fausse promotion.
 */
add_filter(
	'render_block_core/group',
	static function ( $content, $block ) {
		$class = $block['attrs']['className'] ?? '';
		if ( str_contains( $class, 'ma-si-promotions' ) && ! is_admin() && ! ma_has_promotions() ) {
			return '';
		}
		return $content;
	},
	10,
	2
);
