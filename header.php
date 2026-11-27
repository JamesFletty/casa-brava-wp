<?php
/**
 * Document head, tonight's-hours bar and site header.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

$casabrava_tonight = casabrava_tonight();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#C83E2B">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="cb-skip" href="#main"><?php esc_html_e( 'Skip to content', 'casa-brava' ); ?></a>
<div class="cb-tonight<?php echo $casabrava_tonight['closed'] ? ' is-closed' : ''; ?>">
	<p class="cb-wrap cb-tonight__inner">
		<span class="cb-tonight__dot" aria-hidden="true"></span>
		<?php if ( $casabrava_tonight['closed'] ) : ?>
			<?php echo esc_html( sprintf( /* translators: %s weekday */ __( 'Closed tonight (%s). The fire is resting.', 'casa-brava' ), $casabrava_tonight['day'] ) ); ?>
		<?php else : ?>
			<strong><?php echo esc_html( sprintf( /* translators: %s weekday */ __( 'Tonight, %s', 'casa-brava' ), $casabrava_tonight['day'] ) ); ?></strong>
			<span><?php echo esc_html( $casabrava_tonight['hours'] ); ?></span>
			<span class="cb-tonight__note"><?php esc_html_e( 'Oven lit at 3 · walk-ins at the bar', 'casa-brava' ); ?></span>
		<?php endif; ?>
	</p>
</div>
<?php get_template_part( 'template-parts/site-header' ); ?>
<main id="main" class="cb-main" tabindex="-1">
