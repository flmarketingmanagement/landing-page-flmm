<?php
/**
 * Formulario "Descubre cómo te ve ChatGPT" (reporte gratis de visibilidad en IA).
 *
 * Envía al endpoint del theme (inc/ai-visibility.php), que lo manda al webhook de n8n
 * y avisa por email. El mensaje de éxito se muestra solo si el webhook responde 200.
 *
 * @package flmm-studio
 */

defined( 'ABSPATH' ) || exit;

$flmm_lang    = flmm_lang();
$flmm_privacy = sprintf(
	'<p class="flmm-contact__privacy">%1$s <a href="%2$s">%3$s</a>.</p>',
	esc_html( flmm__( 'We use your details only to prepare and send your report. See our' ) ),
	esc_url( home_url( 'es' === $flmm_lang ? '/es/politica-de-privacidad/' : '/privacy-policy/' ) ),
	esc_html( flmm__( 'privacy policy' ) )
);
?>
<div class="flmm-report" id="report">
	<div class="flmm-report__card">
		<div class="flmm-report__intro">
			<p class="flmm-label flmm-rv"><?php flmm_e( 'Free report' ); ?></p>
			<h2 class="flmm-report__title flmm-rv"><?php flmm_e( 'See how ChatGPT sees you' ); ?></h2>
			<p class="flmm-report__text flmm-rv"><?php flmm_e( 'Tell us your brand and two competitors. We check how ChatGPT, Gemini and Claude answer about your category and send you a report with your share of voice.' ); ?></p>
		</div>
		<div class="flmm-form flmm-report__form flmm-rv">
			<?php
			echo flmm_report_form_html( $flmm_lang ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo $flmm_privacy; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	</div>
</div>
