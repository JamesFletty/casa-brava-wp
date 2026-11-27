<?php
/**
 * Menu board grouped by course with a course + dietary filter.
 *
 * Progressive enhancement: the filter is a real GET form. Without JS it
 * submits to the menu archive, which filters server-side (see
 * casabrava_menu_query). With JS, menu-filter.js filters in place.
 *
 * Expects $args['posts'] (WP_Post[]).
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

$casabrava_posts = $args['posts'] ?? array();
wp_enqueue_script( 'casabrava-menu-filter' );

$casabrava_courses = get_terms(
	array(
		'taxonomy'   => 'cb_course',
		'hide_empty' => true,
		'orderby'    => 'term_id',
	)
);
$casabrava_courses = is_array( $casabrava_courses ) ? $casabrava_courses : array();
$casabrava_groups  = array();
foreach ( $casabrava_posts as $casabrava_p ) {
	foreach ( casabrava_term_slugs( $casabrava_p->ID, 'cb_course' ) ?: array( 'other' ) as $casabrava_slug ) {
		$casabrava_groups[ $casabrava_slug ][] = $casabrava_p;
	}
}
$casabrava_diet       = casabrava_current_diet();
$casabrava_course_now = sanitize_key( (string) get_query_var( 'cb_course' ) );
?>
<div class="cb-board" data-cb-menu<?php echo ( $casabrava_diet || $casabrava_course_now ) ? ' data-server-filtered' : ''; ?>>
	<form class="cb-filter" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'cb_dish' ) ); ?>" data-cb-filter>
		<fieldset class="cb-filter__group">
			<legend class="cb-filter__legend"><?php esc_html_e( 'Course', 'casa-brava' ); ?></legend>
			<label class="cb-chip"><input type="radio" name="cb_course" value=""<?php checked( '', $casabrava_course_now ); ?>><span><?php esc_html_e( 'Everything', 'casa-brava' ); ?></span></label>
			<?php foreach ( $casabrava_courses as $casabrava_term ) : ?>
				<label class="cb-chip"><input type="radio" name="cb_course" value="<?php echo esc_attr( $casabrava_term->slug ); ?>"<?php checked( $casabrava_term->slug, $casabrava_course_now ); ?>><span><?php echo esc_html( $casabrava_term->name ); ?></span></label>
			<?php endforeach; ?>
		</fieldset>
		<fieldset class="cb-filter__group">
			<legend class="cb-filter__legend"><?php esc_html_e( 'Eating', 'casa-brava' ); ?></legend>
			<label class="cb-chip cb-chip--olive"><input type="radio" name="diet" value=""<?php checked( '', $casabrava_diet ); ?>><span><?php esc_html_e( 'Anything', 'casa-brava' ); ?></span></label>
			<?php foreach ( casabrava_filter_terms() as $casabrava_term ) : ?>
				<label class="cb-chip cb-chip--olive"><input type="radio" name="diet" value="<?php echo esc_attr( $casabrava_term->slug ); ?>"<?php checked( $casabrava_term->slug, $casabrava_diet ); ?>><span><?php echo esc_html( $casabrava_term->name ); ?></span></label>
			<?php endforeach; ?>
		</fieldset>
		<button class="cb-btn cb-btn--ink cb-filter__submit" type="submit"><?php esc_html_e( 'Show dishes', 'casa-brava' ); ?></button>
		<p class="cb-filter__status" role="status" aria-live="polite" data-cb-status></p>
	</form>

	<div class="cb-board__courses">
		<?php foreach ( $casabrava_courses as $casabrava_term ) : ?>
			<?php
			if ( empty( $casabrava_groups[ $casabrava_term->slug ] ) ) {
				continue;
			}
			?>
			<section class="cb-course" data-course-group="<?php echo esc_attr( $casabrava_term->slug ); ?>" aria-labelledby="cb-course-<?php echo esc_attr( $casabrava_term->slug ); ?>">
				<h3 class="cb-course__title" id="cb-course-<?php echo esc_attr( $casabrava_term->slug ); ?>"><?php echo esc_html( $casabrava_term->name ); ?></h3>
				<?php if ( $casabrava_term->description ?? '' ) : ?>
					<p class="cb-course__note"><?php echo esc_html( $casabrava_term->description ); ?></p>
				<?php endif; ?>
				<ul class="cb-course__list" role="list">
					<?php
					foreach ( $casabrava_groups[ $casabrava_term->slug ] as $casabrava_p ) {
						get_template_part( 'template-parts/dish-row', null, array( 'post' => $casabrava_p ) );
					}
					?>
				</ul>
			</section>
		<?php endforeach; ?>
	</div>
	<p class="cb-board__empty" data-cb-empty<?php echo $casabrava_posts ? ' hidden' : ''; ?>><?php esc_html_e( 'Nothing on tonight’s board matches that. Try another filter, or ask us: the kitchen can usually adapt a dish.', 'casa-brava' ); ?></p>
	<p class="cb-board__key"><?php echo casabrava_diet_badge( 'vegetarian' ) . ' ' . esc_html__( 'vegetarian', 'casa-brava' ) . ' · ' . casabrava_diet_badge( 'vegan' ) . ' ' . esc_html__( 'vegan', 'casa-brava' ) . ' · ' . casabrava_diet_badge( 'gluten-free' ) . ' ' . esc_html__( 'gluten-free', 'casa-brava' ) . ' · ' . casabrava_diet_badge( 'wood-fired' ) . ' ' . esc_html__( 'from the wood fire', 'casa-brava' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
</div>
