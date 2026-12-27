<?php

/**
 * Plugin Name: FD WooCommerce Emails Extension
 * Description: 
 * Version: 1.0.0
 * Requires Plugins: woocommerce
 * Text Domain: fdwooemails-extension
 *
 * @package FDWooEmailsExtension
 */

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Add a cryptographically random key to a newly created order.
 *
 * @param int $order_id The order ID.
 */
function fdwooemails_extension_add_order_key($order_id)
{
	$order = wc_get_order($order_id);

	if (! $order || $order->get_meta('fdwooemails_extension_key', true)) {
		return;
	}

	$order->update_meta_data('fdwooemails_extension_key', bin2hex(random_bytes(32)));
	$order->save_meta_data();
}
add_action('woocommerce_new_order', 'fdwooemails_extension_add_order_key');
