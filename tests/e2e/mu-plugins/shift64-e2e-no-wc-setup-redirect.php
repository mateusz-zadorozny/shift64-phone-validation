<?php
/**
 * Plugin Name: SHIFT64 e2e – no WooCommerce setup wizard redirect
 * Description: Test fixture for the wp-env setup. Mounted into wp-content/mu-plugins by .wp-env.json; never shipped.
 *
 * On a fresh database wp-env activates WooCommerce first, which sets the
 * _wc_activation_redirect transient. The next `wp plugin activate` (this
 * plugin's) runs in WP-CLI's admin context, so WooCommerce redirects to its
 * setup wizard on admin_init; WP-CLI catches the redirect and ends the
 * command with exit code 0 before the plugin is activated. Every spec then
 * runs against a store without the plugin. Skipping the redirect lets the
 * activation finish.
 *
 * @package Shift64\SmartPhoneValidation\Tests
 */

add_filter( 'woocommerce_prevent_automatic_wizard_redirect', '__return_true' );
