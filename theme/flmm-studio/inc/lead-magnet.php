<?php
/**
 * Descargables con formulario (lead magnets), como el informe "Tendencias de marketing 2027".
 *
 * - Cada descargable se define en flmm_lead_magnets() (textos EN/ES, PDF y portada).
 * - El bloque dinámico flmm/lead-magnet muestra el formulario: en la landing del informe y,
 *   como tarjeta, al final de los artículos listados en flmm_lead_magnet_posts().
 * - El formulario envía a /wp-json/flmm/v1/lead-magnet. El endpoint reenvía el lead al webhook
 *   de n8n (guarda en Supabase, manda el link por email y avisa por Telegram) y devuelve la URL
 *   del PDF para que la descarga empiece al instante. Si n8n falla, avisa por email a hello@
 *   para no perder el lead y la persona igual descarga.
 *
 * @package flmm-studio
 */

defined( 'ABSPATH' ) || exit;

/**
 * Webhook de n8n para los descargables.
 */
const FLMM_LEAD_WEBHOOK_DEFAULT = 'https://flmarketingmanagement.app.n8n.cloud/webhook/flmm-descarga-lead';

/**
 * Descargables: clave => datos.
 *
 * pdf:   archivo en inc/migrate/media por idioma (lo sube la migración).
 * cover: clave de imagen por idioma (inc/migrate/media/<clave>-illustration.webp).
 * page:  slug EN de la landing (el ES está en flmm_mig_es_slugs()).
 */
function flmm_lead_magnets() {
	return array(
		'trends-2027' => array(
			'page'    => 'marketing-trends-2027',
			'pdf'     => array( 'en' => 'flmm-marketing-trends-2027-en-v2.pdf', 'es' => 'flmm-tendencias-marketing-2027-es-v2.pdf' ),
			'cover'   => array( 'en' => 'trends-2027-cover-v2', 'es' => 'tendencias-2027-cover-v2' ),
			'title'   => array( 'en' => 'Marketing Trends 2027', 'es' => 'Tendencias de marketing 2027' ),
			'kicker'  => array( 'en' => 'Free report', 'es' => 'Informe gratis' ),
			'summary' => array(
				'en' => 'Forecasts and changes coming in 2027 for ad budgets, AI search, ads inside AI assistants, retail media, connected TV and measurement, with what we would do about each one.',
				'es' => 'Pronósticos y cambios que llegan en 2027 en presupuestos publicitarios, búsqueda con IA, anuncios dentro de asistentes de IA, retail media, TV conectada y medición, con lo que haríamos en cada caso.',
			),
			'button'  => array( 'en' => 'Download the report', 'es' => 'Descargar el informe' ),
			'landing' => array(
				'h1'       => array( 'en' => 'Marketing Trends 2027: free report', 'es' => 'Tendencias de marketing 2027: informe gratis' ),
				'lead'     => array(
					'en' => '<strong>Marketing Trends 2027</strong> is a free report by FL Marketing Management with the forecasts and changes that will shape marketing in 2027: ad budgets, AI search, ads inside ChatGPT and AI Mode, retail media, connected TV and measurement. Every figure has a source, and each topic ends with what we would do.',
					'es' => '<strong>Tendencias de marketing 2027</strong> es un informe gratis de FL Marketing Management con los pronósticos y cambios que marcarán el marketing en 2027: presupuestos, búsqueda con IA, anuncios en ChatGPT y AI Mode, retail media, TV conectada y medición. Cada cifra tiene su fuente y cada tema termina con lo que haríamos.',
				),
				'inside_h' => array( 'en' => 'What is inside the Marketing Trends 2027 report', 'es' => 'Qué incluye el informe Tendencias de marketing 2027' ),
				'inside'   => array(
					'en' => array(
						'Ad spend forecasts for 2027, globally and in the US, by channel.',
						'How AI summaries change organic clicks and what to do about it.',
						'Ads inside ChatGPT and Google AI Mode: where they stand and how to test them.',
						'Retail media, connected TV and social: where the growth is.',
						'Measurement and privacy changes that take effect in 2027.',
						'A 2027 calendar and a 10-point checklist for January.',
					),
					'es' => array(
						'Pronósticos de inversión publicitaria 2027, global y en EE. UU., por canal.',
						'Cómo cambian los clics orgánicos con los resúmenes de IA y qué hacer.',
						'Anuncios en ChatGPT y en AI Mode de Google: en qué están y cómo probarlos.',
						'Retail media, TV conectada y redes: dónde está el crecimiento.',
						'Cambios de medición y privacidad que entran en vigor en 2027.',
						'Un calendario 2027 y un checklist de 10 puntos para enero.',
					),
				),
			),
		),
	);
}

