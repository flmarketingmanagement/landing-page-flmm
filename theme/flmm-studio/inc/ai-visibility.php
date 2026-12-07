<?php
/**
 * Visibilidad en IA: formulario "Descubre cómo te ve ChatGPT" (reporte gratis de Salience).
 *
 * El formulario envía a /wp-json/flmm/v1/ai-report. El endpoint manda los datos por POST (JSON)
 * al webhook de n8n y devuelve su respuesta: el mensaje de éxito solo se muestra con HTTP 200.
 * Además avisa por email a la casilla de los ajustes (hello@).
 *
 * Campos (nombres exactos que espera n8n): nombre, email, sitio_web, rubro, competidor_1,
 * competidor_2, idioma (oculto), consentimiento (true/false) y hp (antispam oculto, vacío).
 *
 * @package flmm-studio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Webhook de n8n por defecto (se puede cambiar en Apariencia > FLMM Studio).
 */
const FLMM_REPORT_WEBHOOK_DEFAULT = 'https://flmarketingmanagement.app.n8n.cloud/webhook/flmm-visibilidad-ia-lead';

/**
 * Campos visibles: nombre => array( tipo, etiqueta EN, etiqueta ES, obligatorio, autocomplete ).
 */
function flmm_report_fields() {
	return array(
		'nombre'       => array( 'text', 'Name', 'Nombre', true, 'name' ),
		'email'        => array( 'email', 'Email', 'Email', true, 'email' ),
		'sitio_web'    => array( 'text', 'Website', 'Sitio web', true, 'url' ),
		'rubro'        => array( 'select', 'Category or industry', 'Categoría o rubro', false, 'off' ),
		'competidor_1' => array( 'text', 'Competitor 1', 'Competidor 1', false, 'off' ),
		'competidor_2' => array( 'text', 'Competitor 2', 'Competidor 2', false, 'off' ),
	);
}

/**
 * Opciones de "Categoría o rubro": array( EN, ES ). La última abre un campo para escribir.
 */
function flmm_report_industries() {
	return array(
		array( 'E-commerce and retail', 'E-commerce y retail' ),
		array( 'SaaS and software', 'SaaS y software' ),
		array( 'Professional services (legal, accounting, consulting)', 'Servicios profesionales (legal, contable, consultoría)' ),
		array( 'Health and wellness', 'Salud y bienestar' ),
		array( 'Education and training', 'Educación y formación' ),
		array( 'Tourism, hotels and restaurants', 'Turismo, hoteles y restaurantes' ),
		array( 'Real estate and construction', 'Inmobiliaria y construcción' ),
		array( 'Finance and insurance', 'Finanzas y seguros' ),
		array( 'Manufacturing and industry', 'Industria y manufactura' ),
		array( 'Marketing and agencies', 'Marketing y agencias' ),
	);
}

/**
 * URL del webhook: constante FLMM_REPORT_WEBHOOK, ajuste del theme o el de n8n por defecto.
 *
 * @return string
 */
function flmm_report_webhook_url() {
	if ( defined( 'FLMM_REPORT_WEBHOOK' ) && FLMM_REPORT_WEBHOOK ) {
		return (string) FLMM_REPORT_WEBHOOK;
	}
	$url = (string) flmm_option( 'report_webhook' );
	return $url ? $url : FLMM_REPORT_WEBHOOK_DEFAULT;
}

/**
 * Textos del formulario en el idioma dado.
 *
 * @param string $lang 'en' o 'es'.
 * @return array
 */
function flmm_report_texts( $lang ) {
	$es = 'es' === $lang;
	return array(
		'required' => $es ? '(Obligatorio)' : '(Required)',
		'consent'  => $es ? 'Acepto recibir el reporte por email' : 'I agree to receive the report by email',
		'submit'   => $es ? 'Quiero mi reporte' : 'Get my report',
		'sending'  => $es ? 'Enviando…' : 'Sending…',
		'note'     => $es ? 'Recibe tu reporte gratis en menos de 6 horas' : 'Get your free report in less than 6 hours',
		'success'  => $es
			? 'Listo, estamos analizando tu marca en ChatGPT, Gemini y Claude. Te llega a tu email en menos de 6 horas.'
			: 'Done, we are analyzing your brand in ChatGPT, Gemini and Claude. It will reach your inbox in less than 6 hours.',
		'missing'  => $es ? 'Revisa estos campos:' : 'Please check these fields:',
		'choose'   => $es ? 'Selecciona una opción' : 'Choose an option',
		'other'    => $es ? 'Otro' : 'Other',
		'other_ph' => $es ? 'Escribe tu rubro' : 'Type your industry',
		'error'    => $es
			? 'No pudimos enviar tu solicitud. Intenta de nuevo en unos minutos o escríbenos a '
			: 'We could not send your request. Please try again in a few minutes or email us at ',
	);
}

