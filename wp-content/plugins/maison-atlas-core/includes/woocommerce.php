<?php
/**
 * Commande en ligne et retrait en magasin (WooCommerce).
 *
 * - Vente au poids : prix au kilo, vente par portions (ex. 250 g), prix estimé, montant définitif à la pesée.
 * - Pas de livraison : retrait uniquement, adresse non demandée.
 * - Créneau de retrait obligatoire (champ de commande WooCommerce), selon horaires, délai et capacité.
 * - Statuts : Reçue → Confirmée → Prête à retirer → Retirée, avec e-mails.
 * - Disponibilité : En stock / Sur commande / Épuisé.
 * - Allergènes par produit.
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

const MA_SLOT_FIELD = 'maison-atlas/pickup-slot';

/* ------------------------------------------------------------------ */
/* Vente au poids : champs produit                                    */
/* ------------------------------------------------------------------ */

add_filter(
	'woocommerce_product_data_tabs',
	static function ( $tabs ) {
		$tabs['maison_atlas'] = array(
			'label'    => __( 'Maison Atlas', 'maison-atlas-core' ),
			'target'   => 'ma_product_data',
			'priority' => 15,
		);
		return $tabs;
	}
);

add_action(
	'woocommerce_product_data_panels',
	static function () {
		echo '<div id="ma_product_data" class="panel woocommerce_options_panel hidden"><div class="options_group">';
		woocommerce_wp_checkbox(
			array(
				'id'          => '_ma_by_weight',
				'label'       => __( 'Vendu au poids', 'maison-atlas-core' ),
				'description' => __( 'Le prix est saisi au kilo ; le client commande un nombre de portions.', 'maison-atlas-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'        => '_ma_price_kg',
				'label'     => __( 'Prix au kilo (€)', 'maison-atlas-core' ),
				'data_type' => 'price',
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_ma_sale_price_kg',
				'label'       => __( 'Prix promo au kilo (€)', 'maison-atlas-core' ),
				'data_type'   => 'price',
				'desc_tip'    => true,
				'description' => __( 'Les dates de la promotion se règlent dans l’onglet Général (« Planifier »).', 'maison-atlas-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'                => '_ma_portion_g',
				'label'             => __( 'Portion (grammes)', 'maison-atlas-core' ),
				'type'              => 'number',
				'placeholder'       => '250',
				'custom_attributes' => array(
					'min'  => '50',
					'step' => '50',
				),
			)
		);
		echo '</div><div class="options_group">';
		woocommerce_wp_textarea_input(
			array(
				'id'          => '_ma_allergens',
				'label'       => __( 'Allergènes', 'maison-atlas-core' ),
				'description' => __( 'Obligatoire pour les préparations (règlement UE 1169/2011). Ex. : moutarde, céleri, sésame.', 'maison-atlas-core' ),
			)
		);
		woocommerce_wp_text_input(
			array(
				'id'          => '_ma_origin',
				'label'       => __( 'Origine (facultatif)', 'maison-atlas-core' ),
				'description' => __( 'N’indiquez qu’une origine vérifiée.', 'maison-atlas-core' ),
			)
		);
		echo '</div></div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	static function ( $product ) {
		// Le jeton de sécurité est vérifié par WooCommerce avant cette action.
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		$product->update_meta_data( '_ma_by_weight', isset( $_POST['_ma_by_weight'] ) ? 'yes' : 'no' );
		$product->update_meta_data( '_ma_price_kg', wc_format_decimal( wp_unslash( $_POST['_ma_price_kg'] ?? '' ) ) );
		$product->update_meta_data( '_ma_sale_price_kg', wc_format_decimal( wp_unslash( $_POST['_ma_sale_price_kg'] ?? '' ) ) );
		$product->update_meta_data( '_ma_portion_g', absint( $_POST['_ma_portion_g'] ?? 0 ) );
		$product->update_meta_data( '_ma_allergens', sanitize_textarea_field( wp_unslash( $_POST['_ma_allergens'] ?? '' ) ) );
		$product->update_meta_data( '_ma_origin', sanitize_text_field( wp_unslash( $_POST['_ma_origin'] ?? '' ) ) );
		// phpcs:enable
		ma_apply_weight_prices( $product );
	}
);

/**
 * Le produit est-il vendu au poids ?
 *
 * @param WC_Product $product Produit.
 * @return bool
 */
function ma_is_by_weight( $product ) {
	return $product instanceof WC_Product && 'yes' === $product->get_meta( '_ma_by_weight' ) && (float) $product->get_meta( '_ma_price_kg' ) > 0;
}

/**
 * Portion en grammes.
 *
 * @param WC_Product $product Produit.
 * @return int
 */
function ma_portion( $product ) {
	$g = absint( $product->get_meta( '_ma_portion_g' ) );
	return $g >= 50 ? $g : 250;
}

/**
 * Calcule le prix d'une portion à partir du prix au kilo.
 *
 * @param WC_Product $product Produit.
 */
function ma_apply_weight_prices( $product ) {
	if ( ! ma_is_by_weight( $product ) ) {
		return;
	}
	$factor = ma_portion( $product ) / 1000;
	$product->set_regular_price( wc_format_decimal( (float) $product->get_meta( '_ma_price_kg' ) * $factor, 2 ) );
	$sale = (float) $product->get_meta( '_ma_sale_price_kg' );
	$product->set_sale_price( $sale > 0 ? wc_format_decimal( $sale * $factor, 2 ) : '' );
}

/**
 * Poids lisible : 750 g, 1 kg, 1,25 kg.
 *
 * @param int $grams Grammes.
 * @return string
 */
function ma_format_weight( $grams ) {
	return $grams >= 1000 ? wc_format_localized_decimal( rtrim( rtrim( number_format( $grams / 1000, 2, '.', '' ), '0' ), '.' ) ) . ' kg' : $grams . ' g';
}

/* Prix affiché : au kilo, avec la portion. */
add_filter(
	'woocommerce_get_price_html',
	static function ( $html, $product ) {
		if ( ! ma_is_by_weight( $product ) ) {
			return $html;
		}
		$kg   = (float) $product->get_meta( '_ma_price_kg' );
		$sale = (float) $product->get_meta( '_ma_sale_price_kg' );
		$suffix = ' <span class="ma-per-kg">/ kg</span>';
		if ( $product->is_on_sale() && $sale > 0 ) {
			$price = wc_format_sale_price( $kg, $sale ) . $suffix;
		} else {
			$price = wc_price( $kg ) . $suffix;
		}
		/* translators: 1: portion weight, 2: portion price. */
		$info = sprintf( __( 'Vendu par %1$s, soit %2$s environ', 'maison-atlas-core' ), ma_format_weight( ma_portion( $product ) ), wp_strip_all_tags( wc_price( (float) $product->get_price() ) ) );
		return $price . '<span class="ma-weight-info"> · ' . esc_html( $info ) . '</span>';
	},
	10,
	2
);

/* Libellé de la quantité sur la fiche produit. */
add_action(
	'woocommerce_before_add_to_cart_quantity',
	static function () {
		global $product;
		if ( ma_is_by_weight( $product ) ) {
			/* translators: %s: portion weight. */
			echo '<p class="ma-weight-info">' . esc_html( sprintf( __( 'Choisissez le nombre de portions de %s :', 'maison-atlas-core' ), ma_format_weight( ma_portion( $product ) ) ) ) . '</p>';
		}
	}
);

/* Panier : poids estimé par ligne. */
add_filter(
	'woocommerce_get_item_data',
	static function ( $data, $item ) {
		$product = $item['data'] ?? null;
		if ( $product && ma_is_by_weight( wc_get_product( $product->get_id() ) ) ) {
			$data[] = array(
				'key'   => __( 'Poids estimé', 'maison-atlas-core' ),
				'value' => ma_format_weight( ma_portion( wc_get_product( $product->get_id() ) ) * (int) $item['quantity'] ),
			);
		}
		return $data;
	},
	10,
	2
);

/* Commande : poids estimé enregistré sur la ligne. */
add_action(
	'woocommerce_checkout_create_order_line_item',
	static function ( $item, $cart_item_key, $values ) {
		$product = wc_get_product( $values['product_id'] ?? 0 );
		if ( $product && ma_is_by_weight( $product ) ) {
			$item->add_meta_data( __( 'Poids estimé', 'maison-atlas-core' ), ma_format_weight( ma_portion( $product ) * (int) $values['quantity'] ), true );
			$item->add_meta_data( __( 'Prix au kilo', 'maison-atlas-core' ), wp_strip_all_tags( wc_price( ( $product->is_on_sale() && (float) $product->get_meta( '_ma_sale_price_kg' ) > 0 ) ? (float) $product->get_meta( '_ma_sale_price_kg' ) : (float) $product->get_meta( '_ma_price_kg' ) ) ), true );
		}
	},
	10,
	3
);

/**
 * Message « prix estimé, montant définitif à la pesée ».
 *
 * @return string
 */
function ma_weighing_notice() {
	return sprintf(
		/* translators: %d: tolerance percentage. */
		__( 'Les viandes sont pesées lors de la préparation : le montant affiché est estimé et peut varier d’environ %d %%. Vous payez le montant exact au retrait, par carte ou en espèces.', 'maison-atlas-core' ),
		(int) ma_get( 'weight_tolerance' )
	);
}

foreach ( array( 'woocommerce/cart', 'woocommerce/checkout' ) as $ma_block ) {
	add_filter(
		'render_block_' . $ma_block,
		static function ( $content ) {
			return '<p class="ma-weighing-notice">' . esc_html( ma_weighing_notice() ) . '</p>' . $content;
		}
	);
}

/* ------------------------------------------------------------------ */
/* Retrait uniquement : pas de livraison ni d'adresse                 */
/* ------------------------------------------------------------------ */

add_filter( 'woocommerce_cart_needs_shipping', '__return_false' );
add_filter( 'woocommerce_cart_needs_shipping_address', '__return_false' );

add_filter(
	'woocommerce_default_address_fields',
	static function ( $fields ) {
		foreach ( array( 'company', 'address_1', 'address_2', 'city', 'postcode', 'state' ) as $key ) {
			if ( isset( $fields[ $key ] ) ) {
				$fields[ $key ]['required'] = false;
				$fields[ $key ]['hidden']   = true;
			}
		}
		return $fields;
	},
	99
);

/**
 * Masque l'adresse postale (retrait en magasin) dans les paramètres régionaux,
 * utilisés par le bloc Validation de commande.
 *
 * @param array $locale Paramètres par pays.
 * @return array
 */
function ma_hide_address_locale( $locale ) {
	$keys = array( 'company', 'address_1', 'address_2', 'city', 'postcode', 'state' );
	foreach ( $locale as $country => $fields ) {
		foreach ( $keys as $key ) {
			$locale[ $country ][ $key ] = array_merge(
				isset( $fields[ $key ] ) && is_array( $fields[ $key ] ) ? $fields[ $key ] : array(),
				array(
					'required' => false,
					'hidden'   => true,
				)
			);
		}
	}
	return $locale;
}
add_filter( 'woocommerce_get_country_locale', 'ma_hide_address_locale', 99 );
add_filter(
	'woocommerce_get_country_locale_default',
	static function ( $fields ) {
		$wrapped = ma_hide_address_locale( array( 'default' => $fields ) );
		return $wrapped['default'];
	},
	99
);
add_filter(
	'woocommerce_get_country_locale_base',
	static function ( $fields ) {
		$wrapped = ma_hide_address_locale( array( 'base' => $fields ) );
		return $wrapped['base'];
	},
	99
);

add_filter(
	'woocommerce_customer_default_location_array',
	static function ( $location ) {
		return array( 'country' => 'BE', 'state' => '', 'postcode' => '', 'city' => '' ) + (array) $location;
	},
	99
);

/* Pays proposé par défaut : la Belgique, si le pays enregistré n'est pas accepté. */
add_filter(
	'default_checkout_billing_country',
	static function ( $country ) {
		$allowed = function_exists( 'WC' ) && WC()->countries ? array_keys( WC()->countries->get_allowed_countries() ) : array();
		return ( $country && in_array( $country, $allowed, true ) ) ? $country : 'BE';
	},
	99
);

/* ------------------------------------------------------------------ */
/* Créneaux de retrait                                                */
/* ------------------------------------------------------------------ */

/**
 * Nombre de commandes déjà réservées par créneau.
 *
 * @return array créneau => nombre
 */
function ma_slot_usage() {
	$usage  = array();
	$orders = wc_get_orders(
		array(
			'limit'        => 500,
			'status'       => array( 'on-hold', 'processing', 'ma-ready', 'pending' ),
			'date_created' => '>' . ( time() - 70 * DAY_IN_SECONDS ),
		)
	);
	foreach ( $orders as $order ) {
		$slot = ma_order_slot( $order );
		if ( $slot ) {
			$usage[ $slot ] = ( $usage[ $slot ] ?? 0 ) + 1;
		}
	}
	return $usage;
}

/**
 * Créneau d'une commande (valeur brute AAAA-MM-JJTHH:MM).
 *
 * @param WC_Order $order Commande.
 * @return string
 */
function ma_order_slot( $order ) {
	foreach ( array( '_wc_other/' . MA_SLOT_FIELD, '_wc_additional/' . MA_SLOT_FIELD ) as $key ) {
		$value = $order->get_meta( $key );
		if ( $value ) {
			return (string) $value;
		}
	}
	return '';
}

/**
 * Libellé d'un créneau : « mardi 18 décembre · 10 h – 11 h ».
 *
 * @param string $value Valeur AAAA-MM-JJTHH:MM.
 * @return string
 */
function ma_slot_label( $value ) {
	$tz    = wp_timezone();
	$start = date_create_immutable( str_replace( 'T', ' ', $value ), $tz );
	if ( ! $start ) {
		return $value;
	}
	$end = $start->modify( '+' . (int) ma_get( 'slot_minutes' ) . ' minutes' );
	return ucfirst( wp_date( 'l j F', $start->getTimestamp() ) ) . ' · ' . ma_format_hour( $start->format( 'H:i' ) ) . ' – ' . ma_format_hour( $end->format( 'H:i' ) );
}

/**
 * Créneaux disponibles.
 *
 * @return array valeur => libellé
 */
function ma_pickup_slots() {
	static $slots = null;
	if ( null !== $slots ) {
		return $slots;
	}
	$slots    = array();
	$tz       = wp_timezone();
	$now      = new DateTimeImmutable( 'now', $tz );
	$earliest = $now->modify( '+' . (int) ma_get( 'lead_hours' ) . ' hours' );
	$step     = max( 30, (int) ma_get( 'slot_minutes' ) );
	$capacity = (int) ma_get( 'slot_capacity' );
	$usage    = $capacity > 0 ? ma_slot_usage() : array();
	$hours    = (array) ma_get( 'hours' );
	$closures = ma_closures();

	for ( $i = 0; $i <= (int) ma_get( 'days_ahead' ); $i++ ) {
		$day = $now->setTime( 0, 0 )->modify( "+{$i} days" );
		$h   = $hours[ (int) $day->format( 'N' ) ] ?? null;
		if ( ! $h || ! empty( $h['closed'] ) || isset( $closures[ $day->format( 'Y-m-d' ) ] ) ) {
			continue;
		}
		$t     = date_create_immutable( $day->format( 'Y-m-d' ) . ' ' . $h['open'], $tz );
		$close = date_create_immutable( $day->format( 'Y-m-d' ) . ' ' . $h['close'], $tz );
		while ( $t && $close && $t->modify( "+{$step} minutes" ) <= $close ) {
			$value = $t->format( 'Y-m-d\TH:i' );
			if ( $t >= $earliest && ( ! $capacity || ( $usage[ $value ] ?? 0 ) < $capacity ) ) {
				$slots[ $value ] = ma_slot_label( $value );
			}
			$t = $t->modify( "+{$step} minutes" );
		}
	}
	return $slots;
}

add_action(
	'woocommerce_init',
	static function () {
		if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
			return;
		}
		$options = array();
		foreach ( ma_pickup_slots() as $value => $label ) {
			$options[] = array(
				'value' => $value,
				'label' => $label,
			);
		}
		if ( ! $options ) {
			$options[] = array(
				'value' => 'none',
				'label' => __( 'Aucun créneau disponible : appelez-nous', 'maison-atlas-core' ),
			);
		}
		woocommerce_register_additional_checkout_field(
			array(
				'id'       => MA_SLOT_FIELD,
				'label'    => __( 'Créneau de retrait en magasin', 'maison-atlas-core' ),
				'location' => 'order',
				'type'     => 'select',
				'required' => true,
				'options'  => $options,
			)
		);
	}
);

add_filter(
	'woocommerce_validate_additional_field',
	static function ( $errors, $key, $value ) {
		if ( MA_SLOT_FIELD === $key && ! isset( ma_pickup_slots()[ $value ] ) ) {
			$errors->add( 'ma_slot_unavailable', __( 'Ce créneau de retrait n’est plus disponible. Merci d’en choisir un autre.', 'maison-atlas-core' ) );
		}
		return $errors;
	},
	10,
	3
);

/* ------------------------------------------------------------------ */
/* Statuts et e-mails                                                 */
/* ------------------------------------------------------------------ */

add_action(
	'init',
	static function () {
		register_post_status(
			'wc-ma-ready',
			array(
				'label'                     => _x( 'Prête à retirer', 'Order status', 'maison-atlas-core' ),
				'public'                    => false,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				/* translators: %s: number of orders. */
				'label_count'               => _n_noop( 'Prête à retirer <span class="count">(%s)</span>', 'Prêtes à retirer <span class="count">(%s)</span>', 'maison-atlas-core' ),
			)
		);
	}
);

add_filter(
	'wc_order_statuses',
	static function ( $statuses ) {
		$out = array();
		foreach ( $statuses as $key => $label ) {
			$out[ $key ] = $label;
			if ( 'wc-processing' === $key ) {
				$out['wc-ma-ready'] = _x( 'Prête à retirer', 'Order status', 'maison-atlas-core' );
			}
		}
		$out['wc-on-hold']    = __( 'Reçue — à confirmer', 'maison-atlas-core' );
		$out['wc-processing'] = __( 'Confirmée — en préparation', 'maison-atlas-core' );
		$out['wc-completed']  = __( 'Retirée', 'maison-atlas-core' );
		return $out;
	}
);

/* Une commande « Prête » compte comme payable/modifiable comme « en cours ». */
add_filter(
	'woocommerce_valid_order_statuses_for_payment_complete',
	static function ( $s ) {
		$s[] = 'ma-ready';
		return $s;
	}
);

/* Paiement au retrait : la commande arrive en « Reçue — à confirmer ». */
add_filter(
	'woocommerce_cod_process_payment_order_status',
	static function () {
		return 'on-hold';
	}
);

/* Remplace le texte WooCommerce « en attente de paiement » qui ne correspond pas au retrait. */
add_filter(
	'gettext_woocommerce',
	static function ( $translation, $text ) {
		if ( 'Thanks for your order. It’s on-hold until we confirm that payment has been received.' === $text
			|| "Thanks for your order. It's on-hold until we confirm that payment has been received." === $text ) {
			return __( 'Merci pour votre commande ! Nous l’avons bien reçue et nous vous confirmons rapidement sa prise en charge. Le paiement se fait au retrait, en magasin.', 'maison-atlas-core' );
		}
		return $translation;
	},
	10,
	2
);

/* Rappel du créneau et de la pesée dans les e-mails client. */
add_action(
	'woocommerce_email_before_order_table',
	static function ( $order, $sent_to_admin, $plain_text ) {
		if ( ! $order instanceof WC_Order ) {
			return;
		}
		$slot = ma_order_slot( $order );
		$text = $slot ? sprintf( /* translators: %s: pickup slot. */ __( 'Retrait en magasin : %s.', 'maison-atlas-core' ), ma_slot_label( $slot ) ) . ' ' : '';
		$text .= ma_weighing_notice();
		echo $plain_text ? esc_html( $text ) . "\n\n" : '<p>' . esc_html( $text ) . '</p>';
	},
	5,
	3
);

add_filter(
	'woocommerce_email_classes',
	static function ( $emails ) {
		require_once MA_CORE_DIR . 'includes/class-ma-email-ready.php';
		$emails['MA_Email_Ready'] = new MA_Email_Ready();
		return $emails;
	}
);
add_filter(
	'woocommerce_email_actions',
	static function ( $actions ) {
		$actions[] = 'woocommerce_order_status_ma-ready';
		return $actions;
	}
);

/* Colonne « Retrait » dans la liste des commandes (HPOS et ancien stockage). */
$ma_add_column = static function ( $columns ) {
	$out = array();
	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;
		if ( 'order_status' === $key ) {
			$out['ma_pickup'] = __( 'Retrait', 'maison-atlas-core' );
		}
	}
	return $out;
};
add_filter( 'manage_woocommerce_page_wc-orders_columns', $ma_add_column );
add_filter( 'manage_edit-shop_order_columns', $ma_add_column );
add_action(
	'manage_woocommerce_page_wc-orders_custom_column',
	static function ( $column, $order ) {
		if ( 'ma_pickup' === $column && $order instanceof WC_Order ) {
			echo esc_html( ma_order_slot( $order ) ? ma_slot_label( ma_order_slot( $order ) ) : '—' );
		}
	},
	10,
	2
);
add_action(
	'manage_shop_order_posts_custom_column',
	static function ( $column, $post_id ) {
		$order = wc_get_order( $post_id );
		if ( 'ma_pickup' === $column && $order ) {
			echo esc_html( ma_order_slot( $order ) ? ma_slot_label( ma_order_slot( $order ) ) : '—' );
		}
	},
	10,
	2
);