/**
 * Artículos donde se muestra la tarjeta de descarga: slug del post (EN o ES) => clave del descargable.
 * Agregar aquí los posts que indique Alejandro.
 */
function flmm_lead_magnet_posts() {
	return apply_filters( 'flmm_lead_magnet_posts', array() );
}

/**
 * URL del webhook: constante FLMM_LEAD_WEBHOOK o el de n8n por defecto.
 *
 * @return string
 */
function flmm_lead_webhook_url() {
	if ( defined( 'FLMM_LEAD_WEBHOOK' ) && FLMM_LEAD_WEBHOOK ) {
		return (string) FLMM_LEAD_WEBHOOK;
	}
	return FLMM_LEAD_WEBHOOK_DEFAULT;
}

/**
 * URL del PDF de un descargable en un idioma (adjunto subido por la migración).
 *
 * @param string $key  Clave.
 * @param string $lang Idioma.
 * @return string
 */
function flmm_lead_pdf_url( $key, $lang ) {
	$files = (array) get_option( 'flmm_lead_files', array() );
	$id    = isset( $files[ $key ][ $lang ] ) ? (int) $files[ $key ][ $lang ] : 0;
	if ( ! $id && isset( $files[ $key ]['en'] ) ) {
		$id = (int) $files[ $key ]['en'];
	}
	return $id ? (string) wp_get_attachment_url( $id ) : '';
}

/**
 * Opciones del tamaño de empresa: valor => array( EN, ES ).
 */
function flmm_lead_sizes() {
	return array(
		'1-10'     => array( '1 to 10 people', '1 a 10 personas' ),
		'11-50'    => array( '11 to 50 people', '11 a 50 personas' ),
		'51-200'   => array( '51 to 200 people', '51 a 200 personas' ),
		'201-1000' => array( '201 to 1,000 people', '201 a 1.000 personas' ),
		'1000+'    => array( 'More than 1,000 people', 'Más de 1.000 personas' ),
	);
}

/**
 * Países: código => array( EN, ES ). El último es "Otro".
 */
function flmm_lead_countries() {
	return array(
		'US' => array( 'United States', 'Estados Unidos' ),
		'MX' => array( 'Mexico', 'México' ),
		'CL' => array( 'Chile', 'Chile' ),
		'CO' => array( 'Colombia', 'Colombia' ),
		'AR' => array( 'Argentina', 'Argentina' ),
		'PE' => array( 'Peru', 'Perú' ),
		'CR' => array( 'Costa Rica', 'Costa Rica' ),
		'VE' => array( 'Venezuela', 'Venezuela' ),
		'ES' => array( 'Spain', 'España' ),
		'OT' => array( 'Other', 'Otro' ),
	);
}

/**
 * Textos del formulario.
 *
 * @param string $lang Idioma.
 * @return array
 */
function flmm_lead_texts( $lang ) {
	$es = 'es' === $lang;
	return array(
		'email'    => $es ? 'Email de trabajo' : 'Work email',
		'first'    => $es ? 'Nombre' : 'First name',
		'last'     => $es ? 'Apellido' : 'Last name',
		'company'  => $es ? 'Empresa' : 'Company',
		'size'     => $es ? 'Tamaño de la empresa' : 'Company size',
		'title'    => $es ? 'Cargo' : 'Job title',
		'country'  => $es ? 'País' : 'Country',
		'choose'   => $es ? 'Selecciona…' : 'Select…',
		'ph_email' => $es ? 'tu@empresa.com' : 'you@company.com',
		'ph_comp'  => $es ? '¿Dónde trabajas?' : 'Where do you work?',
		'ph_title' => $es ? '¿Cuál es tu cargo?' : 'What is your job title?',
		'consent'  => $es
			? 'Acepto recibir el informe y novedades de FL Marketing Management por email. Puedo darme de baja cuando quiera.'
			: 'I agree to receive the report and updates from FL Marketing Management by email. I can unsubscribe at any time.',
		'privacy'  => $es ? 'Política de privacidad' : 'Privacy policy',
		'consent_short' => $es ? 'Consentimiento' : 'Consent',
		'sending'  => $es ? 'Preparando tu descarga…' : 'Preparing your download…',
		'success'  => $es ? 'Listo. Tu descarga empezó y también te enviamos el link por email.' : 'Done. Your download has started and we also emailed you the link.',
		'again'    => $es ? 'Descargar de nuevo' : 'Download again',
		'missing'  => $es ? 'Revisa estos campos:' : 'Please check these fields:',
		'error'    => $es ? 'No pudimos procesar tu solicitud. Intenta de nuevo en unos minutos.' : 'We could not process your request. Please try again in a few minutes.',
	);
}

