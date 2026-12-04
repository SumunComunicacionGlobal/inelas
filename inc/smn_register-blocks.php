<?php
/**
 * Register ACF Blocks
 *
 * @link https://www.advancedcustomfields.com/resources/acf_register_block_type/
 *
 * @return void
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom blocks script
 */

function smn_register_blocks() {
    
    // Partent title Block
    require_once get_stylesheet_directory() . '/custom-blocks/parent-title/parent-title.php';
    register_block_type( get_stylesheet_directory() . '/custom-blocks/parent-title', [ 
        'render_callback' => 'smn_render_parent_title_block'] );
    
    // Carousel Block
    register_block_type( get_stylesheet_directory() . '/custom-blocks/carousel' );
    register_block_type( get_stylesheet_directory() . '/custom-blocks/slide');

    // Product Image Gallery Block
    require_once get_stylesheet_directory() . '/custom-blocks/product-image-gallery/product-image-gallery.php';
    register_block_type(
        get_stylesheet_directory() . '/custom-blocks/product-image-gallery',
        array( 'render_callback' => 'smn_render_product_image_gallery_block' )
    );

}

add_action( 'init', 'smn_register_blocks' );
