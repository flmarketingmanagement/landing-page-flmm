<?php
/**
 * Bloque flmm/lead-magnet: formulario de un descargable.
 *
 * Atributos: key (clave en flmm_lead_magnets(), por defecto trends-2027) y layout ('form' o 'card').
 *
 * @package flmm-studio
 */

defined( 'ABSPATH' ) || exit;

$flmm_key    = ! empty( $attributes['key'] ) ? sanitize_key( $attributes['key'] ) : 'trends-2027';
$flmm_layout = ! empty( $attributes['layout'] ) && 'card' === $attributes['layout'] ? 'card' : 'form';
echo flmm_lead_form( $flmm_key, flmm_lang(), $flmm_layout ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
