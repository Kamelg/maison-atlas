<?php
/**
 * Installation du contenu de départ : réglages, pages, menus, catégories et (option) produits de démonstration.
 * Lançable depuis Maison Atlas → Installation, ou en ligne de commande : wp maison-atlas install [--demo].
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'ma_setup_menu', 20 );
add_action( 'admin_post_ma_install', 'ma_setup_handle' );
add_action( 'admin_post_ma_install_run', 'ma_setup_handle_run' );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'maison-atlas prepare',
		static function () {
			ma_install_prepare();
			WP_CLI::success( 'Permaliens réglés. Lancez maintenant : wp maison-atlas install [--demo]' );
		}
	);
	WP_CLI::add_command(
		'maison-atlas install',
		static function ( $args, $assoc ) {
			$log = ma_install_content( array( 'demo' => ! empty( $assoc['demo'] ) ) );
			foreach ( $log as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Contenu Maison Atlas installé.' );
		}
	);
}

/**
 * Sous-menu « Installation ».
 */
function ma_setup_menu() {
	add_submenu_page( 'maison-atlas', __( 'Installation du contenu', 'maison-atlas-core' ), __( 'Installation', 'maison-atlas-core' ), 'manage_options', 'maison-atlas-setup', 'ma_setup_page' );
}

/**
 * Page d'installation.
 */