/**
 * Formulario HTML (lo completa assets/js/ai-report.js; sin JavaScript envía igual al endpoint).
 *
 * @param string $lang 'en' o 'es'.
 * @return string
 */
function flmm_report_form_html( $lang ) {
	$t      = flmm_report_texts( $lang );
	$fields = '';
	foreach ( flmm_report_fields() as $name => $f ) {
		$label   = 'es' === $lang ? $f[2] : $f[1];
		if ( 'select' === $f[0] ) {
			$options = '<option value="">' . esc_html( $t['choose'] ) . '</option>';
			foreach ( flmm_report_industries() as $opt ) {
				$value    = 'es' === $lang ? $opt[1] : $opt[0];
				$options .= '<option value="' . esc_attr( $value ) . '">' . esc_html( $value ) . '</option>';
			}
			$options .= '<option value="__otro">' . esc_html( $t['other'] ) . '</option>';
			$fields  .= sprintf(
				'<label class="flmm-report__field" data-field="%1$s"><span>%2$s</span><select name="%1$s">%3$s</select>'
				. '<input class="flmm-report__other" name="%1$s_otro" type="text" maxlength="150" placeholder="%4$s" aria-label="%4$s" hidden></label>',
				esc_attr( $name ),
				esc_html( $label ),
				$options,
				esc_attr( $t['other_ph'] )
			);
			continue;
		}
		$req     = $f[3] ? ' required aria-required="true"' : '';
		$fields .= sprintf(
			'<label class="flmm-report__field" data-field="%1$s"><span>%2$s%3$s</span><input name="%1$s" type="%4$s" autocomplete="%5$s"%6$s%7$s maxlength="300"></label>',
			esc_attr( $name ),
			esc_html( $label ),
			$f[3] ? ' <em class="flmm-report__req">' . esc_html( $t['required'] ) . '</em>' : '',
			esc_attr( $f[0] ),
			esc_attr( $f[4] ),
			$req,
			'sitio_web' === $name ? ' inputmode="url" placeholder="https://"' : ''
		);
	}
	return sprintf(
		'<form class="flmm-report__formgrid" method="post" action="%1$s" data-flmm-report novalidate>%2$s'
		. '<label class="flmm-report__consent flmm-report__full" data-field="consentimiento"><input type="checkbox" name="consentimiento" value="true" required aria-required="true"><span>%3$s <em class="flmm-report__req">%4$s</em></span></label>'
		. '<input type="hidden" name="idioma" value="%5$s">'
		. '<div class="flmm-report__hp" aria-hidden="true"><label>Leave this field empty<input type="text" name="hp" value="" tabindex="-1" autocomplete="off"></label></div>'
		. '<div class="flmm-report__actions flmm-report__full"><button type="submit" class="flmm-btn flmm-btn--primary" data-sending="%6$s">%7$s <span class="flmm-arr">→</span></button><span class="flmm-report__note">%8$s</span></div>'
		. '<p class="flmm-report__msg flmm-report__full" role="status" aria-live="polite" data-success="%9$s" data-missing="%10$s" data-error="%11$s"></p>'
		. '</form>',
		esc_url( rest_url( 'flmm/v1/ai-report' ) ),
		$fields,
		esc_html( $t['consent'] ),
		esc_html( $t['required'] ),
		esc_attr( 'es' === $lang ? 'es' : 'en' ),
		esc_attr( $t['sending'] ),
		esc_html( $t['submit'] ),
		esc_html( $t['note'] ),
		esc_attr( $t['success'] ),
		esc_attr( $t['missing'] ),
		esc_attr( $t['error'] . flmm_option( 'email' ) . '.' )
	);
}

/**
 * Registra el endpoint del formulario.
 */
