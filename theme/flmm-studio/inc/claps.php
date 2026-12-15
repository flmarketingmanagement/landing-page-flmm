<?php
/**
 * Aplausos en los artículos del blog.
 *
 * Botón debajo del artículo (antes de la biografía del autor). Cada visitante puede aplaudir
 * hasta 10 veces por sesión (sessionStorage en el navegador). El total se guarda en el meta
 * flmm_claps del post y se lee y suma por REST (flmm/v1/claps), así funciona aunque la página
 * esté en caché.
 *
 * Contra abuso: cada petición suma como máximo 10 y cada IP (guardada solo como hash, por un día)
 * suma como máximo 10 por artículo al día.
 *
 * @package flmm-studio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Máximo de aplausos por persona y artículo.
 */
function flmm_claps_max() {
	return 10;
}

/**
 * Total de aplausos de un artículo.
 *
 * @param int $post_id ID.
 * @return int
 */
function flmm_claps_count( $post_id ) {
	return max( 0, (int) get_post_meta( $post_id, 'flmm_claps', true ) );
}

/**
 * Indica si el ID es un artículo publicado.
 *
 * @param int $post_id ID.
 * @return bool
 */
function flmm_claps_valid_post( $post_id ) {
	return $post_id > 0 && 'post' === get_post_type( $post_id ) && 'publish' === get_post_status( $post_id );
}

/**
 * Rutas REST.
 */
function flmm_claps_routes() {
	register_rest_route(
		'flmm/v1',
		'/claps',
		array(
			array(
				'methods'             => 'GET',
				'callback'            => 'flmm_claps_get',
				'permission_callback' => '__return_true',
				'args'                => array( 'id' => array( 'required' => true, 'sanitize_callback' => 'absint' ) ),
			),
			array(
				'methods'             => 'POST',
				'callback'            => 'flmm_claps_add',
				'permission_callback' => '__return_true',
				'args'                => array(
					'id' => array( 'required' => true, 'sanitize_callback' => 'absint' ),
					'n'  => array( 'required' => true, 'sanitize_callback' => 'absint' ),
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'flmm_claps_routes' );

/**
 * Respuesta sin caché.
 *
 * @param array $data Datos.
 * @param int   $code Código HTTP.
 * @return WP_REST_Response
 */
function flmm_claps_response( $data, $code = 200 ) {
	$res = new WP_REST_Response( $data, $code );
	$res->header( 'Cache-Control', 'no-store, max-age=0' );
	return $res;
}

/**
 * GET: total del artículo.
 *
 * @param WP_REST_Request $req Petición.
 * @return WP_REST_Response
 */
function flmm_claps_get( $req ) {
	$id = (int) $req['id'];
	if ( ! flmm_claps_valid_post( $id ) ) {
		return flmm_claps_response( array( 'ok' => false ), 404 );
	}
	return flmm_claps_response( array( 'ok' => true, 'count' => flmm_claps_count( $id ) ) );
}

/**
 * POST: suma aplausos (máximo 10 por petición y 10 por IP y artículo al día).
 *
 * @param WP_REST_Request $req Petición.
 * @return WP_REST_Response
 */
function flmm_claps_add( $req ) {
	$id = (int) $req['id'];
	if ( ! flmm_claps_valid_post( $id ) ) {
		return flmm_claps_response( array( 'ok' => false ), 404 );
	}
	$max = flmm_claps_max();
	$n   = min( $max, max( 0, (int) $req['n'] ) );

	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key  = 'flmm_clap_' . substr( wp_hash( $ip . '|' . $id . '|' . gmdate( 'Y-m-d' ) ), 0, 32 );
	$used = (int) get_transient( $key );
	$n    = min( $n, max( 0, $max - $used ) );

	if ( $n > 0 ) {
		set_transient( $key, $used + $n, DAY_IN_SECONDS );
		update_post_meta( $id, 'flmm_claps', flmm_claps_count( $id ) + $n );
	}
	return flmm_claps_response( array( 'ok' => true, 'added' => $n, 'count' => flmm_claps_count( $id ) ) );
}

/**
 * Ícono de manos aplaudiendo (trazo, hereda el color del texto).
 *
 * @return string
 */
function flmm_claps_icon() {
	return '<svg class="flmm-claps__icon" viewBox="6 2 36 40" width="46" height="46" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
		. '<path d="M17 20l-4.6-6.2a2.1 2.1 0 0 1 3.4-2.5l7.4 10"/>'
		. '<path d="M14.6 24.6l-4.8-6.5a2.1 2.1 0 0 1 3.4-2.5l5.1 6.9"/>'
		. '<path d="M14.2 29.4l-3.3-4.4a2.1 2.1 0 0 1 3.4-2.5l3.1 4.2"/>'
		. '<path d="M23 21.3l-3.9-5.3a2.1 2.1 0 0 1 3.4-2.5l6.2 8.4c3.6 4.9 2.6 11.7-2.3 15.3-4.9 3.6-10.9 2.3-14.5-2.6l-1.6-2.2a2.1 2.1 0 0 1 3.4-2.5l1.9 2.6"/>'
		. '<path d="M27.5 14.6l-1.9-2.6a2.1 2.1 0 0 1 3.4-2.5l6.7 9.1c3.3 4.5 3 10.3-.4 14.3"/>'
		. '<path d="M33.5 9.5l1.6 2.2"/>'
		. '<path d="M24 5.5v3.2"/><path d="M30.5 4.5l-1.3 3"/><path d="M18 5.5l1.4 2.8"/>'
		. '</svg>';
}

/**
 * HTML del botón.
 *
 * @param int $post_id ID.
 * @return string
 */
function flmm_claps_html( $post_id ) {
	$count = flmm_claps_count( $post_id );
	return '<div class="flmm-claps" data-claps data-id="' . (int) $post_id . '" data-count="' . (int) $count . '">'
		. '<button type="button" class="flmm-claps__btn" aria-label="' . esc_attr( flmm__( 'Clap for this article' ) ) . '">'
		. flmm_claps_icon()
		. '<span class="flmm-claps__bubble" aria-hidden="true"></span>'
		. '</button>'
		. '<p class="flmm-claps__label" aria-live="polite"></p>'
		. '</div>';
}

/**
 * Pone el botón antes de la biografía del autor en los artículos.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 * @return string
 */
function flmm_claps_render_block( $html, $block ) {
	if ( 'flmm/author-box' !== $block['blockName'] || ! is_singular( 'post' ) ) {
		return $html;
	}
	$id = (int) get_queried_object_id();
	if ( ! flmm_claps_valid_post( $id ) ) {
		return $html;
	}
	wp_enqueue_script( 'flmm-claps', FLMM_URI . '/assets/js/claps.js', array(), FLMM_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'flmm-claps',
		'flmmClaps',
		array(
			'url'   => esc_url_raw( rest_url( 'flmm/v1/claps' ) ),
			'max'   => flmm_claps_max(),
			'first' => flmm__( 'Be the first to clap!' ),
			'one'   => flmm__( '1 clap' ),
			'many'  => flmm__( '%d claps' ),
			'done'  => flmm__( 'Thanks for the claps!' ),
		)
	);
	return flmm_claps_html( $id ) . $html;
}
add_filter( 'render_block', 'flmm_claps_render_block', 10, 2 );
