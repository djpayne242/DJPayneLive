<?php
/**
 * Plugin Name: DJ Payne Bookings & Invoices
 * Plugin URI:  https://github.com/djpayne242/DJPayneLive
 * Description: Online booking for DJ Payne Live — packages, services and add-ons, instant invoices, and credit-card payment through WooCommerce (deposit or full). Includes an on-the-spot invoice builder for the DJ.
 * Version:     1.0.3
 * Author:      Dj Payne Events
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: djpayne-bookings
 */

if (!defined('ABSPATH')) exit;

define('DJP_VERSION', '1.0.3');
define('DJP_FILE', __FILE__);
define('DJP_DIR', plugin_dir_path(__FILE__));
define('DJP_URL', plugin_dir_url(__FILE__));

require_once DJP_DIR . 'includes/class-djp-settings.php';
require_once DJP_DIR . 'includes/class-djp-catalog.php';
require_once DJP_DIR . 'includes/class-djp-pricing.php';
require_once DJP_DIR . 'includes/class-djp-bookings.php';
require_once DJP_DIR . 'includes/class-djp-emails.php';
require_once DJP_DIR . 'includes/class-djp-woo.php';
require_once DJP_DIR . 'includes/class-djp-invoice.php';
require_once DJP_DIR . 'includes/class-djp-rest.php';
require_once DJP_DIR . 'includes/class-djp-shortcodes.php';
require_once DJP_DIR . 'includes/class-djp-admin.php';

DJP_Catalog::init();
DJP_Bookings::init();
DJP_Woo::init();
DJP_Invoice::init();
DJP_REST::init();
DJP_Shortcodes::init();
if (is_admin()) DJP_Admin::init();

register_activation_hook(__FILE__, function () {
	DJP_Catalog::register();
	DJP_Bookings::register();
	DJP_Invoice::rewrite();
	DJP_Catalog::seed();
	flush_rewrite_rules();
});
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');

/** Format money with WooCommerce when present. */
function djp_money($amount) {
	$amount = (float) $amount;
	$sym = function_exists('get_woocommerce_currency_symbol') ? html_entity_decode(get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8') : '$';
	return ($amount < 0 ? '-' : '') . $sym . number_format(abs($amount), 2);
}

/** One-time correction of the old phone number and address in saved settings. */
add_action('init', function () {
	if (get_option('djp_contact_fix_v1')) return;
	$s = get_option('djp_settings');
	if (is_array($s)) {
		if (isset($s['business_phone'])) $s['business_phone'] = str_replace('810-4246', '820-4246', $s['business_phone']);
		if (isset($s['business_addr'])) $s['business_addr'] = trim(str_replace(['#22 Jean Street, ', '#22 Jean Street'], '', $s['business_addr']));
		update_option('djp_settings', $s);
	}
	foreach (['djl_phone' => ['810-4246', '820-4246'], 'djl_address' => ['#22 Jean Street, ', '']] as $mod => $r) {
		$v = get_theme_mod($mod);
		if (is_string($v) && $v !== '') set_theme_mod($mod, trim(str_replace($r[0], $r[1], $v)));
	}
	update_option('djp_contact_fix_v1', 1);
}, 5);