function ma_setup_page() {
	$done = get_option( 'maison_atlas_installed' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Installation du contenu Maison Atlas', 'maison-atlas-core' ); ?></h1>
		<?php if ( isset( $_GET['ma_done'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Contenu installé.', 'maison-atlas-core' ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Crée les pages (Accueil, Nos viandes, Épicerie orientale, Fêtes & commandes spéciales, Notre maison, Contact & accès, pages légales), les menus, les catégories de produits et règle WooCommerce pour la commande avec retrait. Les pages déjà créées ne sont pas écrasées.', 'maison-atlas-core' ); ?></p>
		<?php if ( $done ) : ?>
			<p><strong><?php esc_html_e( 'Le contenu a déjà été installé.', 'maison-atlas-core' ); ?></strong></p>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="ma_install">
			<?php wp_nonce_field( 'ma_install' ); ?>
			<p><label><input type="checkbox" name="demo" value="1"> <?php esc_html_e( 'Ajouter aussi des produits de démonstration (prix fictifs, à supprimer avant l’ouverture)', 'maison-atlas-core' ); ?></label></p>
			<?php submit_button( __( 'Installer le contenu', 'maison-atlas-core' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Traitement du formulaire d'installation.
 */
function ma_setup_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Accès refusé.', 'maison-atlas-core' ) );
	}
	check_admin_referer( 'ma_install' );
	ma_install_prepare();
	// Deuxième requête : les nouvelles adresses (permaliens) sont alors prises en compte.
	wp_safe_redirect(
		wp_nonce_url(
			admin_url( 'admin-post.php?action=ma_install_run&demo=' . ( empty( $_POST['demo'] ) ? '0' : '1' ) ),
			'ma_install_run'
		)
	);
	exit;
}

/**
 * Deuxième étape de l'installation.
 */
function ma_setup_handle_run() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Accès refusé.', 'maison-atlas-core' ) );
	}
	check_admin_referer( 'ma_install_run' );
	ma_install_content( array( 'demo' => ! empty( $_GET['demo'] ) ) );
	wp_safe_redirect( admin_url( 'admin.php?page=maison-atlas-setup&ma_done=1' ) );
	exit;
}

/**
 * Étape préalable : structure des adresses (à faire dans une requête séparée).
 */
function ma_install_prepare() {
	update_option( 'permalink_structure', '/%postname%/' );
	update_option(
		'woocommerce_permalinks',
		array(
			'product_base'           => 'produit',
			'category_base'          => 'rayon',
			'tag_base'               => 'etiquette',
			'attribute_base'         => '',
			'use_verbose_page_rules' => false,
		)
	);
	flush_rewrite_rules( false );
}

/**
 * Importe un fichier image du thème/de l'extension dans la médiathèque (une seule fois).
 *
 * @param string $path  Chemin du fichier.
 * @param string $title Titre.
 * @param string $alt   Texte alternatif.
 * @return int ID de la pièce jointe.
 */
function ma_import_image( $path, $title, $alt = '' ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'meta_key'    => '_ma_source', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => basename( $path ), // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title,
			'post_name'      => 'media-' . sanitize_title( pathinfo( $path, PATHINFO_FILENAME ) ),
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_ma_source', basename( $path ) );
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return (int) $id;
}

/**
 * Crée ou met à jour une page.
 *
 * @param string $slug     Slug.
 * @param string $title    Titre.
 * @param string $content  Contenu (blocs).
 * @param string $template Modèle.
 * @return int
 */
function ma_upsert_page( $slug, $title, $content, $template = '' ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $page ) {
		// Page par défaut de WordPress (ex. confidentialité) restée en brouillon : on la publie.
		if ( 'publish' !== $page->post_status ) {
			$update = array(
				'ID'          => $page->ID,
				'post_status' => 'publish',
				'post_title'  => $title,
			);
			if ( '' !== $content ) {
				$update['post_content'] = $content; // Le texte générique de WordPress est remplacé par le projet adapté.
			}
			wp_update_post( $update );
		}
		return (int) $page->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
		)
	);
	if ( $id && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return (int) $id;
}

/**
 * Titre et description pour le référencement (The SEO Framework, s'il est installé).
 *
 * @param int    $id    Page.
 * @param string $title Titre.
 * @param string $desc  Description.
 */
function ma_seo_meta( $id, $title, $desc ) {
	update_post_meta( $id, '_genesis_title', $title );
	update_post_meta( $id, '_genesis_description', $desc );
	if ( false !== strpos( $title, 'Maison Atlas' ) ) {
		update_post_meta( $id, '_tsf_title_no_blogname', 1 ); // Le titre contient déjà le nom : pas de « - Maison Atlas » en double.
	}
}

/**
 * Bloc paragraphe simple.
 *
 * @param string $html Contenu.
 * @return string
 */
function ma_p( $html ) {
	return "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * Bloc titre H2.
 *
 * @param string $text Texte.
 * @return string
 */
function ma_h2( $text ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $text . "</h2>\n<!-- /wp:heading -->\n\n";
}

/**
 * Installation complète.
 *
 * @param array $args Options (demo).
 * @return array Journal.
 */
function ma_install_content( $args = array() ) {
	$demo = ! empty( $args['demo'] );
	$log  = array();

	if ( ! current_user_can( 'unfiltered_html' ) ) {
		$admins = get_users(
			array(
				'role'   => 'administrator',
				'number' => 1,
				'fields' => 'ID',
			)
		);
		if ( $admins ) {
			wp_set_current_user( (int) $admins[0] );
		}
	}
	kses_remove_filters();

	/* Réglages généraux */
	$settings              = wp_parse_args( (array) get_option( 'maison_atlas_settings', array() ), ma_default_settings() );
	$settings['demo_mode'] = $demo ? 1 : (int) $settings['demo_mode'];
	update_option( 'maison_atlas_settings', $settings );
	ma_get( null, true );

	update_option( 'blogname', 'Maison Atlas' );
	update_option( 'blogdescription', 'Boucherie & Épicerie' );
	update_option( 'timezone_string', 'Europe/Brussels' );
	update_option( 'date_format', 'j F Y' );
	update_option( 'time_format', 'H:i' );
	update_option( 'start_of_week', 1 );
	update_option( 'default_comment_status', 'closed' );
	update_option( 'permalink_structure', '/%postname%/' );
	if ( $demo ) {
		update_option( 'blog_public', 0 );
	}

	/* Contenu par défaut de WordPress */
	foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page', 'bonjour-tout-le-monde' => 'post', 'page-d-exemple' => 'page' ) as $slug => $type ) {
		$p = get_page_by_path( $slug, OBJECT, $type );
		if ( $p ) {
			wp_delete_post( $p->ID, true );
		}
	}

	/* Logo, icône, image provisoire */
	$theme_img = get_theme_file_path( 'assets/images/' );
	$logo      = ma_import_image( $theme_img . 'emblem.webp', 'Logo Maison Atlas', 'Maison Atlas, boucherie et épicerie à Bastogne' );
	$icon      = ma_import_image( $theme_img . 'site-icon.png', 'Icône du site' );
	$ph        = ma_import_image( $theme_img . 'placeholder.webp', 'Photo provisoire (à remplacer)', '' );
	if ( $logo ) {
		set_theme_mod( 'custom_logo', $logo );
	}
	if ( $icon ) {
		update_option( 'site_icon', $icon );
	}
	$log[] = 'Médias importés.';

	/* WooCommerce */
	if ( class_exists( 'WooCommerce' ) ) {
		ma_setup_woocommerce( $settings );
		ma_setup_categories( $ph );
		if ( $demo ) {
			ma_setup_demo_products( $ph );
			$log[] = 'Produits de démonstration créés.';
		}
		$log[] = 'WooCommerce configuré.';
	}

	/* Pages */
	$pages = array();
	$defs  = array(
		'accueil'    => array( 'accueil', 'Accueil', 'page-accueil', 'Maison Atlas — Boucherie et épicerie orientale à Bastogne', 'Boucherie artisanale à Bastogne : bœuf, veau, agneau et poulet de la région, préparations maison, viandes halal. Épicerie orientale. Commande en ligne, retrait en magasin.' ),
		'viandes'    => array( 'nos-viandes', 'Nos viandes', 'page-viandes', 'Nos viandes : bœuf, veau, agneau et poulet — Boucherie à Bastogne', 'Découvrez les viandes de Maison Atlas à Bastogne : bœuf, veau, agneau, poulet et préparations maison, découpés sur place. Conseils de cuisson et commande en ligne.' ),
		'epicerie'   => array( 'epicerie-orientale', 'Épicerie orientale', 'page-epicerie', 'Épicerie orientale à Bastogne : épices, semoules, dattes — Maison Atlas', 'Épices, semoules, légumineuses, olives, dattes et thés : l’épicerie orientale de Maison Atlas, à Bastogne, à côté de la boucherie.' ),
		'fetes'      => array( 'fetes-commandes-speciales', 'Fêtes & commandes spéciales', 'page-fetes', 'Agneau entier, colis et commandes de fête à Bastogne — Maison Atlas', 'Aïd, mariages, barbecues : agneau entier ou demi-agneau, colis de viande et grandes quantités sur commande à Bastogne. Demandez votre devis.' ),
		'maison'     => array( 'notre-maison', 'Notre maison', 'page-maison', 'Notre boucherie artisanale à Bastogne — Maison Atlas', 'Maison Atlas, boucherie artisanale et épicerie orientale à Bastogne : sélection régionale, préparations maison, conseils et découpe à la demande.' ),
		'contact'    => array( 'contact', 'Contact & accès', 'page-contact', 'Horaires, adresse et itinéraire — Maison Atlas, boucherie à Bastogne', 'Horaires d’ouverture, adresse, parking et itinéraire de la boucherie Maison Atlas à Bastogne. Appelez-nous ou écrivez-nous.' ),
		'promotions' => array( 'promotions', 'Promotions', 'page-promotions', 'Offres et promotions de la semaine — Maison Atlas Bastogne', 'Les promotions en cours à la boucherie et à l’épicerie Maison Atlas, à Bastogne. En magasin et en commande avec retrait.' ),
	);
	$new = array();
	foreach ( $defs as $key => $def ) {
		if ( ! get_page_by_path( $def[0], OBJECT, 'page' ) ) {
			$new[] = $key;
		}
		$pages[ $key ] = ma_upsert_page( $def[0], $def[1], '', 'page-sans-titre' );
		ma_seo_meta( $pages[ $key ], $def[3], $def[4] );
	}
	foreach ( ma_legal_pages() as $key => $def ) {
		$pages[ $key ] = ma_upsert_page( $def[0], $def[1], $def[2] );
		ma_seo_meta( $pages[ $key ], $def[1] . ' — Maison Atlas', $def[3] );
	}
	update_option( 'maison_atlas_pages', $pages );

	if ( class_exists( 'WooCommerce' ) ) {
		update_option( 'woocommerce_terms_page_id', $pages['conditions'] );
		$shop = wc_get_page_id( 'shop' );
		if ( $shop > 0 ) {
			wp_update_post(
				array(
					'ID'         => $shop,
					'post_title' => 'Commander',
					'post_name'  => 'commander',
				)
			);
			ma_seo_meta( $shop, 'Commander en ligne, retrait en magasin à Bastogne — Maison Atlas', 'Commandez vos viandes et produits d’épicerie en ligne et retirez-les à la boucherie Maison Atlas à Bastogne, sur le créneau de votre choix. Paiement au retrait.' );
		}
		// Pages WooCommerce créées en anglais si la langue n'était pas encore active.
		foreach ( array( 'cart' => array( 'Panier', 'panier' ), 'checkout' => array( 'Valider la commande', 'valider-la-commande' ), 'myaccount' => array( 'Mon compte', 'mon-compte' ) ) as $wc_page => $names ) {
			$wc_id = wc_get_page_id( $wc_page );
			if ( $wc_id > 0 ) {
				wp_update_post(
					array(
						'ID'         => $wc_id,
						'post_title' => $names[0],
						'post_name'  => $names[1],
					)
				);
			}
		}
		flush_rewrite_rules( false );
	}

	// Contenu généré une fois toutes les pages créées, pour que les liens internes soient justes.
	foreach ( $new as $key ) {
		if ( function_exists( 'maison_atlas_section' ) ) {
			wp_update_post(
				array(
					'ID'           => $pages[ $key ],
					'post_content' => maison_atlas_section( $defs[ $key ][2] ),
				)
			);
		}
	}

	// The SEO Framework : le titre d'accueil est déjà complet, pas de slogan ajouté.
	$tsf = get_option( 'autodescription-site-settings' );
	if ( is_array( $tsf ) ) {
		$tsf['homepage_tagline'] = 0;
		update_option( 'autodescription-site-settings', $tsf );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['accueil'] );
	update_option( 'wp_page_for_privacy_policy', $pages['confidentialite'] );
	$log[] = 'Pages créées.';

	/* Menus */
	ma_setup_navigation( $pages );
	$log[] = 'Menus créés.';

	flush_rewrite_rules( false );
	update_option( 'maison_atlas_installed', time() );
	kses_init_filters();
	return $log;
}

/**
 * Menus (blocs de navigation).
 *
 * @param array $pages Pages.
 */
function ma_setup_navigation( $pages ) {
	$link = static function ( $label, $id ) {
		return '<!-- wp:navigation-link ' . wp_json_encode(
			array(
				'label' => $label,
				'type'  => 'page',
				'id'    => (int) $id,
				'url'   => get_permalink( $id ),
				'kind'  => 'post-type',
			),
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
		) . ' /-->';
	};
	$menus = array(
		'menu-principal' => array(
			'Menu principal',
			array(
				array( 'Nos viandes', $pages['viandes'] ),
				array( 'Épicerie orientale', $pages['epicerie'] ),
				array( 'Fêtes & commandes', $pages['fetes'] ),
				array( 'Notre maison', $pages['maison'] ),
				array( 'Contact & accès', $pages['contact'] ),
			),
		),
		'menu-legal'     => array(
			'Informations légales',
			array(
				array( 'Mentions légales', $pages['mentions'] ),
				array( 'Confidentialité', $pages['confidentialite'] ),
				array( 'Cookies', $pages['cookies'] ),
				array( 'Conditions de vente', $pages['conditions'] ),
				array( 'Allergènes', $pages['allergenes'] ),
			),
		),
	);
	foreach ( $menus as $slug => $menu ) {
		if ( get_page_by_path( $slug, OBJECT, 'wp_navigation' ) ) {
			continue;
		}
		$content = '';
		foreach ( $menu[1] as $item ) {
			$content .= $link( $item[0], $item[1] ) . "\n";
		}
		wp_insert_post(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $menu[0],
				'post_content' => $content,
			)
		);
	}
}

