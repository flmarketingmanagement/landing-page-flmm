<?php
/**
 * Visibilidad en IA: formulario "Descubre cómo te ve ChatGPT" (lead magnet del reporte de Salience).
 *
 * El formulario es de Jetpack Forms: Jetpack guarda la respuesta (Feedback), filtra spam con Akismet
 * y manda la notificación por email. Este archivo agrega el envío por POST (JSON) al webhook
 * configurado en Apariencia > FLMM Studio, con todos los campos, el idioma de la página y la fecha.
 *
 * @package flmm-studio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Clase CSS que identifica el formulario del reporte.
 */
const FLMM_REPORT_FORM_CLASS = 'flmm-ai-report-form';

/**
 * Campos del formulario: clave del webhook => array( tipo, etiqueta EN, etiqueta ES, ancho, obligatorio ).
 */
function flmm_report_fields() {
	return array(
		'name'         => array( 'name', 'Name', 'Nombre', 50, true ),
		'email'        => array( 'email', 'Email', 'Email', 50, true ),
		'website'      => array( 'url', 'Website', 'Sitio web', 50, true ),
		'category'     => array( 'text', 'Category or industry', 'Categoría o rubro', 50, true ),
		'competitor_1' => array( 'text', 'Competitor 1', 'Competidor 1', 50, true ),
		'competitor_2' => array( 'text', 'Competitor 2', 'Competidor 2', 50, true ),
		'consent'      => array( 'checkbox', 'I agree to receive the report by email', 'Acepto recibir el reporte por email', 100, true ),
	);
}

/**
 * Marcado de bloques del formulario (Jetpack Forms) en el idioma dado.
 *
 * @param string $lang 'en' o 'es'.
 * @return string
 */
function flmm_report_form_markup( $lang ) {
	$es   = 'es' === $lang;
	$json = static function ( $data ) {
		return wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	};
	$req    = $es ? '(Obligatorio)' : '(Required)';
	$fields = '';
	foreach ( flmm_report_fields() as $key => $f ) {
		$label = $es ? $f[2] : $f[1];
		if ( 'checkbox' === $f[0] ) {
			$fields .= '<!-- wp:jetpack/field-checkbox ' . $json( array( 'label' => $label, 'required' => $f[4], 'requiredText' => $req, 'className' => 'flmm-report__consent' ) ) . ' /-->';
			continue;
		}
		$input   = 'text' === $f[0] || 'name' === $f[0] ? array() : array( 'type' => $f[0] );
		if ( 'url' === $f[0] ) {
			$input['placeholder'] = 'https://';
		}
		$fields .= '<!-- wp:jetpack/field-' . $f[0] . ' ' . $json( array( 'required' => $f[4], 'width' => $f[3] ) ) . ' --><div>'
			. '<!-- wp:jetpack/label ' . $json( array( 'label' => $label, 'requiredText' => $req ) ) . ' /-->'
			. '<!-- wp:jetpack/input' . ( $input ? ' ' . $json( $input ) : '' ) . ' /-->'
			. '</div><!-- /wp:jetpack/field-' . $f[0] . ' -->';
	}
	return '<!-- wp:jetpack/contact-form ' . $json(
		array(
			'to'                    => flmm_option( 'email' ),
			'subject'               => $es ? 'Reporte de visibilidad en IA (ES): nueva solicitud' : 'AI visibility report (EN): new request',
			'confirmationType'      => 'text',
			'customThankyou'        => 'message',
			'customThankyouHeading' => $es ? 'Listo' : 'Done',
			'customThankyouMessage' => $es
				? 'Listo, estamos analizando tu marca en ChatGPT, Gemini y Claude. Te llega a tu email en menos de 6 horas.'
				: 'Done, we are analyzing your brand in ChatGPT, Gemini and Claude. It will reach your inbox in less than 6 hours.',
			'jetpackCRM'            => false,
			'submitButtonText'      => ( $es ? 'Quiero mi reporte' : 'Get my report' ) . ' →',
			'className'             => 'flmm-jetpack-form ' . FLMM_REPORT_FORM_CLASS,
		)
	) . ' --><div class="wp-block-jetpack-contact-form">' . $fields . '</div><!-- /wp:jetpack/contact-form -->';
}

/**
 * Agrega el texto "Recibe tu reporte gratis..." junto al botón de envío.
 *
 * @param string $html HTML del formulario.
 * @param string $note Texto.
 * @return string
 */
function flmm_report_add_note( $html, $note ) {
	$span  = '<span class="flmm-report__note">' . esc_html( $note ) . '</span>';
	$count = 0;
	$html  = preg_replace( '#(<button[^>]*type="submit"[^>]*>.*?</button>)#s', '$1' . $span, $html, 1, $count );
	return $count ? $html : $html . '<p class="flmm-report__note">' . esc_html( $note ) . '</p>';
}

/**
 * URL del webhook (constante FLMM_REPORT_WEBHOOK o ajuste del theme).
 *
 * @return string
 */
