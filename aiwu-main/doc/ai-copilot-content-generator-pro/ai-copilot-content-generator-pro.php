<?php
/**
 * Plugin Name: AI Copilot - Content Generator PRO
 * Plugin URI: https://aiwuplugin.com/
 * Description: 
 * Author: AIWU
 * Author URI: https://aiwuplugin.com/
 * Version: 1.3.0
 * Text Domain: ai-copilot-content-generator
 * Domain Path: /languages
 * WC requires at least: 3.4.0
 * WC tested up to: 9.9.3
 **/
define('WAIC_FREE_REQUIRES', '1.3.0');
if (!defined('WAIC_SITE_URL')) {
	define('WAIC_SITE_URL', get_bloginfo('wpurl') . '/');
}

require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'wpUpdater.php';
require_once dirname(__FILE__) . DIRECTORY_SEPARATOR . 'dbUpdater.php';

register_activation_hook(__FILE__, 'waicProActivateCallback');
register_deactivation_hook(__FILE__, 'waicProDeactivateCallback');
register_uninstall_hook(__FILE__, 'waicProUninstallCallback');

add_action( 'before_woocommerce_init', function () {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

add_filter('pre_set_site_transient_update_plugins', 'waicProcheckForPluginUpdate');
add_filter('plugins_api', 'waicProApiCall', 10, 3);
if (!function_exists('getProPlugCodeWaic')) {
	function getProPlugCodeWaic() {
		return 'waic_pro';
	}
}
if (!function_exists('getProPlugDirWaic')) {
	function getProPlugDirWaic() {
		return basename(dirname(__FILE__));
	}
}
if (!function_exists('getProPlugFileWaic')) {
	function getProPlugFileWaic() {
		return basename(__FILE__);
	}
}
if (!function_exists('getProPlugFullPathWaic')) {
	function getProPlugFullPathWaic() {
		return __FILE__;
	}
}
if (!defined('S_YOUR_SECRET_HASH_' . getProPlugCodeWaic())) {
	define('S_YOUR_SECRET_HASH_' . getProPlugCodeWaic(), 'ghTyb432#ghjgjkfwwEcFGHt0gf86Dsf)jdds'); 
}

if (!function_exists('waicProcheckForPluginUpdate')) {
	function waicProcheckForPluginUpdate( $checkedData ) {
		if (class_exists('WpUpdaterWaic')) {
			return WpUpdaterWaic::getInstance( getProPlugDirWaic(), getProPlugFileWaic(), getProPlugCodeWaic() )->checkForPluginUpdate($checkedData);
		}
		return $checkedData;
	}
}
if (!function_exists('waicProApiCall')) {
	function waicProApiCall( $def, $action, $args ) {
		if (class_exists('WpUpdaterWaic')) {
			return WpUpdaterWaic::getInstance( getProPlugDirWaic(), getProPlugFileWaic(), getProPlugCodeWaic() )->myPluginApiCall($def, $action, $args);
		}
		return $def;
	}
}
/**
 * Check if there are base (free) version installed
 */
if (!function_exists('waicProActivateCallback')) {
	function waicProActivateCallback() {
		if (class_exists('WaicDbUpdater')) {
			WaicDbUpdater::runUpdate();
		}
		if (class_exists('WaicFrame')) {
			$arguments = func_get_args();
			call_user_func_array(array('WaicModInstaller', 'check'), $arguments);
			if (get_option(WAIC_DB_PREF . 'first_activation_pro', false) === false) {
				update_option(WAIC_DB_PREF . 'first_activation_pro', 1);
			}
		}
	}
}
if (!function_exists('waicProDeactivateCallback')) {
	function waicProDeactivateCallback() {
		if (class_exists('WaicFrame')) {
			call_user_func_array(array('WaicModInstaller', 'deactivate'), array());
		}
	}
}
if (!function_exists('waicProUninstallCallback')) {
	function waicProUninstallCallback() {
		if (class_exists('WaicFrame')) {
			call_user_func_array(array('WaicModInstaller', 'uninstall'), array());
		}
	}
}
add_action('admin_notices', 'waicProInstallBaseMsg');
if (!function_exists('waicProInstallBaseMsg')) {
	function waicProInstallBaseMsg() {
		$plugName = 'AI Copilot - Content Generator';
		$plugWpUrl = 'https://wordpress.org/plugins/wordpress-ai-copilot/';
		if ( !get_option('waic_full_installed') || !class_exists('WaicFrame') ) {
			echo '<div class="notice error is-dismissible"><p><strong>
				Please install Free (Base) version of ' . esc_html($plugName) . ' plugin, you can get it <a target="_blank" href="' . esc_url($plugWpUrl) . '">here</a> or use Wordpress plugins search functionality,
				activate it, then deactivate and activate again PRO version of ' . esc_html($plugName) . '.
				In this way you will have full and upgraded PRO version of ' . esc_html($plugName) . '.</strong></p></div>';
		} else if (version_compare(WAIC_VERSION, WAIC_FREE_REQUIRES, '<')) {
			echo '<div class="notice error is-dismissible"><p><strong>
				Please install latest Free (Base) version of ' . esc_html($plugName) . ' plugin (requires at least ' . esc_html(WAIC_FREE_REQUIRES) . '), you can get it <a target="_blank" href="' . esc_url($plugWpUrl) . '">here</a> or use Wordpress plugins search functionality,
				activate it, then deactivate and activate again PRO version of ' . esc_html($plugName) . '.
				In this way you will have full and upgraded PRO version of ' . esc_html($plugName) . '.</strong></p></div>';
		}
	}
}