/**
 * Options WooCommerce : retrait uniquement, paiement au retrait, format belge.
 *
 * @param array $settings Réglages Maison Atlas.
 */
function ma_setup_woocommerce( $settings ) {
	$options = array(
		'woocommerce_default_country'                => 'BE',
		'woocommerce_default_customer_address'       => 'base',
		'woocommerce_currency'                       => 'EUR',
		'woocommerce_currency_pos'                   => 'right_space',
		'woocommerce_price_thousand_sep'             => ' ',
		'woocommerce_price_decimal_sep'              => ',',
		'woocommerce_price_num_decimals'             => 2,
		'woocommerce_calc_taxes'                     => 'no',
		'woocommerce_prices_include_tax'             => 'yes',
		'woocommerce_ship_to_countries'              => 'disabled',
		'woocommerce_allowed_countries'              => 'specific',
		'woocommerce_specific_allowed_countries'     => array( 'BE', 'LU', 'FR', 'NL', 'DE' ),
		'woocommerce_enable_guest_checkout'          => 'yes',
		'woocommerce_enable_checkout_login_reminder' => 'yes',
		'woocommerce_manage_stock'                   => 'no',
		'woocommerce_enable_reviews'                 => 'no',
		'woocommerce_checkout_phone_field'           => 'required',
		'woocommerce_checkout_company_field'         => 'hidden',
		'woocommerce_checkout_address_2_field'       => 'hidden',
		'woocommerce_coming_soon'                    => 'no',
		'woocommerce_store_pages_only'               => 'no',
		'woocommerce_task_list_hidden'               => 'yes',
		'woocommerce_task_list_complete'             => 'yes',
		'woocommerce_onboarding_profile'             => array( 'skipped' => true ),
		'woocommerce_show_marketplace_suggestions'   => 'no',
		'woocommerce_allow_tracking'                 => 'no',
		'woocommerce_email_from_name'                => 'Maison Atlas',
		'woocommerce_weight_unit'                    => 'kg',
		'woocommerce_permalinks'                     => array(
			'product_base'           => 'produit',
			'category_base'          => 'rayon',
			'tag_base'               => 'etiquette',
			'attribute_base'         => '',
			'use_verbose_page_rules' => false,
		),
		'woocommerce_cod_settings'                   => array(
			'enabled'            => 'yes',
			'title'              => 'Paiement au retrait',
			'description'        => 'Vous payez en magasin, par carte ou en espèces, au moment du retrait. Le montant définitif est calculé à la pesée.',
			'instructions'       => 'Paiement en magasin au retrait, par carte ou en espèces.',
			'enable_for_methods' => array(),
			'enable_for_virtual' => 'yes',
		),
		'woocommerce_customer_on_hold_order_settings' => array(
			'enabled' => 'yes',
			'subject' => 'Nous avons bien reçu votre commande {order_number}',
			'heading' => 'Commande reçue',
			'additional_content' => 'Nous vous confirmons rapidement sa prise en charge. À bientôt chez Maison Atlas !',
			'email_type' => 'html',
		),
		'woocommerce_customer_processing_order_settings' => array(
			'enabled' => 'yes',
			'subject' => 'Votre commande {order_number} est confirmée',
			'heading' => 'Commande confirmée',
			'additional_content' => 'Nous préparons votre commande pour le créneau choisi.',
			'email_type' => 'html',
		),
		'woocommerce_customer_completed_order_settings' => array(
			'enabled' => 'yes',
			'subject' => 'Merci pour votre visite chez Maison Atlas',
			'heading' => 'Merci !',
			'additional_content' => 'Bonne dégustation, et à bientôt.',
			'email_type' => 'html',
		),
	);
	if ( is_email( $settings['email'] ) ) {
		$options['woocommerce_email_from_address'] = $settings['email'];
	}
	foreach ( $options as $k => $v ) {
		update_option( $k, $v );
	}
}

