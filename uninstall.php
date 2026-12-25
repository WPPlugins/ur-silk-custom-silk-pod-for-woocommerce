<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package URSilkCustomSilkPOD
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'ursilk_pod_settings' );
