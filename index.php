<?php
/**
 * Fallback: news / posts index.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="cb-section cb-page">
	<div class="cb-wrap cb-wrap--narrow">
		<h1 class="cb-section__title"><?php esc_html_e( 'From the kitchen', 'casa-brava' ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<ul class="cb-notes" role="list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li <?php post_class(); ?>><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No news yet. Come by for dinner instead.', 'casa-brava' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
