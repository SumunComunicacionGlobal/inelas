<?php
/**
 * sumun icon collection
 *
 * @package smn
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action('init', 'smn_icons_register');

function smn_icons_register(): void
{
	$theme_name = wp_get_theme()->get( 'Name' );
	$sanitized_theme_name = sanitize_title( $theme_name );

	wp_register_icon_collection( $sanitized_theme_name, [
		'label'       => $theme_name,
		/* translators: %s: Theme name. */
		'description' => sprintf( __( 'Iconos para %s.', 'tcore' ), $theme_name ),
	]);

	$files = glob( get_template_directory() . '/assets/icons-collection/*.svg' ) ?: [];

	foreach ( $files as $file ) {
		$name = basename( $file, '.svg' );

		wp_register_icon( $sanitized_theme_name . '/' . $name, [
			'label'     => ucfirst( str_replace( [ '-', '_' ], ' ', $name ) ),
			'file_path' => $file,
		] );
	}

}

function smn_render_product_icon( $block_content, $block, $instance ) {
	$classes = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ) );
	if ( is_admin() || ! in_array( 'product-icon', $classes, true ) ) {
		return $block_content;
	}

	$icons = [
		213 => 'noise',
		324 => 'pipe',
		320 => 'apps',
		326 => 'layers',
		330 => 'color-wheel',
		332 => 'search',
	];
	$post_id = (int) ( $instance->context['postId'] ?? get_the_ID() );
	if ( ! isset( $icons[ $post_id ] ) ) {
		return $block_content;
	}

	$image = new WP_HTML_Tag_Processor( $block_content );
	if ( ! $image->next_tag( 'img' ) ) {
		error_log( 'Missing image in the product-icon block for post ' . $post_id );
		return $block_content;
	}

	$collection = sanitize_title( wp_get_theme()->get( 'Name' ) );
	$svg = wp_get_icon( $collection . '/' . $icons[ $post_id ], [
		'size'  => null,
		'class' => (string) $image->get_attribute( 'class' ),
		'label' => (string) $image->get_attribute( 'alt' ),
	] );
	if ( '' === $svg ) {
		error_log( 'Missing product icon ' . $icons[ $post_id ] . ' for post ' . $post_id );
		return $block_content;
	}

	$icon = new WP_HTML_Tag_Processor( $svg );
	$icon->next_tag( 'svg' );
	foreach ( [ 'width', 'height', 'style', 'title' ] as $attribute ) {
		$value = $image->get_attribute( $attribute );
		if ( is_string( $value ) ) {
			$icon->set_attribute( $attribute, $value );
		}
	}
	$svg = $icon->get_updated_html();
	$content = preg_replace_callback(
		'/<img\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>/i',
		static function () use ( $svg ) {
			return $svg;
		},
		$block_content,
		1
	);

	if ( null === $content ) {
		error_log( 'Could not replace the product-icon image for post ' . $post_id );
		return $block_content;
	}

	return $content;
}
add_filter( 'render_block_core/image', 'smn_render_product_icon', 10, 3 );