function flmm_report_routes() {
	register_rest_route(
		'flmm/v1',
		'/ai-report',
		array(
			'methods'             => 'POST',
			'callback'            => 'flmm_report_submit',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'flmm_report_routes' );

/**
 * Normaliza los datos recibidos con los nombres que espera n8n.
 *
 * @param array $in Datos.
 * @return array
 */
function flmm_report_clean( $in ) {
	$text = static function ( $key, $max = 300 ) use ( $in ) {
		return isset( $in[ $key ] ) && is_scalar( $in[ $key ] ) ? mb_substr( sanitize_text_field( (string) $in[ $key ] ), 0, $max ) : '';
	};
	$consent = isset( $in['consentimiento'] ) ? $in['consentimiento'] : false;
	$consent = true === $consent || in_array( strtolower( trim( (string) $consent ) ), array( 'true', '1', 'on', 'yes', 'si', 'sí' ), true );
	return array(
		'nombre'         => $text( 'nombre', 120 ),
		'email'          => sanitize_email( $text( 'email', 200 ) ),
		'sitio_web'      => $text( 'sitio_web' ),
		'rubro'          => '__otro' === $text( 'rubro', 150 ) ? $text( 'rubro_otro', 150 ) : $text( 'rubro', 150 ),
		'competidor_1'   => $text( 'competidor_1' ),
		'competidor_2'   => $text( 'competidor_2' ),
		'idioma'         => 'en' === $text( 'idioma', 5 ) ? 'en' : 'es',
		'consentimiento' => $consent,
		'hp'             => $text( 'hp' ),
	);
}

/**
 * Aviso por email a la casilla de los ajustes.
 *
 * @param array  $d    Datos.
 * @param string $note Nota opcional (por ejemplo, si el webhook falló).
 */
function flmm_report_notify( $d, $note = '' ) {
	$lines = array(
		'Nombre: ' . $d['nombre'],
		'Email: ' . $d['email'],
		'Sitio web: ' . $d['sitio_web'],
		'Rubro: ' . ( $d['rubro'] ? $d['rubro'] : '-' ),
		'Competidor 1: ' . ( $d['competidor_1'] ? $d['competidor_1'] : '-' ),
		'Competidor 2: ' . ( $d['competidor_2'] ? $d['competidor_2'] : '-' ),
		'Idioma: ' . $d['idioma'],
		'Consentimiento: ' . ( $d['consentimiento'] ? 'sí' : 'no' ),
		'Fecha: ' . wp_date( 'Y-m-d H:i T' ),
	);
	if ( $note ) {
		array_unshift( $lines, $note, '' );
	}
	wp_mail(
		flmm_option( 'email' ),
		sprintf( 'Reporte de visibilidad en IA (%s): %s', strtoupper( $d['idioma'] ), $d['nombre'] ),
		implode( "\n", $lines ),
		array( 'Reply-To: ' . $d['nombre'] . ' <' . $d['email'] . '>' )
	);
}

/**
 * Recibe el formulario, lo manda a n8n y devuelve la respuesta del webhook.
 *
 * @param WP_REST_Request $request Petición.
 * @return WP_REST_Response
 */
function flmm_report_submit( $request ) {
	$params = $request->get_json_params();
	$d      = flmm_report_clean( is_array( $params ) && $params ? $params : $request->get_body_params() );

	// Antispam: el campo oculto lleno se responde como enviado, sin reenviar ni avisar.
	if ( '' !== $d['hp'] ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}

	// Límite simple por IP: 6 envíos por hora.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'flmm_report_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 6 ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'rate_limit' ), 429 );
	}
	set_transient( $key, $hit + 1, HOUR_IN_SECONDS );

	$missing = array();
	if ( '' === $d['nombre'] ) {
		$missing[] = 'nombre';
	}
	if ( ! is_email( $d['email'] ) ) {
		$missing[] = 'email';
	}
	if ( '' === $d['sitio_web'] ) {
		$missing[] = 'sitio_web';
	}
	if ( ! $d['consentimiento'] ) {
		$missing[] = 'consentimiento';
	}
	if ( $missing ) {
		return new WP_REST_Response( array( 'ok' => false, 'errores' => $missing ), 400 );
	}

	// n8n descarta los user agents de bots: se reenvía el del navegador del visitante.
	$agent    = $request->get_header( 'user_agent' );
	$response = wp_remote_post(
		flmm_report_webhook_url(),
		array(
			'timeout'    => 20,
			'user-agent' => $agent ? $agent : 'Mozilla/5.0 (FLMM website form)',
			'headers'    => array( 'Content-Type' => 'application/json; charset=utf-8', 'Accept' => 'application/json' ),
			'body'       => wp_json_encode( $d, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
		)
	);
	$code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
	$body = is_wp_error( $response ) ? null : json_decode( (string) wp_remote_retrieve_body( $response ), true );

	if ( 200 === $code ) {
		flmm_report_notify( $d );
		return new WP_REST_Response( is_array( $body ) ? $body : array( 'ok' => true ), 200 );
	}
	if ( 400 === $code ) {
		$errors = is_array( $body ) && ! empty( $body['errores'] ) ? array_values( (array) $body['errores'] ) : array();
		return new WP_REST_Response( array( 'ok' => false, 'errores' => $errors ), 400 );
	}
	// El webhook no respondió bien: el aviso por email guarda el lead para no perderlo.
	$why = is_wp_error( $response ) ? $response->get_error_message() : 'HTTP ' . $code;
	flmm_report_notify( $d, 'Atención: el webhook de n8n no respondió bien (' . $why . '). El visitante vio un mensaje de error.' );
	return new WP_REST_Response( array( 'ok' => false, 'error' => 'webhook', 'status' => $code ), 502 );
}

/**
 * Script del formulario (solo en páginas que lo tienen).
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 * @return string
 */
function flmm_report_enqueue( $html, $block ) {
	if ( 'flmm/ai-report' === $block['blockName'] ) {
		wp_enqueue_script( 'flmm-ai-report', FLMM_URI . '/assets/js/ai-report.js', array(), FLMM_VERSION, true );
	}
	return $html;
}
add_filter( 'render_block', 'flmm_report_enqueue', 10, 2 );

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
