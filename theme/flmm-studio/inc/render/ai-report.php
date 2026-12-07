<?php
/**
 * Formulario "Descubre cómo te ve ChatGPT" (reporte gratis de visibilidad en IA).
 *
 * Usa Jetpack Forms (envío por el servidor, antispam con Akismet y aviso por email).
 * Si Jetpack no está activo, muestra un botón para escribir por email.
 *
 * @package flmm-studio
 */

defined( 'ABSPATH' ) || exit;

$flmm_lang    = flmm_lang();
$flmm_jetpack = WP_Block_Type_Registry::get_instance()->is_registered( 'jetpack/contact-form' );
$flmm_note    = flmm__( 'Get your free report in less than 6 hours' );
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
		<?php if ( $flmm_jetpack ) : ?>
			<div class="flmm-form flmm-form--jetpack flmm-report__form flmm-rv">
				<?php
				echo flmm_report_add_note( do_blocks( flmm_report_form_markup( $flmm_lang ) ), $flmm_note ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo $flmm_privacy; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>
		<?php else : ?>
			<div class="flmm-form flmm-report__form flmm-rv">
				<a class="flmm-btn flmm-btn--primary" href="<?php echo esc_url( 'mailto:' . flmm_option( 'email' ) . '?subject=' . rawurlencode( flmm__( 'See how ChatGPT sees you' ) ) ); ?>"><?php flmm_e( 'Request my report' ); ?> <?php echo flmm_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<p class="flmm-report__note"><?php echo esc_html( $flmm_note ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</div>