/**
 * HTML del formulario.
 *
 * @param string $key    Clave del descargable.
 * @param string $lang   Idioma.
 * @param string $layout 'form' (landing) o 'card' (dentro de un artículo).
 * @return string
 */
function flmm_lead_form( $key, $lang, $layout = 'form' ) {
	$magnets = flmm_lead_magnets();
	if ( empty( $magnets[ $key ] ) ) {
		return '';
	}
	$m   = $magnets[ $key ];
	$t   = flmm_lead_texts( $lang );
	$es  = 'es' === $lang;
	$uid = 'flmm-lead-' . wp_unique_id();

	$field = static function ( $name, $label, $type, $extra = '' ) use ( $uid ) {
		return '<p class="flmm-lead__field"><label for="' . esc_attr( $uid . '-' . $name ) . '">' . esc_html( $label ) . '</label>'
			. '<input id="' . esc_attr( $uid . '-' . $name ) . '" name="' . esc_attr( $name ) . '" type="' . esc_attr( $type ) . '" required ' . $extra . '></p>';
	};
	$select = static function ( $name, $label, $options, $selected = '' ) use ( $uid, $t, $es ) {
		$html = '<option value="">' . esc_html( $t['choose'] ) . '</option>';
		foreach ( $options as $value => $labels ) {
			$html .= '<option value="' . esc_attr( $value ) . '"' . selected( $selected, $value, false ) . '>' . esc_html( $es ? $labels[1] : $labels[0] ) . '</option>';
		}
		return '<p class="flmm-lead__field"><label for="' . esc_attr( $uid . '-' . $name ) . '">' . esc_html( $label ) . '</label>'
			. '<select id="' . esc_attr( $uid . '-' . $name ) . '" name="' . esc_attr( $name ) . '" required>' . $html . '</select></p>';
	};

	$privacy = home_url( $es ? '/es/politica-de-privacidad/' : '/privacy-policy/' );

	$form = '<form class="flmm-lead__form" data-lead-form novalidate method="post" action="' . esc_url( rest_url( 'flmm/v1/lead-magnet' ) ) . '"'
		. ' data-sending="' . esc_attr( $t['sending'] ) . '" data-success="' . esc_attr( $t['success'] ) . '" data-again="' . esc_attr( $t['again'] ) . '"'
		. ' data-missing="' . esc_attr( $t['missing'] ) . '" data-consent="' . esc_attr( $t['consent_short'] ) . '" data-error="' . esc_attr( $t['error'] ) . '">'
		. '<div class="flmm-lead__grid">'
		. $field( 'email', $t['email'], 'email', 'autocomplete="email" placeholder="' . esc_attr( $t['ph_email'] ) . '"' )
		. $field( 'nombre', $t['first'], 'text', 'autocomplete="given-name"' )
		. $field( 'apellido', $t['last'], 'text', 'autocomplete="family-name"' )
		. $field( 'empresa', $t['company'], 'text', 'autocomplete="organization" placeholder="' . esc_attr( $t['ph_comp'] ) . '"' )
		. $select( 'tamano', $t['size'], flmm_lead_sizes() )
		. $field( 'cargo', $t['title'], 'text', 'autocomplete="organization-title" placeholder="' . esc_attr( $t['ph_title'] ) . '"' )
		. $select( 'pais', $t['country'], flmm_lead_countries(), $es ? '' : 'US' )
		. '</div>'
		. '<p class="flmm-lead__consent"><label><input type="checkbox" name="consentimiento" value="1" required> <span>' . esc_html( $t['consent'] ) . ' <a href="' . esc_url( $privacy ) . '" target="_blank" rel="noopener">' . esc_html( $t['privacy'] ) . '</a>.</span></label></p>'
		. '<p class="flmm-lead__hp" aria-hidden="true"><label>Website<input type="text" name="hp" tabindex="-1" autocomplete="off"></label></p>'
		. '<input type="hidden" name="recurso" value="' . esc_attr( $key ) . '">'
		. '<input type="hidden" name="idioma" value="' . esc_attr( $lang ) . '">'
		. '<p class="flmm-lead__actions"><button type="submit" class="flmm-btn flmm-btn--primary flmm-lead__submit">' . esc_html( $m['button'][ $lang ] ) . ' <span class="flmm-arr">→</span></button></p>'
		. '<p class="flmm-lead__status" role="status" aria-live="polite"></p>'
		. '</form>';

	if ( 'card' !== $layout ) {
		return '<div class="flmm-lead flmm-lead--form" id="download">' . $form . '</div>';
	}

	$files = (array) get_option( 'flmm_lead_files', array() );
	$cover = isset( $files[ $key ]['cover'][ $lang ] ) ? (int) $files[ $key ]['cover'][ $lang ] : 0;
	$img   = $cover ? wp_get_attachment_image( $cover, 'medium', false, array( 'class' => 'flmm-lead__cover', 'loading' => 'lazy' ) ) : '';
	return '<aside class="flmm-lead flmm-lead--card" id="download" aria-labelledby="' . esc_attr( $uid ) . '-title">'
		. '<div class="flmm-lead__intro">'
		. ( $img ? '<div class="flmm-lead__media">' . $img . '</div>' : '' )
		. '<div><p class="flmm-lead__kicker">' . esc_html( $m['kicker'][ $lang ] ) . '</p>'
		. '<p class="flmm-lead__title" id="' . esc_attr( $uid ) . '-title">' . esc_html( $m['title'][ $lang ] ) . '</p>'
		. '<p class="flmm-lead__summary">' . esc_html( $m['summary'][ $lang ] ) . '</p></div>'
		. '</div>'
		. $form
		. '</aside>';
}

