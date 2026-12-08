<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Agrega un filtro para el bloque de consulta de WordPress
// que muestra los posts relacionados en la página de un post y los filtra por categorías
add_filter('render_block_data', function ($parsed_block) {
    if (
        is_single() &&
        isset($parsed_block['blockName']) &&
        $parsed_block['blockName'] === 'core/query' &&
        isset($parsed_block['attrs']['className']) &&
        strpos($parsed_block['attrs']['className'], 'is-style-is-related-posts') !== false
    ) {
        $category_ids = wp_get_post_categories(get_the_ID());

        if (!empty($category_ids)) {
            $parsed_block['attrs']['query']['categoryIds'] = $category_ids;
            $parsed_block['attrs']['query']['exclude'] = [get_the_ID()];
            $parsed_block['attrs']['query']['sticky'] = '';
            $parsed_block['attrs']['query']['perPage'] = 6;
        }
    }

    return $parsed_block;
});

add_filter( 'render_block_core/post-terms', function ( $block_content ) {
    $content = preg_replace_callback(
        "~<a\\b(?:[^>\"']|\"[^\"]*\"|'[^']*')*>|</a\\s*>~i",
        function ( $match ) {
            return '/' === $match[0][1] ? '</span>' : '<span class="wp-block-post-terms__term">';
        },
        $block_content
    );

    if ( null === $content ) {
        error_log( 'Could not remove links from the post terms block.' );
        return $block_content;
    }

    return $content;
} );

function smn_get_technical_sheet_url() {
    $post_id = get_queried_object_id();

    if ( ! function_exists( 'get_field' ) ) {
        error_log( 'ACF is required to resolve the technical sheet for post ' . $post_id );
        return '';
    }

    $file_id = get_field( 'ficha_tecnica', $post_id );
    if ( empty( $file_id ) ) {
        return '';
    }

    $attachment_id = filter_var( $file_id, FILTER_VALIDATE_INT, array( 'options' => array( 'min_range' => 1 ) ) );
    if ( false === $attachment_id ) {
        error_log( 'Invalid ficha_tecnica attachment ID for post ' . $post_id );
        return '';
    }

    $file_url = wp_get_attachment_url( $attachment_id );
    if ( ! $file_url ) {
        error_log( 'Missing ficha_tecnica attachment URL for post ' . $post_id );
        return '';
    }

    return esc_url( $file_url );
}

function smn_render_technical_sheet_card( $block_content, $block ) {
    $classes = preg_split( '/\s+/', trim( $block['attrs']['className'] ?? '' ) );

    if ( is_admin() || ! is_singular() || ! in_array( 'descargar-ficha-card', $classes, true ) ) {
        return $block_content;
    }

    $file_url = smn_get_technical_sheet_url();
    if ( '' === $file_url ) {
        return '';
    }

    $processor = new WP_HTML_Tag_Processor( $block_content );
    while ( $processor->next_tag( 'a' ) ) {
        if ( '#ficha-tecnica' === $processor->get_attribute( 'href' ) ) {
            $processor->set_attribute( 'href', $file_url );
            $processor->set_attribute( 'target', '_blank' );
        }
    }

    return $processor->get_updated_html();
}
add_filter( 'render_block', 'smn_render_technical_sheet_card', 10, 2 );

function smn_render_technical_sheet_button( $block_content ) {
    if ( is_admin() || ! is_singular() ) {
        return $block_content;
    }

    $processor = new WP_HTML_Tag_Processor( $block_content );
    while ( $processor->next_tag( 'a' ) ) {
        if ( '#ficha-tecnica' !== $processor->get_attribute( 'href' ) ) {
            continue;
        }

        $file_url = smn_get_technical_sheet_url();
        if ( '' === $file_url ) {
            return '';
        }

        $processor->set_attribute( 'href', $file_url );
        $processor->set_attribute( 'target', '_blank' );
    }

    return $processor->get_updated_html();
}
add_filter( 'render_block_core/button', 'smn_render_technical_sheet_button' );