/* ------------------------------------------------------------------ */
/* Disponibilité, activation de la commande, allergènes               */
/* ------------------------------------------------------------------ */

add_filter(
	'woocommerce_product_stock_status_options',
	static function ( $options ) {
		$options['instock']     = __( 'Disponible', 'maison-atlas-core' );
		$options['onbackorder'] = __( 'Sur commande', 'maison-atlas-core' );
		$options['outofstock']  = __( 'Épuisé', 'maison-atlas-core' );
		return $options;
	}
);

add_filter(
	'woocommerce_get_availability_text',
	static function ( $text, $product ) {
		if ( $product->is_on_backorder() ) {
			return __( 'Sur commande : préparé pour votre créneau de retrait', 'maison-atlas-core' );
		}
		if ( ! $product->is_in_stock() ) {
			return __( 'Épuisé pour le moment', 'maison-atlas-core' );
		}
		return $text;
	},
	10,
	2
);

add_filter(
	'woocommerce_is_purchasable',
	static function ( $purchasable ) {
		return ma_get( 'order_enabled' ) ? $purchasable : false;
	}
);

add_action(
	'woocommerce_single_product_summary',
	static function () {
		global $product;
		if ( ! $product instanceof WC_Product ) {
			return;
		}
		$origin    = (string) $product->get_meta( '_ma_origin' );
		$allergens = (string) $product->get_meta( '_ma_allergens' );
		if ( $origin ) {
			echo '<p class="ma-product-meta"><strong>' . esc_html__( 'Origine :', 'maison-atlas-core' ) . '</strong> ' . esc_html( $origin ) . '</p>';
		}
		if ( $allergens ) {
			echo '<p class="ma-product-meta"><strong>' . esc_html__( 'Allergènes :', 'maison-atlas-core' ) . '</strong> ' . esc_html( $allergens ) . '</p>';
		}
		if ( ! ma_get( 'order_enabled' ) ) {
			echo '<p class="ma-weighing-notice">' . esc_html__( 'La commande en ligne est momentanément suspendue. Ce produit est disponible en magasin ; appelez-nous pour le réserver.', 'maison-atlas-core' ) . '</p>';
		}
	},
	25
);