/**
 * Rutas REST.
 */
function flmm_lead_routes() {
	register_rest_route(
		'flmm/v1',
		'/lead-magnet',
		array(
			'methods'             => 'POST',
			'callback'            => 'flmm_lead_submit',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'flmm_lead_routes' );

/**
 * Normaliza los datos recibidos.
 *
 * @param array $in Datos.
 * @return array
 */
function flmm_lead_clean( $in ) {
	$text    = static function ( $k, $max = 150 ) use ( $in ) {
		return isset( $in[ $k ] ) && is_scalar( $in[ $k ] ) ? mb_substr( sanitize_text_field( (string) $in[ $k ] ), 0, $max ) : '';
	};
	$consent = isset( $in['consentimiento'] ) ? $in['consentimiento'] : false;
	$consent = true === $consent || in_array( strtolower( trim( (string) $consent ) ), array( 'true', '1', 'on', 'yes', 'si', 'sí' ), true );
	$tamano  = $text( 'tamano', 20 );
	$pais    = strtoupper( $text( 'pais', 2 ) );
	return array(
		'email'          => sanitize_email( $text( 'email', 200 ) ),
		'nombre'         => $text( 'nombre', 80 ),
		'apellido'       => $text( 'apellido', 80 ),
		'empresa'        => $text( 'empresa', 150 ),
		'tamano'         => isset( flmm_lead_sizes()[ $tamano ] ) ? $tamano : '',
		'cargo'          => $text( 'cargo', 150 ),
		'pais'           => isset( flmm_lead_countries()[ $pais ] ) ? $pais : '',
		'recurso'        => $text( 'recurso', 40 ),
		'idioma'         => 'es' === $text( 'idioma', 5 ) ? 'es' : 'en',
		'origen'         => esc_url_raw( $text( 'origen', 300 ) ),
		'consentimiento' => $consent,
		'hp'             => $text( 'hp' ),
	);
}

/**
 * Aviso por email a hello@ cuando n8n no responde (para no perder el lead).
 *
 * @param array  $d   Datos.
 * @param string $why Motivo.
 */
function flmm_lead_notify( $d, $why ) {
	$lines = array( 'Atención: el webhook de n8n no respondió bien (' . $why . '). La persona igual pudo descargar.', '' );
	foreach ( array( 'email', 'nombre', 'apellido', 'empresa', 'tamano', 'cargo', 'pais', 'recurso', 'idioma', 'origen' ) as $k ) {
		$lines[] = ucfirst( $k ) . ': ' . ( '' !== $d[ $k ] ? $d[ $k ] : '-' );
	}
	$lines[] = 'Consentimiento: ' . ( $d['consentimiento'] ? 'sí' : 'no' );
	$lines[] = 'Fecha: ' . wp_date( 'Y-m-d H:i T' );
	wp_mail( flmm_option( 'email' ), sprintf( 'Descarga %s (%s): %s', $d['recurso'], strtoupper( $d['idioma'] ), $d['email'] ), implode( "\n", $lines ) );
}

/**
 * Recibe el formulario, lo manda a n8n y devuelve la URL del PDF.
 *
 * @param WP_REST_Request $request Petición.
 * @return WP_REST_Response
 */
function flmm_lead_submit( $request ) {
	$params = $request->get_json_params();
	$d      = flmm_lead_clean( is_array( $params ) && $params ? $params : $request->get_body_params() );

	if ( '' !== $d['hp'] ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}
	$magnets = flmm_lead_magnets();
	if ( empty( $magnets[ $d['recurso'] ] ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'errores' => array( 'recurso' ) ), 400 );
	}

	// Límite simple por IP: 8 envíos por hora.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'flmm_lead_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 8 ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'rate_limit' ), 429 );
	}
	set_transient( $key, $hit + 1, HOUR_IN_SECONDS );

	$missing = array();
	foreach ( array( 'nombre', 'apellido', 'empresa', 'tamano', 'cargo', 'pais' ) as $k ) {
		if ( '' === $d[ $k ] ) {
			$missing[] = $k;
		}
	}
	if ( ! is_email( $d['email'] ) ) {
		$missing[] = 'email';
	}
	if ( ! $d['consentimiento'] ) {
		$missing[] = 'consentimiento';
	}
	if ( $missing ) {
		return new WP_REST_Response( array( 'ok' => false, 'errores' => $missing ), 400 );
	}

	$pdf = flmm_lead_pdf_url( $d['recurso'], $d['idioma'] );
	if ( ! $pdf ) {
		return new WP_REST_Response( array( 'ok' => false, 'error' => 'file' ), 503 );
	}
	$m       = $magnets[ $d['recurso'] ];
	$payload = $d + array(
		'titulo'    => $m['title'][ $d['idioma'] ],
		'descarga'  => $pdf,
		'pais_txt'  => $d['pais'] ? flmm_lead_countries()[ $d['pais'] ][ 'es' === $d['idioma'] ? 1 : 0 ] : '',
		'fecha'     => gmdate( 'c' ),
	);
	unset( $payload['hp'] );

	$agent    = $request->get_header( 'user_agent' );
	$response = wp_remote_post(
		flmm_lead_webhook_url(),
		array(
			'timeout'    => 15,
			'user-agent' => $agent ? $agent : 'Mozilla/5.0 (FLMM website form)',
			'headers'    => array( 'Content-Type' => 'application/json; charset=utf-8', 'Accept' => 'application/json' ),
			'body'       => wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ),
		)
	);
	$code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
	if ( 200 !== $code ) {
		flmm_lead_notify( $d, is_wp_error( $response ) ? $response->get_error_message() : 'HTTP ' . $code );
	}
	// La descarga no depende de n8n: si falló, el lead quedó en el email de aviso.
	return new WP_REST_Response( array( 'ok' => true, 'url' => $pdf ), 200 );
}

/**
 * Script y tarjeta de descarga.
 *
 * - Encola el JS donde haya un bloque flmm/lead-magnet.
 * - En los artículos de flmm_lead_magnet_posts(), agrega la tarjeta después del contenido.
 *
 * @param string $html  HTML del bloque.
 * @param array  $block Bloque.
 * @return string
 */
function flmm_lead_render_block( $html, $block ) {
	if ( 'flmm/lead-magnet' === $block['blockName'] ) {
		flmm_lead_enqueue();
		return $html;
	}
	if ( 'core/post-content' !== $block['blockName'] || ! is_singular( 'post' ) ) {
		return $html;
	}
	$post = get_queried_object();
	$map  = flmm_lead_magnet_posts();
	if ( ! $post || empty( $map[ $post->post_name ] ) ) {
		return $html;
	}
	flmm_lead_enqueue();
	return $html . flmm_lead_form( $map[ $post->post_name ], flmm_lang(), 'card' );
}
add_filter( 'render_block', 'flmm_lead_render_block', 10, 2 );

/**
 * Encola el JS del formulario.
 */
function flmm_lead_enqueue() {
	wp_enqueue_script( 'flmm-lead-magnet', FLMM_URI . '/assets/js/lead-magnet.js', array(), FLMM_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
}