/**
 * Catégories de produits (avec descriptions pour le référencement).
 *
 * @param int $ph Image provisoire.
 */
function ma_setup_categories( $ph ) {
	$cats = array(
		'boeuf'               => array( 'Bœuf', '', 'Notre bœuf est sélectionné dans la région et découpé sur place, à l’épaisseur que vous souhaitez : pièces à griller, rôtis, morceaux à mijoter et haché préparé chaque jour.', 'Bœuf à Bastogne : entrecôte, bavette, rôti, haché — Maison Atlas' ),
		'veau'                => array( 'Veau', '', 'Escalopes, côtes, blanquette, osso buco : un veau tendre, découpé à la demande.', 'Veau à Bastogne : escalopes, côtes, blanquette — Maison Atlas' ),
		'agneau'              => array( 'Agneau', '', 'Gigot, épaule, côtelettes, souris… et agneau entier ou demi-agneau sur commande pour vos fêtes.', 'Agneau à Bastogne : gigot, côtelettes, agneau entier — Maison Atlas' ),
		'poulet'              => array( 'Poulet & volaille', '', 'Poulet entier ou découpé, filets, cuisses, ailes : prêt à cuire, découpé ou désossé sur demande.', 'Poulet et volaille à Bastogne — Maison Atlas' ),
		'preparations-maison' => array( 'Préparations maison', '', 'Merguez, kefta, brochettes et viandes marinées, préparées dans notre atelier. Allergènes indiqués sur chaque fiche.', 'Merguez, brochettes et préparations maison à Bastogne — Maison Atlas' ),
		'epicerie-orientale'  => array( 'Épicerie orientale', '', 'Une sélection de produits du Maghreb et du Moyen-Orient pour accompagner vos viandes.', 'Épicerie orientale à Bastogne — Maison Atlas' ),
		'epices-aromates'     => array( 'Épices & aromates', 'epicerie-orientale', 'Épices en vrac et mélanges : ras el hanout, cumin, paprika, cannelle…', '' ),
		'riz-semoules'        => array( 'Riz & semoules', 'epicerie-orientale', 'Semoules pour couscous, boulgour, riz.', '' ),
		'legumineuses'        => array( 'Légumineuses', 'epicerie-orientale', 'Pois chiches, lentilles, fèves.', '' ),
		'huiles'              => array( 'Huiles', 'epicerie-orientale', 'Huiles d’olive et huiles de cuisine.', '' ),
		'olives-condiments'   => array( 'Olives & condiments', 'epicerie-orientale', 'Olives, citrons confits, harissa.', '' ),
		'conserves-sauces'    => array( 'Conserves & sauces', 'epicerie-orientale', 'Concentrés, sauces et conserves du quotidien.', '' ),
		'dattes-fruits-secs'  => array( 'Dattes & fruits secs', 'epicerie-orientale', 'Dattes, amandes, figues et fruits secs.', '' ),
		'thes-boissons'       => array( 'Thés & boissons', 'epicerie-orientale', 'Thé vert, menthe, boissons.', '' ),
		'patisseries'         => array( 'Pâtisseries', 'epicerie-orientale', 'Douceurs orientales pour accompagner le thé.', '' ),
	);
	foreach ( $cats as $slug => $c ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$parent = $c[1] ? get_term_by( 'slug', $c[1], 'product_cat' ) : null;
			$res    = wp_insert_term(
				$c[0],
				'product_cat',
				array(
					'slug'        => $slug,
					'description' => $c[2],
					'parent'      => $parent ? $parent->term_id : 0,
				)
			);
			if ( is_wp_error( $res ) ) {
				continue;
			}
			$term_id = (int) $res['term_id'];
		} else {
			$term_id = (int) $term->term_id;
		}
		$current = (int) get_term_meta( $term_id, 'thumbnail_id', true );
		if ( ! $current || $current === (int) $ph ) {
			$img = ma_photo_id( array( $slug, $c[1] ), $ph, $c[0] );
			if ( $img ) {
				update_term_meta( $term_id, 'thumbnail_id', $img );
			}
		}
		if ( $c[3] ) {
			update_term_meta(
				$term_id,
				'autodescription-term-settings',
				array(
					'doctitle'           => $c[3],
					'description'        => $c[2],
					'title_no_blog_name' => 1,
				)
			);
		}
	}
	// La catégorie « Non classé » de WooCommerce n'est pas utile ici.
	$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
	if ( $uncat ) {
		wp_update_term( $uncat->term_id, 'product_cat', array( 'name' => 'Divers', 'slug' => 'divers' ) );
	}
}

