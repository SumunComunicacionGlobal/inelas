<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function smn_render_product_menu( $block_content, $block ) {
    if ( '#productos' !== ( $block['attrs']['url'] ?? '' ) || empty( $block['innerBlocks'] ) ) {
        return $block_content;
    }

    $items = array();
    $menu_id = wp_unique_id( 'product-menu-' );
    $icons = array(
        'productos-cribado'          => 'noise',
        'recubrimientos-antidesgaste' => 'apps',
        'tuberia'                    => 'pipe',
        'separacion'                 => 'layers',
        'ruedas-y-rodillos'          => 'color-wheel',
        'a-medida'                   => 'align-horizontal-justify-center',
        'otros-productos'            => 'wire',
    );

    foreach ( $block['innerBlocks'] as $inner_block ) {
        $attributes = $inner_block['attrs'] ?? array();
        $page_id = 'page' === ( $attributes['type'] ?? '' ) ? (int) ( $attributes['id'] ?? 0 ) : 0;
        $page = $page_id ? get_post( $page_id ) : null;

        if ( ! $page || 'publish' !== $page->post_status ) {
            $items[] = render_block( $inner_block );
            continue;
        }

        $label = wp_strip_all_tags( $attributes['label'] ?? get_the_title( $page ) );
        $url = get_permalink( $page );
        $panel_id = $menu_id . '-page-' . $page_id;
        $children = get_children(
            array(
                'post_parent' => $page_id,
                'post_type'   => 'page',
                'post_status' => 'publish',
                'orderby'     => 'menu_order title',
                'order'       => 'ASC',
                'numberposts' => -1,
            )
        );
        $links = '';

        foreach ( $children as $child ) {
            $links .= sprintf(
                '<li><a href="%1$s">%2$s</a></li>',
                esc_url( get_permalink( $child ) ),
                esc_html( get_the_title( $child ) )
            );
        }

        $icon = $icons[ $page->post_name ] ?? 'apps';
        $toggle = '';
        $panel = '';

        if ( ! empty( $children ) ) {
            $toggle = sprintf(
                '<button class="smn-product-menu__category-toggle" type="button" aria-expanded="false" aria-controls="%1$s" aria-label="%2$s"></button>',
                esc_attr( $panel_id ),
                esc_attr( sprintf( __( 'Mostrar productos de %s', 'inelas' ), $label ) )
            );
            $panel = sprintf(
                '<div class="smn-product-menu__panel" id="%1$s"><a class="smn-product-menu__heading" href="%2$s">%3$s</a><ul class="smn-product-menu__pages">%4$s</ul></div>',
                esc_attr( $panel_id ),
                esc_url( $url ),
                esc_html( $label ),
                $links
            );
        }

        $items[] = sprintf(
            '<li class="smn-product-menu__category">
                <div class="smn-product-menu__category-row">
                    <a class="smn-product-menu__category-link" href="%1$s"><img src="%2$s" width="24" height="24" alt="">%3$s</a>
                    %4$s
                </div>
                %5$s
            </li>',
            esc_url( $url ),
            esc_url( get_theme_file_uri( '/assets/icons-collection/' . $icon . '.svg' ) ),
            esc_html( $label ),
            $toggle,
            $panel
        );
    }

    if ( empty( $items ) ) {
        return $block_content;
    }

    wp_enqueue_script(
        'smn-product-menu',
        get_theme_file_uri( '/assets/js/product-menu.js' ),
        array(),
        filemtime( get_theme_file_path( '/assets/js/product-menu.js' ) ),
        true
    );

    return sprintf(
        '<li class="wp-block-navigation-item smn-product-menu">
            <button type="button" class="smn-product-menu__trigger" aria-expanded="false" aria-controls="%1$s">%2$s</button>
            <div class="smn-product-menu__dropdown" id="%1$s"><ul class="smn-product-menu__categories">%3$s</ul></div>
        </li>',
        esc_attr( $menu_id ),
        esc_html( wp_strip_all_tags( $block['attrs']['label'] ?? __( 'Productos', 'inelas' ) ) ),
        implode( '', $items )
    );
}
add_filter( 'render_block_core/navigation-submenu', 'smn_render_product_menu', 10, 2 );
