<?php
/**
 * E-mail client « Votre commande est prête ».
 *
 * @package MaisonAtlasCore
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'MA_Email_Ready' ) && class_exists( 'WC_Email' ) ) {

	/**
	 * Envoyé quand une commande passe au statut « Prête à retirer ».
	 */
	class MA_Email_Ready extends WC_Email {

		/**
		 * Constructeur.
		 */
		public function __construct() {
			$this->id             = 'ma_order_ready';
			$this->customer_email = true;
			$this->title          = __( 'Commande prête à retirer', 'maison-atlas-core' );
			$this->description    = __( 'Envoyé au client quand sa commande passe au statut « Prête à retirer ».', 'maison-atlas-core' );
			$this->placeholders   = array(
				'{order_date}'   => '',
				'{order_number}' => '',
			);
			add_action( 'woocommerce_order_status_ma-ready_notification', array( $this, 'trigger' ), 10, 2 );
			parent::__construct();
		}

		/**
		 * Objet par défaut.
		 *
		 * @return string
		 */
		public function get_default_subject() {
			return __( 'Votre commande {order_number} est prête', 'maison-atlas-core' );
		}

		/**
		 * Titre par défaut.
		 *
		 * @return string
		 */
		public function get_default_heading() {
			return __( 'Votre commande vous attend', 'maison-atlas-core' );
		}

		/**
		 * Texte additionnel par défaut.
		 *
		 * @return string
		 */
		public function get_default_additional_content() {
			return __( 'À tout de suite chez Maison Atlas !', 'maison-atlas-core' );
		}

		/**
		 * Déclenchement.
		 *
		 * @param int           $order_id Identifiant.
		 * @param WC_Order|bool $order    Commande.
		 */
		public function trigger( $order_id, $order = false ) {
			$this->setup_locale();
			if ( $order_id && ! is_a( $order, 'WC_Order' ) ) {
				$order = wc_get_order( $order_id );
			}
			if ( is_a( $order, 'WC_Order' ) ) {
				$this->object                         = $order;
				$this->recipient                      = $order->get_billing_email();
				$this->placeholders['{order_date}']   = wc_format_datetime( $order->get_date_created() );
				$this->placeholders['{order_number}'] = $order->get_order_number();
			}
			if ( $this->is_enabled() && $this->get_recipient() ) {
				$this->send( $this->get_recipient(), $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments() );
			}
			$this->restore_locale();
		}

		/**
		 * Corps HTML.
		 *
		 * @return string
		 */
		public function get_content_html() {
			ob_start();
			do_action( 'woocommerce_email_header', $this->get_heading(), $this );
			echo '<p>' . esc_html__( 'Bonne nouvelle : votre commande a été préparée et pesée. Elle vous attend au magasin.', 'maison-atlas-core' ) . '</p>';
			do_action( 'woocommerce_email_order_details', $this->object, false, false, $this );
			$extra = $this->get_additional_content();
			if ( $extra ) {
				echo wp_kses_post( wpautop( wptexturize( $extra ) ) );
			}
			do_action( 'woocommerce_email_footer', $this );
			return ob_get_clean();
		}

		/**
		 * Corps texte.
		 *
		 * @return string
		 */
		public function get_content_plain() {
			ob_start();
			echo esc_html( wp_strip_all_tags( $this->get_heading() ) ) . "\n\n";
			echo esc_html__( 'Bonne nouvelle : votre commande a été préparée et pesée. Elle vous attend au magasin.', 'maison-atlas-core' ) . "\n\n";
			do_action( 'woocommerce_email_order_details', $this->object, false, true, $this );
			echo "\n" . esc_html( wp_strip_all_tags( $this->get_additional_content() ) ) . "\n";
			return ob_get_clean();
		}
	}
}
