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

/**
 * Keep only one cart item, retaining the most recently added/restored item.
 *
 * @param string $keep_cart_item_key Cart item key to retain, if provided.
 */
function fdwooemails_extension_limit_cart_items($keep_cart_item_key = '')
{
	$cart = WC()->cart;

	if (! $cart) {
		return;
	}

	$cart_items = $cart->get_cart();

	if (! isset($cart_items[$keep_cart_item_key])) {
		foreach ($cart_items as $cart_item_key => $cart_item) {
			$keep_cart_item_key = $cart_item_key;
		}
	}

	foreach ($cart_items as $cart_item_key => $cart_item) {
		if ($cart_item_key !== $keep_cart_item_key) {
			$cart->remove_cart_item($cart_item_key);
		}
	}

	if (isset($cart_items[$keep_cart_item_key]) && 1 !== $cart_items[$keep_cart_item_key]['quantity']) {
		$cart->set_quantity($keep_cart_item_key, 1);
	}
}

/**
 * Enforce the item limit after restoring the cart from the session.
 */
function fdwooemails_extension_limit_restored_cart_items()
{
	fdwooemails_extension_limit_cart_items();
}

add_action('woocommerce_add_to_cart', 'fdwooemails_extension_limit_cart_items');
add_action('woocommerce_cart_loaded_from_session', 'fdwooemails_extension_limit_restored_cart_items');

/**
 * Redirect customers to checkout after adding a product to the cart.
 *
 * @param string $url Redirect URL.
 * @return string
 */
function fdwooemails_extension_add_to_cart_redirect($url)
{
	return wc_get_checkout_url();
}
add_filter('woocommerce_add_to_cart_redirect', 'fdwooemails_extension_add_to_cart_redirect');

/**
 * Redirect after WooCommerce's AJAX add-to-cart event.
 */
function fdwooemails_extension_ajax_add_to_cart_redirect()
{
	wp_enqueue_script('wc-add-to-cart');
	wp_add_inline_script(
		'wc-add-to-cart',
		'jQuery( document.body ).on( "added_to_cart", function() { window.location.href = '
			. wp_json_encode(wc_get_checkout_url())
			. '; } );'
	);
}
add_action('wp_enqueue_scripts', 'fdwooemails_extension_ajax_add_to_cart_redirect');

/**
 * Redirect customers who open the cart page to checkout.
 */
function fdwooemails_extension_cart_page_redirect()
{
	if (is_cart()) {
		wp_safe_redirect(wc_get_checkout_url());
		exit;
	}
}
add_action('template_redirect', 'fdwooemails_extension_cart_page_redirect');
