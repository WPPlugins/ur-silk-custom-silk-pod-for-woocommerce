<?php
/**
 * Plugin Name:       UR Silk: Custom Silk POD for WooCommerce
 * Plugin URI:        https://partners.ursilk.com/
 * Description:       Connect your WooCommerce store to UR Silk Partners for custom 100% mulberry silk scarves & silk pajamas print-on-demand, 100% blind dropshipping, and automatic carrier tracking sync.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            UR Silk
 * Author URI:        https://ursilk.com/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ur-silk-custom-silk-pod-for-woocommerce
 * Requires Plugins:  woocommerce
 * WC requires at least: 7.0
 * WC tested up to:   9.8
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'UR_SILK_POD_VERSION', '1.0.0' );
define( 'UR_SILK_POD_FILE', __FILE__ );
define( 'UR_SILK_POD_DIR', plugin_dir_path( __FILE__ ) );
define( 'UR_SILK_POD_URL', plugin_dir_url( __FILE__ ) );
define( 'UR_SILK_POD_PORTAL_URL', 'https://partners.ursilk.com' );

/**
 * Declare WooCommerce High-Performance Order Storage (HPOS) compatibility.
 */
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}
);

/**
 * Check if WooCommerce is active before booting plugin features.
 */
add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', 'ursilk_pod_missing_wc_notice' );
			return;
		}
		require_once UR_SILK_POD_DIR . 'includes/class-ursilk-pod-admin.php';
		require_once UR_SILK_POD_DIR . 'includes/class-ursilk-pod-tracking.php';

		URSilk_POD_Admin::init();
		URSilk_POD_Tracking::init();
	}
);

/**
 * Admin notice displayed when WooCommerce is not active.
 */
function ursilk_pod_missing_wc_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-error"><p>';
	echo esc_html__( 'UR Silk: Custom Silk POD for WooCommerce requires WooCommerce to be installed and active.', 'ur-silk-custom-silk-pod-for-woocommerce' );
	echo '</p></div>';
}

/**
 * Add quick Settings link on the Plugins list screen.
 *
 * @param array $links Existing action links.
 * @return array
 */
add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		$settings_url = admin_url( 'admin.php?page=ur-silk-custom-silk-pod' );
		array_unshift(
			$links,
			'<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Connect & Settings', 'ur-silk-custom-silk-pod-for-woocommerce' ) . '</a>'
		);
		return $links;
	}
);
