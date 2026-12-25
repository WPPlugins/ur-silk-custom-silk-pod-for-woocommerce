<?php
/**
 * Displays synced carrier tracking details on Admin Order screens, customer My Account order views,
 * and WooCommerce Completed Order emails (100% blind — zero supplier branding shown to buyers).
 *
 * @package URSilkCustomSilkPOD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class URSilk_POD_Tracking {

	/**
	 * Register tracking display hooks.
	 */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_order_metabox' ) );
		add_action( 'woocommerce_order_details_before_order_table', array( __CLASS__, 'render_customer_tracking' ), 15 );
		add_action( 'woocommerce_email_before_order_table', array( __CLASS__, 'render_email_tracking' ), 15, 4 );
	}

	/**
	 * Read synced tracking items stored in standard _wc_shipment_tracking_items meta.
	 *
	 * @param WC_Order $order WooCommerce order object.
	 * @return array
	 */
	public static function get_tracking_items( $order ) {
		if ( ! $order instanceof WC_Order ) {
			return array();
		}
		$raw = $order->get_meta( '_wc_shipment_tracking_items', true );
		if ( ! is_array( $raw ) || empty( $raw ) ) {
			return array();
		}
		$out = array();
		foreach ( $raw as $item ) {
			if ( ! is_array( $item ) || empty( $item['tracking_number'] ) ) {
				continue;
			}
			$provider = ! empty( $item['tracking_provider'] )
				? sanitize_text_field( (string) $item['tracking_provider'] )
				: sanitize_text_field( (string) ( $item['custom_tracking_provider'] ?? '' ) );
			$number   = sanitize_text_field( (string) $item['tracking_number'] );
			$link     = ! empty( $item['custom_tracking_link'] )
				? esc_url_raw( (string) $item['custom_tracking_link'] )
				: self::build_carrier_url( $provider, $number );

			$out[] = array(
				'provider'     => $provider ? $provider : __( 'Carrier', 'ur-silk-custom-silk-pod-for-woocommerce' ),
				'number'       => $number,
				'link'         => $link,
				'date_shipped' => ! empty( $item['date_shipped'] ) ? (int) $item['date_shipped'] : 0,
			);
		}
		return $out;
	}

	/**
	 * Build a clean public carrier tracking URL fallback when no explicit link is stored.
	 *
	 * @param string $provider Carrier name.
	 * @param string $number   Tracking number.
	 * @return string
	 */
	public static function build_carrier_url( $provider, $number ) {
		$p = strtolower( trim( (string) $provider ) );
		$n = rawurlencode( trim( (string) $number ) );
		if ( '' === $n ) {
			return '';
		}
		if ( false !== strpos( $p, 'usps' ) ) {
			return 'https://tools.usps.com/go/TrackConfirmAction?tLabels=' . $n;
		}
		if ( false !== strpos( $p, 'fedex' ) ) {
			return 'https://www.fedex.com/fedextrack/?trknbr=' . $n;
		}
		if ( false !== strpos( $p, 'royal mail' ) ) {
			return 'https://www.royalmail.com/track-your-item#/tracking-results/' . $n;
		}
		if ( false !== strpos( $p, 'dpd' ) ) {
			return 'https://tracking.dpd.de/status/en_US/parcel/' . $n;
		}
		return 'https://t.17track.net/en#nums=' . $n;
	}

	/**
	 * Register side metabox on both HPOS and legacy WooCommerce order screens.
	 */
	public static function register_order_metabox() {
		$screens = array( 'shop_order' );
		if ( function_exists( 'wc_get_page_screen_id' ) ) {
			$hpos = wc_get_page_screen_id( 'shop-order' );
			if ( $hpos ) {
				$screens[] = $hpos;
			}
		}
		foreach ( array_unique( $screens ) as $screen ) {
			add_meta_box(
				'ursilk_pod_tracking_box',
				__( 'UR Silk Shipment Tracking', 'ur-silk-custom-silk-pod-for-woocommerce' ),
				array( __CLASS__, 'render_order_metabox' ),
				$screen,
				'side',
				'default'
			);
		}
	}

	/**
	 * Render admin order metabox content.
	 *
	 * @param WP_Post|WC_Order $post_or_order Order object or post.
	 */
	public static function render_order_metabox( $post_or_order ) {
		$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
		$items = self::get_tracking_items( $order );
		if ( empty( $items ) ) {
			echo '<p class="description">' . esc_html__( 'No synced carrier tracking number yet. Once UR Silk dispatches this order, tracking will appear here automatically.', 'ur-silk-custom-silk-pod-for-woocommerce' ) . '</p>';
			return;
		}
		foreach ( $items as $it ) {
			echo '<p style="margin:0 0 8px">';
			echo '<strong>' . esc_html( $it['provider'] ) . '</strong><br>';
			echo '<code>' . esc_html( $it['number'] ) . '</code>';
			if ( ! empty( $it['link'] ) ) {
				echo ' &mdash; <a href="' . esc_url( $it['link'] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Track', 'ur-silk-custom-silk-pod-for-woocommerce' ) . '</a>';
			}
			echo '</p>';
		}
	}

	/**
	 * Render 100% blind shipment tracking card on customer My Account -> View Order page.
	 *
	 * @param WC_Order $order WooCommerce order.
	 */
	public static function render_customer_tracking( $order ) {
		$settings = URSilk_POD_Admin::get_settings();
		if ( 'yes' !== $settings['show_customer_tracking'] ) {
			return;
		}
		// Skip if official WooCommerce Shipment Tracking or AST plugin is already rendering this meta.
		if ( class_exists( 'WC_Shipment_Tracking' ) || class_exists( 'WC_Advanced_Shipment_Tracking_Actions' ) ) {
			return;
		}
		$items = self::get_tracking_items( $order );
		if ( empty( $items ) ) {
			return;
		}
		echo '<section class="woocommerce-order-tracking" style="margin:0 0 24px;padding:16px 20px;border:1px solid #e2e2e2;border-radius:4px">';
		echo '<h2 style="margin:0 0 10px;font-size:1.15em">' . esc_html__( 'Shipment Tracking', 'ur-silk-custom-silk-pod-for-woocommerce' ) . '</h2>';
		foreach ( $items as $it ) {
			echo '<p style="margin:0 0 6px">';
			echo '<strong>' . esc_html( $it['provider'] ) . ':</strong> ';
			echo '<code>' . esc_html( $it['number'] ) . '</code> ';
			if ( ! empty( $it['link'] ) ) {
				echo '<a href="' . esc_url( $it['link'] ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Track package', 'ur-silk-custom-silk-pod-for-woocommerce' ) . '</a>';
			}
			echo '</p>';
		}
		echo '</section>';
	}

	/**
	 * Include 100% blind shipment tracking inside WooCommerce Completed Order emails.
	 *
	 * @param WC_Order $order         Order object.
	 * @param bool     $sent_to_admin Whether email is sent to admin.
	 * @param bool     $plain_text    Whether email is plain text.
	 * @param WC_Email $email         Email object.
	 */
	public static function render_email_tracking( $order, $sent_to_admin, $plain_text, $email ) {
		$settings = URSilk_POD_Admin::get_settings();
		if ( 'yes' !== $settings['show_email_tracking'] ) {
			return;
		}
		if ( class_exists( 'WC_Shipment_Tracking' ) || class_exists( 'WC_Advanced_Shipment_Tracking_Actions' ) ) {
			return;
		}
		if ( ! $email || 'customer_completed_order' !== $email->id ) {
			return;
		}
		$items = self::get_tracking_items( $order );
		if ( empty( $items ) ) {
			return;
		}
		if ( $plain_text ) {
			echo "\n" . esc_html__( 'Shipment Tracking', 'ur-silk-custom-silk-pod-for-woocommerce' ) . "\n";
			foreach ( $items as $it ) {
				echo esc_html( $it['provider'] . ': ' . $it['number'] ) . ( ! empty( $it['link'] ) ? ' (' . esc_url( $it['link'] ) . ')' : '' ) . "\n";
			}
			echo "\n";
			return;
		}
		echo '<div style="margin:0 0 20px;padding:14px 18px;border:1px solid #e5e5e5;border-radius:4px">';
		echo '<h2 style="margin:0 0 8px;font-size:16px">' . esc_html__( 'Shipment Tracking', 'ur-silk-custom-silk-pod-for-woocommerce' ) . '</h2>';
		foreach ( $items as $it ) {
			echo '<p style="margin:0 0 6px">';
			echo '<strong>' . esc_html( $it['provider'] ) . ':</strong> ' . esc_html( $it['number'] );
			if ( ! empty( $it['link'] ) ) {
				echo ' &mdash; <a href="' . esc_url( $it['link'] ) . '">' . esc_html__( 'Track package', 'ur-silk-custom-silk-pod-for-woocommerce' ) . '</a>';
			}
			echo '</p>';
		}
		echo '</div>';
	}
}
