<?php 
// Shortcodes 

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fecha_copyright_function() {
	return date('Y');
}
add_shortcode('fecha_copyright','fecha_copyright_function');

function resumen_producto_function() {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	$resumen = '';
	
	global $post;

	if ( $post->post_excerpt ) {
		$resumen = wpautop( $post->post_excerpt );
	}

	$resumen .= get_field( 'product_summary' );
	return is_string( $resumen ) ? '<div class="product-summary">' . wp_kses_post( $resumen ) . '</div>' : '';
}
add_shortcode( 'resumen_producto', 'resumen_producto_function' );

