<?php
/**
 * Productos relacionados (ACF «related_products»).
 *
 * Añade la clase adicional «is-related-products» a un bloque (por ejemplo, el grupo
 * de la sección «Productos utilizados» o el propio Query Loop):
 * - Si el post actual no tiene productos relacionados, el bloque no se muestra.
 * - Si los tiene, los Query Loop que contenga muestran solo esos productos,
 *   en el orden elegido en el campo.
 *
 * @package smn
 */

/**
 * IDs del campo related_products del post actual.
 *
 * @return int[]
 */
function smn_related_products_ids() {
	$post_id = is_singular() ? get_queried_object_id() : get_the_ID();
	if ( ! $post_id || ! function_exists( 'get_field' ) ) {
		return array();
	}
	$ids = get_field( 'related_products', $post_id, false );
	return array_values( array_filter( array_map( 'absint', (array) $ids ) ) );
}

/**
 * ¿El bloque lleva la clase is-related-products?
 *
 * @param array $parsed_block Bloque parseado.
 * @return bool
 */
function smn_related_products_has_class( $parsed_block ) {
	$class = isset( $parsed_block['attrs']['className'] ) ? (string) $parsed_block['attrs']['className'] : '';
	return in_array( 'is-related-products', preg_split( '/\s+/', $class ), true );
}

/**
 * Oculta el bloque si no hay productos relacionados y marca su contenido.
 *
 * @param string|null $pre_render   Salida previa.
 * @param array       $parsed_block Bloque parseado.
 * @return string|null
 */
function smn_related_products_pre_render( $pre_render, $parsed_block ) {
	if ( null !== $pre_render || ! smn_related_products_has_class( $parsed_block ) ) {
		return $pre_render;
	}
	if ( ! smn_related_products_ids() ) {
		return '';
	}
	$GLOBALS['smn_related_products_depth'] = ( isset( $GLOBALS['smn_related_products_depth'] ) ? $GLOBALS['smn_related_products_depth'] : 0 ) + 1;
	return $pre_render;
}
add_filter( 'pre_render_block', 'smn_related_products_pre_render', 10, 2 );

/**
 * Cierra la marca al terminar de renderizar el bloque.
 *
 * @param string $content      HTML del bloque.
 * @param array  $parsed_block Bloque parseado.
 * @return string
 */
function smn_related_products_after_render( $content, $parsed_block ) {
	if ( smn_related_products_has_class( $parsed_block ) && ! empty( $GLOBALS['smn_related_products_depth'] ) ) {
		$GLOBALS['smn_related_products_depth']--;
	}
	return $content;
}
add_filter( 'render_block', 'smn_related_products_after_render', 10, 2 );

/**
 * Limita los Query Loop marcados a los productos relacionados.
 *
 * @param array $query Argumentos de WP_Query.
 * @return array
 */
function smn_related_products_query_vars( $query ) {
	if ( empty( $GLOBALS['smn_related_products_depth'] ) ) {
		return $query;
	}
	$ids                          = smn_related_products_ids();
	$query['post__in']            = $ids ? $ids : array( 0 );
	$query['orderby']             = 'post__in';
	$query['posts_per_page']      = max( 1, count( $ids ) );
	$query['offset']              = 0;
	$query['ignore_sticky_posts'] = true;
	unset( $query['post_parent__in'], $query['post__not_in'] );
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'smn_related_products_query_vars', 10, 1 );