/**
 * Photo de démonstration (assets/images/photos/<clé>.webp du thème), importée une seule fois.
 * Essaie chaque clé dans l'ordre ; à défaut, renvoie l'image provisoire.
 *
 * @param array  $keys  Clés possibles (slug du produit, de la catégorie…).
 * @param int    $ph    Image provisoire.
 * @param string $title Titre / texte alternatif de la photo.
 * @return int ID de la pièce jointe.
 */
function ma_photo_id( $keys, $ph, $title = '' ) {
	foreach ( array_filter( (array) $keys ) as $key ) {
		$path = get_theme_file_path( 'assets/images/photos/' . $key . '.webp' );
		if ( file_exists( $path ) ) {
			$id = ma_import_image( $path, $title ? $title : $key, $title );
			if ( $id ) {
				return $id;
			}
		}
	}
	return (int) $ph;
}

/**
 * Produits de démonstration (prix fictifs, clairement signalés).
 *
 * @param int $ph Image provisoire.
 */
function ma_setup_demo_products( $ph ) {
	$items = array(
		// nom, catégorie, au poids ?, prix (kg ou unité), promo, portion, statut, description, allergènes.
		array( 'Entrecôte de bœuf', 'boeuf', true, 29.90, 0, 250, 'instock', 'Pièce persillée, à griller ou à poêler.', '' ),
		array( 'Bavette de bœuf', 'boeuf', true, 24.50, 0, 250, 'instock', 'Morceau savoureux, à saisir rapidement.', '' ),
		array( 'Haché de bœuf du jour', 'boeuf', true, 14.90, 12.90, 500, 'instock', 'Haché préparé le jour même.', '' ),
		array( 'Rôti de bœuf', 'boeuf', true, 26.90, 0, 500, 'onbackorder', 'Ficelé à la demande, sur commande.', '' ),
		array( 'Escalopes de veau', 'veau', true, 32.90, 0, 250, 'instock', 'Escalopes fines, à poêler une minute par face.', '' ),
		array( 'Blanquette de veau', 'veau', true, 19.90, 0, 500, 'instock', 'Morceaux pour blanquette ou sauté.', '' ),
		array( 'Côtelettes d’agneau', 'agneau', true, 27.90, 24.90, 250, 'instock', 'À griller ou au barbecue.', '' ),
		array( 'Gigot d’agneau', 'agneau', true, 22.90, 0, 1000, 'onbackorder', 'Entier ou tranché, sur commande.', '' ),
		array( 'Épaule d’agneau pour tajine', 'agneau', true, 18.90, 0, 500, 'instock', 'Désossée et coupée en morceaux réguliers.', '' ),
		array( 'Poulet entier', 'poulet', false, 9.90, 0, 0, 'instock', 'Poulet prêt à cuire, environ 1,4 kg. Découpe sur demande.', '' ),
		array( 'Filets de poulet', 'poulet', true, 13.90, 0, 500, 'instock', 'Filets parés.', '' ),
		array( 'Merguez maison', 'preparations-maison', true, 15.90, 13.90, 500, 'instock', 'Préparées dans notre atelier.', '[À compléter : liste des allergènes de la recette]' ),
		array( 'Brochettes marinées', 'preparations-maison', true, 21.90, 0, 500, 'instock', 'Prêtes pour le barbecue.', '[À compléter : liste des allergènes de la marinade]' ),
		array( 'Kefta', 'preparations-maison', true, 16.90, 0, 500, 'instock', 'Viande hachée assaisonnée, à griller ou en tajine.', '[À compléter : liste des allergènes de la recette]' ),
		array( 'Ras el hanout', 'epices-aromates', false, 3.50, 0, 0, 'instock', 'Mélange d’épices, sachet de 100 g.', '' ),
		array( 'Semoule de couscous moyenne', 'riz-semoules', false, 3.20, 0, 0, 'instock', 'Paquet de 1 kg.', '' ),
		array( 'Pois chiches', 'legumineuses', false, 2.40, 0, 0, 'instock', 'Paquet de 1 kg.', '' ),
		array( 'Dattes Medjool', 'dattes-fruits-secs', false, 8.90, 0, 0, 'instock', 'Barquette de 500 g.', '' ),
		array( 'Thé vert à la menthe', 'thes-boissons', false, 4.20, 0, 0, 'outofstock', 'Boîte de 200 g.', '' ),
	);
	foreach ( $items as $it ) {
		$existing = get_page_by_path( sanitize_title( $it[0] ), OBJECT, 'product' );
		if ( $existing ) {
			continue;
		}
		$p    = new WC_Product_Simple();
		$term = get_term_by( 'slug', $it[1], 'product_cat' );
		$p->set_name( $it[0] );
		$p->set_status( 'publish' );
		$p->set_short_description( $it[7] . ' <em>Prix de démonstration.</em>' );
		$p->set_description( $it[7] );
		$p->set_category_ids( $term ? array( $term->term_id ) : array() );
		$p->set_stock_status( $it[6] );
		$p->set_reviews_allowed( false );
		$img = ma_photo_id( array( sanitize_title( $it[0] ), $it[1], $term && $term->parent ? get_term( $term->parent )->slug : '' ), $ph, $it[0] );
		if ( $img ) {
			$p->set_image_id( $img );
		}
		if ( $it[2] ) {
			$p->update_meta_data( '_ma_by_weight', 'yes' );
			$p->update_meta_data( '_ma_price_kg', wc_format_decimal( $it[3] ) );
			$p->update_meta_data( '_ma_sale_price_kg', $it[4] ? wc_format_decimal( $it[4] ) : '' );
			$p->update_meta_data( '_ma_portion_g', $it[5] );
			ma_apply_weight_prices( $p );
		} else {
			$p->set_regular_price( wc_format_decimal( $it[3] ) );
			if ( $it[4] ) {
				$p->set_sale_price( wc_format_decimal( $it[4] ) );
			}
		}
		if ( $it[4] ) {
			$p->set_date_on_sale_to( gmdate( 'Y-m-d', time() + 14 * DAY_IN_SECONDS ) );
		}
		if ( $it[8] ) {
			$p->update_meta_data( '_ma_allergens', $it[8] );
		}
		$p->save();
	}
}