function flmm_report_webhook_url() {
	if ( defined( 'FLMM_REPORT_WEBHOOK' ) && FLMM_REPORT_WEBHOOK ) {
		return (string) FLMM_REPORT_WEBHOOK;
	}
	return (string) flmm_option( 'report_webhook' );
}

/**
 * Arma el contenido que se envía al webhook a partir de los campos de Jetpack.
 *
 * @param array  $fields   Campos (objetos Contact_Form_Field o array etiqueta => valor).
 * @param int    $page_id  Página donde está el formulario.
 * @param int    $entry_id Respuesta guardada por Jetpack (Feedback).
 * @return array
 */
function flmm_report_payload( $fields, $page_id, $entry_id = 0 ) {
	$by_label = array();
	foreach ( (array) $fields as $key => $field ) {
		if ( is_object( $field ) && method_exists( $field, 'get_attribute' ) ) {
			$label = (string) $field->get_attribute( 'label' );
			$value = isset( $field->value ) ? $field->value : '';
		} else {
			$label = (string) $key;
			$value = $field;
		}
		$label              = trim( preg_replace( '/^\d+_/', '', $label ) );
		$by_label[ $label ] = is_array( $value ) ? implode( ', ', $value ) : (string) $value;
	}
	$lang = function_exists( 'pll_get_post_language' ) && $page_id ? pll_get_post_language( $page_id, 'slug' ) : '';
	$lang = $lang ? $lang : flmm_lang();
	$data = array();
	foreach ( flmm_report_fields() as $key => $f ) {
		$value = '';
		foreach ( array( $f[1], $f[2] ) as $label ) {
			if ( isset( $by_label[ $label ] ) ) {
				$value = $by_label[ $label ];
				break;
			}
		}
		$data[ $key ] = 'consent' === $key ? '' !== $value : $value;
	}
	return array_merge(
		$data,
		array(
			'form'     => 'ai-visibility-report',
			'lang'     => 'es' === $lang ? 'es' : 'en',
			'date'     => wp_date( 'c' ),
			'page_url' => $page_id ? get_permalink( $page_id ) : '',
			'entry_id' => (int) $entry_id,
		)
	);
}

/**
 * Después de que Jetpack guarda la respuesta: si es el formulario del reporte, la manda al webhook.
 *
 * @param int   $post_id      Respuesta (Feedback).
 * @param array $fields       Campos visibles.
 * @param bool  $is_spam      Marcada como spam por Akismet.
 * @param array $entry_values Datos de la entrada.
 */
function flmm_report_send_webhook( $post_id, $fields, $is_spam = false, $entry_values = array() ) {
	if ( $is_spam ) {
		return;
	}
	$is_report = false;
	foreach ( (array) $fields as $field ) {
		if ( is_object( $field ) && isset( $field->form ) && is_object( $field->form ) && method_exists( $field->form, 'get_attribute' ) ) {
			$is_report = false !== strpos( (string) $field->form->get_attribute( 'className' ), FLMM_REPORT_FORM_CLASS );
			break;
		}
	}
	if ( ! $is_report ) {
		return;
	}
	$url     = flmm_report_webhook_url();
	$page_id = (int) wp_get_post_parent_id( $post_id );
	if ( ! $page_id && ! empty( $entry_values['entry_permalink'] ) ) {
		$page_id = (int) url_to_postid( $entry_values['entry_permalink'] );
	}
	$payload = flmm_report_payload( $fields, $page_id, $post_id );
	if ( ! $url || ! wp_http_validate_url( $url ) ) {
		update_post_meta( $post_id, '_flmm_report_webhook', 'Sin webhook configurado (Apariencia > FLMM Studio).' );
		return;
	}
	$response = wp_remote_post(
		$url,
		array(
			'timeout' => 15,
			'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'    => wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
		)
	);
	$status = is_wp_error( $response ) ? 'Error: ' . $response->get_error_message() : 'HTTP ' . wp_remote_retrieve_response_code( $response );
	update_post_meta( $post_id, '_flmm_report_webhook', $status . ' · ' . gmdate( 'c' ) );
}
add_action( 'grunion_after_feedback_post_inserted', 'flmm_report_send_webhook', 20, 4 );

/**
 * Botón "Agenda la auditoría completa": usa el link de agenda de los ajustes o, si no hay, el contacto.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 * @return string
 */
function flmm_report_booking_link( $html, $block ) {
	if ( 'core/button' !== $block['blockName'] || false === strpos( $html, 'href="#book-audit"' ) ) {
		return $html;
	}
	$url = (string) flmm_option( 'booking_url' );
	if ( $url ) {
		return str_replace( 'href="#book-audit"', 'href="' . esc_url( $url ) . '" target="_blank" rel="noopener"', $html );
	}
	return str_replace( 'href="#book-audit"', 'href="#contact"', $html );
}
add_filter( 'render_block', 'flmm_report_booking_link', 10, 2 );
