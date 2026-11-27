<?php
/**
 * Footer.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="cb-footer">
	<div class="cb-wrap cb-footer__grid">
		<div class="cb-footer__brand">
			<?php echo casabrava_emblem( 'cb-footer__emblem' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<p><?php esc_html_e( 'A wood-fired kitchen and natural wine bar. Bread at four, fire till late.', 'casa-brava' ); ?></p>
		</div>
		<div>
			<h2 class="cb-footer__h"><?php esc_html_e( 'Find us', 'casa-brava' ); ?></h2>
			<address><?php esc_html_e( '412 Calle Ember', 'casa-brava' ); ?><br><?php esc_html_e( 'Santa Fe, NM 87501', 'casa-brava' ); ?></address>
		</div>
		<div>
			<h2 class="cb-footer__h"><?php esc_html_e( 'Say hola', 'casa-brava' ); ?></h2>
			<p><a href="tel:+15055550188">(505) 555-0188</a><br><a href="mailto:hola@casabrava.example">hola@casabrava.example</a></p>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Footer', 'casa-brava' ); ?>">
			<h2 class="cb-footer__h"><?php esc_html_e( 'Around the house', 'casa-brava' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'cb-footer__menu',
					'depth'          => 1,
					'fallback_cb'    => 'casabrava_fallback_menu',
				)
			);
			?>
		</nav>
	</div>
	<p class="cb-wrap cb-footer__base">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php esc_html_e( 'Casa Brava (demo). Please tell us about allergies; our kitchen handles gluten, nuts and shellfish.', 'casa-brava' ); ?></p>
</footer>