/**
 * Pages légales : brouillons à faire valider, jamais présentés comme garantissant la conformité.
 *
 * @return array clé => [ slug, titre, contenu, description ]
 */
function ma_legal_pages() {
	$warn = ma_p( '<mark>Projet de texte à faire relire par un professionnel (comptable, juriste) avant la mise en ligne publique. Les informations entre crochets sont à compléter.</mark>' );
	return array(
		'mentions'        => array(
			'mentions-legales',
			'Mentions légales',
			$warn
			. ma_h2( 'Identification de l’entreprise' )
			. ma_p( 'Conformément au Code de droit économique (livre XII, article XII.6), voici les informations d’identification de l’entreprise exploitant ce site :' )
			. "<!-- wp:maison-atlas/legal-info /-->\n\n"
			. ma_h2( 'Activité' )
			. ma_p( 'Boucherie et épicerie, vente au comptoir et commande en ligne avec retrait en magasin. [À compléter : numéro d’enregistrement ou d’autorisation AFSCA, si applicable.]' )
			. ma_h2( 'Hébergement du site' )
			. ma_p( '[À compléter : nom, adresse et site de l’hébergeur, par exemple Hostinger.]' )
			. ma_h2( 'Propriété intellectuelle' )
			. ma_p( 'Les textes, le logo et les photographies de ce site appartiennent à Maison Atlas ou sont utilisés avec l’autorisation de leurs auteurs. Toute reproduction sans accord préalable est interdite.' ),
			'Informations légales et identification de l’entreprise Maison Atlas, boucherie et épicerie à Bastogne.',
		),
		'confidentialite' => array(
			'politique-de-confidentialite',
			'Politique de confidentialité',
			$warn
			. ma_h2( 'Responsable du traitement' )
			. ma_p( 'Maison Atlas, [dénomination et adresse à compléter]. Contact : ' . esc_html( ma_get( 'email' ) ) . '.' )
			. ma_h2( 'Données collectées et finalités' )
			. "<!-- wp:list -->\n<ul class=\"wp-block-list\"><!-- wp:list-item -->\n<li><strong>Formulaires de contact et de devis</strong> : nom, téléphone ou e-mail, message. Finalité : répondre à votre demande. Base légale : votre consentement. Conservation : 12 mois au maximum, puis suppression automatique.</li>\n<!-- /wp:list-item --><!-- wp:list-item -->\n<li><strong>Commandes</strong> : nom, téléphone, e-mail, contenu de la commande, créneau de retrait. Finalité : préparer et remettre votre commande. Base légale : exécution du contrat. Conservation : pendant la durée imposée par les obligations comptables et fiscales.</li>\n<!-- /wp:list-item --></ul>\n<!-- /wp:list -->\n\n"
			. ma_h2( 'Destinataires' )
			. ma_p( 'Vos données ne sont ni vendues ni cédées. Elles sont accessibles uniquement à Maison Atlas et à ses prestataires techniques (hébergement du site, envoi des e-mails), dans la limite de leurs missions. [Lister les prestataires réellement utilisés.]' )
			. ma_h2( 'Vos droits' )
			. ma_p( 'Vous pouvez demander l’accès, la rectification, l’effacement de vos données, la limitation ou l’opposition au traitement, ainsi que la portabilité, en écrivant à ' . esc_html( ma_get( 'email' ) ) . '. Vous pouvez aussi introduire une réclamation auprès de l’Autorité de protection des données (www.autoriteprotectiondonnees.be).' ),
			'Comment Maison Atlas protège et utilise vos données personnelles.',
		),
		'cookies'         => array(
			'cookies',
			'Cookies',
			$warn
			. ma_p( 'Ce site n’utilise ni cookies publicitaires, ni outils de mesure d’audience déposant des cookies, ni contenus tiers (cartes, vidéos) qui en déposeraient. C’est pourquoi aucun bandeau de consentement n’est affiché.' )
			. ma_p( 'Seuls des cookies strictement nécessaires au fonctionnement sont utilisés : mémorisation de votre panier lors d’une commande et, pour l’équipe, connexion à l’administration. Ces cookies sont exemptés de consentement.' )
			. ma_p( '[Si un outil de mesure d’audience ou un contenu tiers est ajouté plus tard, cette page et la gestion du consentement devront être mises à jour.]' ),
			'Les cookies utilisés sur le site de Maison Atlas.',
		),
		'conditions'      => array(
			'conditions-de-vente',
			'Conditions de vente',
			$warn
			. ma_h2( 'Commande' )
			. ma_p( 'Les commandes passées sur ce site sont à retirer au magasin Maison Atlas, à Bastogne, sur le créneau choisi. Aucune livraison n’est proposée. La commande est confirmée par e-mail.' )
			. ma_h2( 'Prix et pesée' )
			. ma_p( 'Les prix sont indiqués en euros, toutes taxes comprises. Pour les produits vendus au poids, le prix affiché est une estimation : le montant définitif est calculé à la pesée lors de la préparation, avec un écart habituel d’environ ' . (int) ma_get( 'weight_tolerance' ) . ' %.' )
			. ma_h2( 'Paiement' )
			. ma_p( 'Le paiement s’effectue au retrait, en magasin, par carte bancaire ou en espèces.' )
			. ma_h2( 'Droit de rétractation' )
			. ma_p( 'Conformément à l’article VI.53 du Code de droit économique, le droit de rétractation ne s’applique pas aux denrées susceptibles de se détériorer ou de se périmer rapidement, ni aux biens confectionnés selon les spécifications du client (découpe, préparation sur mesure). [À faire valider.]' )
			. ma_h2( 'Annulation et retrait non effectué' )
			. ma_p( '[À définir : délai d’annulation, conduite à tenir si la commande n’est pas retirée.]' )
			. ma_h2( 'Allergènes' )
			. ma_p( 'Les informations sur les allergènes sont disponibles sur chaque fiche produit et dans le tableau des allergènes, avant la commande.' )
			. ma_h2( 'Litiges' )
			. ma_p( 'Le droit belge est applicable. En cas de litige, vous pouvez vous adresser au Service de médiation pour le consommateur (mediationconsommateur.be). [À compléter : tribunaux compétents.]' ),
			'Conditions de vente de la commande en ligne avec retrait en magasin chez Maison Atlas, Bastogne.',
		),
		'allergenes'      => array(
			'allergenes',
			'Allergènes',
			ma_p( 'Conformément au règlement européen (UE) n° 1169/2011, voici les allergènes présents dans nos préparations. Pour toute question, demandez-nous en magasin.' )
			. "<!-- wp:maison-atlas/allergens /-->\n\n",
			'Tableau des allergènes des préparations de la boucherie Maison Atlas à Bastogne.',
		),
	);
}
