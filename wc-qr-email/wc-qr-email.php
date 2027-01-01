<?php
/**
 * Plugin Name: WooCommerce QR Email
 * Version: 1.3.0
 * Requires PHP: 8.1
 * Requires Plugins: woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Učitava biblioteku php-qrcode
if ( ! is_file( __DIR__ . '/vendor/autoload.php' ) ) {
	add_action( 'admin_notices', function () {
		echo '<div class="notice notice-error"><p>WooCommerce QR Email: nedostaje folder <code>vendor</code>. Pokrenite <code>composer install --no-dev</code> u folderu plugina.</p></div>';
	} );
	return;
}

require_once __DIR__ . '/vendor/autoload.php';


// sta pise u qr kodu
function wcqr_content( $order ) {
	return $order->get_meta( 'fdwooemails_extension_key', true );
}

function wcqr_png( $text ) {
	$options = new \chillerlan\QRCode\QROptions( array(
		'outputType'   => \chillerlan\QRCode\Output\QROutputInterface::GDIMAGE_PNG,
		'outputBase64' => false,
		'scale'        => 12,
	) );
	return ( new \chillerlan\QRCode\QRCode( $options ) )->render( $text );
}

// pravi,encoduje i vraca img
function wcqr_img( $order ) {
	try {
		$png = wcqr_png( wcqr_content( $order ) );
	} catch ( \Throwable $e ) {
		error_log( 'WC QR Email: ' . $e->getMessage() ); 
		return '';
	}

	$upload = wp_upload_dir();
	$file   = 'wcqr/' . wp_hash( wcqr_content( $order ) ) . '.png';

	if ( ! wp_mkdir_p( $upload['basedir'] . '/wcqr' ) || false === file_put_contents( $upload['basedir'] . '/' . $file, $png ) ) {
		error_log( 'WC QR Email: ' . $file );
		return '';
	}

	$src = $upload['baseurl'] . '/' . $file;

	return '<img src="' . esc_url( $src ) . '" width="246" height="246" alt="QR kod">';
}

add_filter( 'woocommerce_locate_template', function ( $template, $template_name ) {
	$ours = array( 'emails/customer-completed-order.php' );

	if ( in_array( $template_name, $ours, true ) ) {
		return __DIR__ . '/templates/email-qr.php';
	}
	return $template;
}, 10, 2 );
