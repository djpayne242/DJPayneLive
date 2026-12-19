<?php
/**
 * Plugin Name: DJ Payne Bookings & Invoices
 * Plugin URI:  https://github.com/djpayne242/DJPayneLive
 * Description: Online booking for DJ Payne Live — packages, services and add-ons, instant invoices, and credit-card payment through WooCommerce (deposit or full). Includes an on-the-spot invoice builder for the DJ.
 * Version:     1.0.1
 * Author:      Dj Payne Events
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Text Domain: djpayne-bookings
 */

if (!defined('ABSPATH')) exit;

define('DJP_VERSION', '1.0.1');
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