// Template Part has no anchor support, so add the header id here.
function smn_add_masthead_id( $block_content, $block ) {
    $slug = $block['attrs']['slug'] ?? '';
    $theme = $block['attrs']['theme'] ?? get_stylesheet();

    if ( '' === $slug || get_stylesheet() !== $theme ) {
        return $block_content;
    }

    $template_part = get_block_template( $theme . '//' . $slug, 'wp_template_part' );
    if ( ! $template_part || WP_TEMPLATE_PART_AREA_HEADER !== $template_part->area ) {
        return $block_content;
    }

    $processor = new WP_HTML_Tag_Processor( $block_content );

    if ( $processor->next_tag() && null === $processor->get_attribute( 'id' ) ) {
        $processor->set_attribute( 'id', 'masthead' );
    }

    return $processor->get_updated_html();
}
add_filter( 'render_block_core/template-part', 'smn_add_masthead_id', 10, 2 );

add_filter( 'render_block', function ( $block_content, $block ) {
    if ( empty( $block['blockName'] ) || 'core/table' !== $block['blockName'] ) {
        return $block_content;
    }

    return preg_replace_callback(
        '/(<(th|td)\b[^>]*>)(.*?)(<\/\2\s*>)/is',
        function ( $matches ) {
            $opening_tag = $matches[1];
            $content = $matches[3];
            $text = trim( preg_replace( '/[\s\x{00a0}]+/u', ' ', html_entity_decode( wp_strip_all_tags( $content ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );

            if ( 'th' === strtolower( $matches[2] ) && false !== stripos( $text, 'INAPRENE' ) ) {
                $processor = new WP_HTML_Tag_Processor( $opening_tag );
                if ( $processor->next_tag( 'TH' ) ) {
                    $processor->add_class( 'has-inaprene-highlight' );
                    $opening_tag = $processor->get_updated_html();
                }
            }

            $levels = array( '✗' => 0, '◐' => 1, '✓' => 2, '✓✓' => 3 );
            $level = $levels[ $text ] ?? null;
            if ( null === $level && preg_match( '/^nivel ([0-3])$/i', $text, $level_match ) ) {
                $level = (int) $level_match[1];
            }

            if ( null !== $level ) {
                $label = sprintf(
                    /* translators: %d: level from 0 to 3. */
                    __( 'Nivel %d de 3', 'inelas' ),
                    $level
                );
                $content = '<span class="indicadores-nivel" role="img" aria-label="' . esc_attr( $label ) . '">';
                for ( $i = 0; $i < 3; $i++ ) {
                    $content .= $i < $level
                        ? '<span class="indicador-nivel indicador-nivel-activo"></span>'
                        : '<span class="indicador-nivel"></span>';
                }
                $content .= '</span>';
            }

            return $opening_tag . $content . $matches[4];
        },
        $block_content
    );
}, 10, 2 );

add_filter( 'render_block', function ( $block_content, $block, $instance ) {
    if (
        'core/post-featured-image' !== $block['blockName'] ||
        ! is_page() ||
        ! function_exists( 'get_field' ) ||
        empty( $instance->context['postId'] ) ||
        (int) $instance->context['postId'] !== get_queried_object_id()
    ) {
        return $block_content;
    }

    $video_id = get_field( 'hero_video', $instance->context['postId'] );
    if ( ! $video_id ) {
        return $block_content;
    }

    if ( ! is_numeric( $video_id ) || ! wp_attachment_is( 'video', (int) $video_id ) ) {
        error_log( 'Invalid hero_video attachment for page ' . $instance->context['postId'] );
        return $block_content;
    }

    $video_url = wp_get_attachment_url( (int) $video_id );
    if ( ! $video_url ) {
        error_log( 'Missing hero_video URL for page ' . $instance->context['postId'] );
        return $block_content;
    }

    $video = '<video autoplay muted loop playsinline aria-hidden="true" src="' . esc_url( $video_url ) . '"></video>';

    if ( '' === $block_content ) {
        $attributes = $instance->attributes;
        $video_styles = '';
        foreach ( array( 'aspectRatio' => 'aspect-ratio', 'width' => 'width', 'height' => 'height', 'scale' => 'object-fit' ) as $attribute => $property ) {
            if ( ! empty( $attributes[ $attribute ] ) && 'auto' !== $attributes[ $attribute ] ) {
                $video_styles .= safecss_filter_attr( $property . ':' . $attributes[ $attribute ] ) . ';';
            }
        }
        if ( $video_styles ) {
            $video = str_replace( '<video ', '<video style="' . esc_attr( $video_styles ) . '" ', $video );
        }
        if ( ! empty( $attributes['isLink'] ) ) {
            $video = '<a href="' . esc_url( get_the_permalink( $instance->context['postId'] ) ) . '"' .
                ( ! empty( $attributes['linkTarget'] ) ? ' target="' . esc_attr( $attributes['linkTarget'] ) . '"' : '' ) .
                ( ! empty( $attributes['rel'] ) ? ' rel="' . esc_attr( $attributes['rel'] ) . '"' : '' ) .
                '>' . $video . '</a>';
        }

        $previous_block = WP_Block_Supports::$block_to_render;
        WP_Block_Supports::$block_to_render = $block;
        $wrapper_attributes = get_block_wrapper_attributes();
        WP_Block_Supports::$block_to_render = $previous_block;

        return '<figure ' . $wrapper_attributes . '>' . $video . '</figure>';
    }

    $updated_content = preg_replace_callback(
        '/<img\b(?:[^>"\']|"[^"]*"|\'[^\']*\')*>/i',
        function ( $matches ) use ( $video_url ) {
            $processor = new WP_HTML_Tag_Processor( $matches[0] );
            $processor->next_tag( 'img' );
            $style = $processor->get_attribute( 'style' );
            $class = $processor->get_attribute( 'class' );

            return '<video autoplay muted loop playsinline aria-hidden="true" src="' . esc_url( $video_url ) . '"' .
                ( is_string( $class ) ? ' class="' . esc_attr( $class ) . '"' : '' ) .
                ( is_string( $style ) ? ' style="' . esc_attr( $style ) . '"' : '' ) .
                '></video>';
        },
        $block_content,
        1,
        $replacements
    );

    if ( null === $updated_content || 0 === $replacements ) {
        error_log( 'Could not replace the featured image with hero_video for page ' . $instance->context['postId'] );
        return $block_content;
    }

    return $updated_content;
}, 10, 3 );

add_action( 'pre_get_posts', 'smn_pre_get_posts' );
function smn_pre_get_posts($query) {
    if (!$query->is_main_query() || is_admin() ) return;

    if (is_search()) {
        $query->set('posts_per_page', 30);
    } elseif( is_tax( 'portfolio_category') ) {
        $query->set('posts_per_page', 24);
    }
}

function cmplz_show_banner_on_click() {
	?>
	<script>
        function addEvent(event, selector, callback, context) {
            document.addEventListener(event, e => {
                if ( e.target.closest(selector) ) {
                    callback(e);
                }
            });
        }
        addEvent('click', 'a.cmplz-show-banner, li.cmplz-show-banner > a', function(){
            event.preventDefault();
            document.querySelectorAll('.cmplz-manage-consent').forEach(obj => {
                obj.click();
            });
        });
	</script>
	<?php
}
add_action( 'wp_footer', 'cmplz_show_banner_on_click' );

// TEMPORAL: mantiene abierta la superposición móvil del menú para maquetarla. Poner a false o borrar al terminar.
define( 'SMN_DEBUG_NAV_OVERLAY', false );

function smn_force_nav_overlay_open( $block_content ) {
    $processor = new WP_HTML_Tag_Processor( $block_content );

    if ( ! $processor->next_tag( 'nav' ) ) {
        return $block_content;
    }

    while ( $processor->next_tag( array( 'class_name' => 'wp-block-navigation__responsive-container' ) ) ) {
        $processor->add_class( 'is-menu-open' );
        $processor->add_class( 'has-modal-open' );
        // Without these directives the Interactivity API can no longer remove the open classes.
        $processor->remove_attribute( 'data-wp-class--is-menu-open' );
        $processor->remove_attribute( 'data-wp-class--has-modal-open' );
    }

    return $processor->get_updated_html();
}

add_filter( 'render_block_core/navigation', function ( $block_content ) {
    if ( ! SMN_DEBUG_NAV_OVERLAY || ! is_user_logged_in() ) {
        return $block_content;
    }

    return smn_force_nav_overlay_open( $block_content );
} );

