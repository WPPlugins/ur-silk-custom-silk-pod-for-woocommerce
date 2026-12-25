<?php
/**
 * Admin settings and 1-click connection screen under WooCommerce -> UR Silk.
 *
 * @package URSilkCustomSilkPOD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class URSilk_POD_Admin {

	/**
	 * Option name storing plugin settings.
	 */
	const OPTION_KEY = 'ursilk_pod_settings';

	/**
	 * Register admin hooks.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ), 65 );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
	}

	/**
	 * Return merged plugin settings with defaults.
	 *
	 * @return array
	 */
	public static function get_settings() {
		$defaults = array(
			'show_customer_tracking' => 'yes',
			'show_email_tracking'    => 'yes',
		);
		$saved    = get_option( self::OPTION_KEY, array() );
		return wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
	}

	/**
	 * Add submenu under WooCommerce.
	 */
	public static function register_menu() {
		add_submenu_page(
			'woocommerce',
			__( 'UR Silk: Custom Silk POD', 'ur-silk-custom-silk-pod-for-woocommerce' ),
			__( 'UR Silk POD', 'ur-silk-custom-silk-pod-for-woocommerce' ),
			'manage_woocommerce',
			'ur-silk-custom-silk-pod-for-woocommerce',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Register settings with proper sanitization callback.
	 */
	public static function register_settings() {
		register_setting(
			'ursilk_pod_settings_group',
			self::OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				'default'           => array(
					'show_customer_tracking' => 'yes',
					'show_email_tracking'    => 'yes',
				),
			)
		);
	}

	/**
	 * Sanitize checkbox settings.
	 *
	 * @param mixed $input Raw option input.
	 * @return array
	 */
	public static function sanitize_settings( $input ) {
		$input = is_array( $input ) ? $input : array();
		return array(
			'show_customer_tracking' => ! empty( $input['show_customer_tracking'] ) ? 'yes' : 'no',
			'show_email_tracking'    => ! empty( $input['show_email_tracking'] ) ? 'yes' : 'no',
		);
	}

	/**
	 * Enqueue admin stylesheet only on our plugin screen.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public static function enqueue_assets( $hook ) {
		if ( 'woocommerce_page_ur-silk-custom-silk-pod' !== $hook ) {
			return;
		}
		wp_enqueue_style(
			'ursilk-pod-admin',
			UR_SILK_POD_URL . 'assets/admin.css',
			array(),
			UR_SILK_POD_VERSION
		);
	}

	/**
	 * Check whether an active UR Silk WooCommerce REST API key already exists in this store.
	 *
	 * @return bool
	 */
	public static function has_active_api_key() {
		global $wpdb;
		$table = $wpdb->prefix . 'woocommerce_api_keys';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$count = (int) $wpdb->get_var(
			$wpdb->prepare(
				'SELECT COUNT(key_id) FROM %i WHERE description LIKE %s',
				$table,
				'%UR Silk%'
			)
		);
		return $count > 0;
	}

	/**
	 * Build 1-click connection URL pointing to UR Silk Partners Portal.
	 *
	 * @return string
	 */
	public static function get_connect_url() {
		return add_query_arg(
			array(
				'connect_store' => rawurlencode( home_url( '/' ) ),
			),
			UR_SILK_POD_PORTAL_URL . '/woocommerce/'
		);
	}

	/**
	 * Render the WooCommerce -> UR Silk POD admin page.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$settings    = self::get_settings();
		$is_linked   = self::has_active_api_key();
		$is_https    = is_ssl() || 0 === strpos( home_url(), 'https://' );
		$permalinks  = '' !== (string) get_option( 'permalink_structure', '' );
		$connect_url = self::get_connect_url();
		$portal_url  = UR_SILK_POD_PORTAL_URL . '/woocommerce/';
		?>
		<div class="wrap ursilk-pod-wrap">
			<div class="ursilk-pod-hero">
				<div>
					<p class="ursilk-pod-eyebrow"><?php esc_html_e( 'HANGZHOU MULBERRY SILK ATELIER SINCE 2011', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></p>
					<h1><?php esc_html_e( 'UR Silk: Custom Silk POD & Blind Dropshipping', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></h1>
					<p class="ursilk-pod-lead"><?php esc_html_e( 'Produce custom Grade 6A mulberry silk scarves and silk pajamas, map your WooCommerce variants 1-to-1, import paid orders automatically, and sync carrier tracking back to your store in 100% neutral blind packaging.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></p>
				</div>
				<div class="ursilk-pod-status">
					<?php if ( $is_linked ) : ?>
						<span class="ursilk-pod-badge ursilk-pod-badge--ok"><?php esc_html_e( 'REST API Key Active', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></span>
					<?php else : ?>
						<span class="ursilk-pod-badge ursilk-pod-badge--wait"><?php esc_html_e( 'Ready to Connect', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></span>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( ! $is_https || ! $permalinks ) : ?>
				<div class="notice notice-warning inline">
					<p>
						<?php if ( ! $is_https ) : ?>
							<strong><?php esc_html_e( 'HTTPS Required:', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></strong>
							<?php esc_html_e( 'WooCommerce REST API authorization requires an active HTTPS SSL certificate on your store.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?>
						<?php endif; ?>
						<?php if ( ! $permalinks ) : ?>
							<strong><?php esc_html_e( 'Pretty Permalinks Required:', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></strong>
							<?php esc_html_e( 'Please enable Post name permalinks under Settings -> Permalinks so the WooCommerce REST API is accessible.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?>
						<?php endif; ?>
					</p>
				</div>
			<?php endif; ?>

			<div class="ursilk-pod-grid">
				<div class="ursilk-pod-card">
					<p class="ursilk-pod-eyebrow"><?php esc_html_e( 'STEP 1 · STORE CONNECTION', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></p>
					<h2><?php echo $is_linked ? esc_html__( 'Manage your UR Silk connection', 'ur-silk-custom-silk-pod-for-woocommerce' ) : esc_html__( 'Connect your WooCommerce store in 1 click', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></h2>
					<p><?php esc_html_e( 'Click the button below to sign in (or create a free partner account) on UR Silk Partners and approve WooCommerce REST API access. Only mapped silk products are synced — your other store products stay completely untouched.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></p>

					<p class="ursilk-pod-actions">
						<a class="button button-primary button-hero ursilk-pod-btn-dark" href="<?php echo esc_url( $connect_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo $is_linked ? esc_html__( 'Open UR Silk Partners Portal', 'ur-silk-custom-silk-pod-for-woocommerce' ) : esc_html__( 'Connect to UR Silk Partners', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?>
						</a>
						<a class="button button-secondary button-hero" href="<?php echo esc_url( $portal_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Manage Product Mappings', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?>
						</a>
					</p>

					<ol class="ursilk-pod-steps">
						<li><?php esc_html_e( 'Click "Connect to UR Silk Partners" and approve WooCommerce REST API access.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></li>
						<li><?php esc_html_e( 'Map your silk scarf or silk pajama variants (S / M / L / XL) to your UR Silk designs — or import products in 1 click.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></li>
						<li><?php esc_html_e( 'Order 1-piece samples or Hangzhou warehouse bulk stock anytime inside your UR Silk portal.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></li>
						<li><?php esc_html_e( 'When buyers pay on your store, UR Silk imports the order automatically and writes carrier tracking back once dispatched.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></li>
					</ol>
				</div>

				<div class="ursilk-pod-card">
					<p class="ursilk-pod-eyebrow"><?php esc_html_e( 'STEP 2 · BUYER TRACKING DISPLAY (100% BLIND)', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></p>
					<h2><?php esc_html_e( 'Shipment tracking preferences', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></h2>
					<p><?php esc_html_e( 'When UR Silk syncs a carrier tracking number back to a fulfilled order, this plugin displays only the carrier name, tracking number, and tracking link — with zero mention of UR Silk.', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></p>

					<form method="post" action="options.php">
						<?php settings_fields( 'ursilk_pod_settings_group' ); ?>
						<table class="form-table" role="presentation">
							<tr>
								<th scope="row"><?php esc_html_e( 'My Account order page', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[show_customer_tracking]" value="yes" <?php checked( 'yes', $settings['show_customer_tracking'] ); ?>>
										<?php esc_html_e( 'Show shipment tracking card on customer order details page', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?>
									</label>
								</td>
							</tr>
							<tr>
								<th scope="row"><?php esc_html_e( 'Completed order email', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></th>
								<td>
									<label>
										<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[show_email_tracking]" value="yes" <?php checked( 'yes', $settings['show_email_tracking'] ); ?>>
										<?php esc_html_e( 'Include carrier & tracking link inside WooCommerce Completed Order emails', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?>
									</label>
								</td>
							</tr>
						</table>
						<?php submit_button( __( 'Save Tracking Settings', 'ur-silk-custom-silk-pod-for-woocommerce' ) ); ?>
					</form>

					<div class="ursilk-pod-links">
						<a href="https://ursilk.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'UR Silk Website', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></a>
						&middot;
						<a href="https://partners.ursilk.com/privacy-policy/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Privacy Policy', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></a>
						&middot;
						<a href="mailto:bush@ursilk.com"><?php esc_html_e( 'Partner Support', 'ur-silk-custom-silk-pod-for-woocommerce' ); ?></a>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
