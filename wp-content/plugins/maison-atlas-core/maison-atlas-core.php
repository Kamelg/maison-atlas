<?php
/**
 * Plugin Name:       Maison Atlas — Fonctions du commerce
 * Description:       Coordonnées et horaires centralisés, blocs (horaires, contact, actions rapides, formulaires, promotions), commande et retrait en magasin avec WooCommerce (vente au poids, créneaux de retrait, statuts), données structurées LocalBusiness.
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Author:            Maison Atlas
 * License:           GPL-2.0-or-later
 * Text Domain:       maison-atlas-core
 * Domain Path:       /languages
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

define( 'MA_CORE_VERSION', '1.0.0' );
define( 'MA_CORE_FILE', __FILE__ );
define( 'MA_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'MA_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once MA_CORE_DIR . 'includes/helpers.php';
require_once MA_CORE_DIR . 'includes/settings.php';
require_once MA_CORE_DIR . 'includes/blocks.php';
require_once MA_CORE_DIR . 'includes/forms.php';
require_once MA_CORE_DIR . 'includes/seo.php';
require_once MA_CORE_DIR . 'includes/setup.php';

add_action(
	'plugins_loaded',
	static function () {
		load_plugin_textdomain( 'maison-atlas-core', false, dirname( plugin_basename( MA_CORE_FILE ) ) . '/languages' );
		if ( class_exists( 'WooCommerce' ) ) {
			require_once MA_CORE_DIR . 'includes/woocommerce.php';
		}
	}
);

register_activation_hook( MA_CORE_FILE, 'ma_core_activate' );
register_deactivation_hook( MA_CORE_FILE, 'ma_core_deactivate' );

/**
 * Activation : options par défaut + tâche planifiée de purge des messages.
 */
function ma_core_activate() {
	if ( false === get_option( 'maison_atlas_settings' ) ) {
		add_option( 'maison_atlas_settings', ma_default_settings() );
	}
	if ( ! wp_next_scheduled( 'ma_purge_messages' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'ma_purge_messages' );
	}
}

/**
 * Désactivation : retire la tâche planifiée.
 */
function ma_core_deactivate() {
	wp_clear_scheduled_hook( 'ma_purge_messages' );
}
