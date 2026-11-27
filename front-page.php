<?php
/**
 * Front page.
 *
 * @package CasaBrava
 */

defined( 'ABSPATH' ) || exit;

get_header();

$casabrava_menu = new WP_Query(
	array(
		'post_type'      => 'cb_dish',
		'posts_per_page' => 100,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	)
);
$casabrava_tonight = casabrava_tonight();
?>

<section class="cb-hero" aria-labelledby="cb-hero-title">
	<div class="cb-wrap cb-hero__grid">
		<div class="cb-hero__copy">
			<p class="cb-eyebrow"><?php esc_html_e( 'Wood-fired kitchen · natural wine bar', 'casa-brava' ); ?></p>
			<h1 id="cb-hero-title" class="cb-hero__title"><?php esc_html_e( 'Fire, bread', 'casa-brava' ); ?> <em><?php esc_html_e( '&', 'casa-brava' ); ?></em> <?php esc_html_e( 'wine that tastes alive.', 'casa-brava' ); ?></h1>
			<p class="cb-hero__lead"><?php esc_html_e( 'Everything here passes through one oak-fired oven: sourdough at four, vegetables in the embers, whole fish on the grate. The wine list is small, low-intervention and poured by people who visited the vineyards.', 'casa-brava' ); ?></p>
			<div class="cb-hero__actions">
				<a class="cb-btn cb-btn--red" href="#menu"><?php esc_html_e( 'See tonight’s menu', 'casa-brava' ); ?></a>
				<a class="cb-btn cb-btn--line" href="#visit"><?php echo esc_html( $casabrava_tonight['closed'] ? __( 'Opening hours', 'casa-brava' ) : sprintf( /* translators: %s hours */ __( 'Open tonight %s', 'casa-brava' ), $casabrava_tonight['hours'] ) ); ?></a>
			</div>
		</div>
		<div class="cb-hero__art">
			<div class="cb-hero__sun" aria-hidden="true"></div>
			<?php echo casabrava_emblem( 'cb-hero__emblem' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
			<?php echo casabrava_stamp( __( 'NATURAL WINE ✦ BY THE GLASS ✦ ', 'casa-brava' ), '24', 'cb-hero__stamp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<p class="cb-hero__tag"><?php esc_html_e( 'Oak · Mesquite · Piñon', 'casa-brava' ); ?></p>
		</div>
	</div>
	<ul class="cb-hero__ticker" role="list" aria-label="<?php esc_attr_e( 'Highlights', 'casa-brava' ); ?>">
		<li><?php esc_html_e( 'Bread baked at 4 pm daily', 'casa-brava' ); ?></li>
		<li><?php esc_html_e( '24 wines by the glass', 'casa-brava' ); ?></li>
		<li><?php esc_html_e( 'Whole fish on Fridays', 'casa-brava' ); ?></li>
		<li><?php esc_html_e( 'Counter seats for walk-ins', 'casa-brava' ); ?></li>
	</ul>
</section>

<section class="cb-section cb-menu-section" id="menu" aria-labelledby="cb-menu-title">
	<div class="cb-wrap">
		<header class="cb-section__head">
			<p class="cb-eyebrow"><?php esc_html_e( 'Tonight’s board', 'casa-brava' ); ?></p>
			<h2 id="cb-menu-title" class="cb-section__title"><?php esc_html_e( 'The menu', 'casa-brava' ); ?></h2>
			<p class="cb-section__intro"><?php esc_html_e( 'Written every afternoon from what the farms bring in. Order a few to share; plates arrive as the fire allows.', 'casa-brava' ); ?></p>
		</header>
		<?php get_template_part( 'template-parts/menu-board', null, array( 'posts' => $casabrava_menu->posts ) ); ?>
	</div>
</section>

<section class="cb-section cb-wine" id="wine" aria-labelledby="cb-wine-title">
	<div class="cb-wrap cb-wine__grid">
		<header class="cb-wine__head">
			<p class="cb-eyebrow"><?php esc_html_e( 'The bar', 'casa-brava' ); ?></p>
			<h2 id="cb-wine-title" class="cb-section__title"><?php esc_html_e( 'Wine with a pulse.', 'casa-brava' ); ?></h2>
			<p><?php esc_html_e( 'Organic and biodynamic growers, minimal sulphur, nothing added that you would not want to drink. Ask for a taste before you commit; that is what the bar is for.', 'casa-brava' ); ?></p>
			<?php echo casabrava_stamp( __( 'POURED ✦ NOT FILTERED ✦ ', 'casa-brava' ), '✦', 'cb-wine__stamp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</header>
		<div class="cb-wine__lists">
			<?php
			$casabrava_wines = array(
				__( 'Sparkling & pét-nat', 'casa-brava' ) => array(
					array( __( '“Brasa Rosa” pét-nat, Grenache', 'casa-brava' ), '14' ),
					array( __( 'Cider-wine hybrid, heritage apples', 'casa-brava' ), '12' ),
				),
				__( 'Orange & skin-contact', 'casa-brava' ) => array(
					array( __( 'Malvasia, 12 days on skins', 'casa-brava' ), '15' ),
					array( __( 'Rkatsiteli, amphora-aged', 'casa-brava' ), '16' ),
				),
				__( 'Light reds, served cool', 'casa-brava' ) => array(
					array( __( 'Carbonic Gamay “Chillable”', 'casa-brava' ), '13' ),
					array( __( 'Mission grape, high-desert old vines', 'casa-brava' ), '15' ),
				),
				__( 'Bigger reds, for the grill', 'casa-brava' ) => array(
					array( __( 'Tempranillo, whole-cluster', 'casa-brava' ), '16' ),
					array( __( 'Syrah & Mourvèdre field blend', 'casa-brava' ), '17' ),
				),
			);
			foreach ( $casabrava_wines as $casabrava_style => $casabrava_list ) :
				?>
				<div class="cb-wine__card" data-cb-reveal>
					<h3 class="cb-wine__style"><?php echo esc_html( $casabrava_style ); ?></h3>
					<ul role="list">
						<?php foreach ( $casabrava_list as [ $casabrava_name, $casabrava_glass ] ) : ?>
							<li><span><?php echo esc_html( $casabrava_name ); ?></span><span class="cb-dish__leader" aria-hidden="true"></span><span class="cb-wine__price"><?php echo esc_html( $casabrava_glass ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php if ( casabrava_option( 'private_enabled' ) ) : ?>
	<?php $casabrava_email = sanitize_email( (string) casabrava_option( 'private_email' ) ); ?>
	<section class="cb-private" id="private" aria-labelledby="cb-private-title">
		<div class="cb-wrap cb-private__inner">
			<div class="cb-private__seats" aria-hidden="true"><span><?php echo esc_html( (string) absint( casabrava_option( 'private_capacity' ) ) ); ?></span><?php esc_html_e( 'seats', 'casa-brava' ); ?></div>
			<div>
				<p class="cb-eyebrow"><?php esc_html_e( 'Private dining', 'casa-brava' ); ?></p>
				<h2 id="cb-private-title" class="cb-private__title"><?php echo esc_html( (string) casabrava_option( 'private_title' ) ); ?></h2>
				<p class="cb-private__text"><?php echo esc_html( (string) casabrava_option( 'private_text' ) ); ?></p>
			</div>
			<?php if ( $casabrava_email ) : ?>
				<a class="cb-btn cb-btn--cream" href="<?php echo esc_url( 'mailto:' . antispambot( $casabrava_email ) . '?subject=' . rawurlencode( __( 'Private dining enquiry', 'casa-brava' ) ) ); ?>"><?php esc_html_e( 'Plan a dinner', 'casa-brava' ); ?></a>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<section class="cb-section cb-visit" id="visit" aria-labelledby="cb-visit-title">
	<div class="cb-wrap cb-visit__grid">
		<div>
			<p class="cb-eyebrow"><?php esc_html_e( 'Visit', 'casa-brava' ); ?></p>
			<h2 id="cb-visit-title" class="cb-section__title"><?php esc_html_e( 'Pull up a chair.', 'casa-brava' ); ?></h2>
			<address class="cb-visit__address"><?php esc_html_e( '412 Calle Ember, Santa Fe, NM 87501', 'casa-brava' ); ?></address>
			<p><?php esc_html_e( 'Reservations by phone for groups of five or more. The counter and patio are always kept for walk-ins.', 'casa-brava' ); ?></p>
			<p class="cb-visit__phone"><a href="tel:+15055550188">(505) 555-0188</a></p>
		</div>
		<div class="cb-hours">
			<h3 class="cb-hours__title"><?php esc_html_e( 'Hours', 'casa-brava' ); ?></h3>
			<dl class="cb-hours__list">
				<?php foreach ( casabrava_days() as $casabrava_n => $casabrava_day ) : ?>
					<div<?php echo $casabrava_day === $casabrava_tonight['day'] ? ' class="is-today"' : ''; ?>>
						<dt><?php echo esc_html( $casabrava_day ); ?></dt>
						<dd><?php echo esc_html( (string) casabrava_option( 'hours_' . $casabrava_n ) ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<p class="cb-hours__note"><?php echo esc_html( (string) casabrava_option( 'hours_note' ) ); ?></p>
		</div>
	</div>
</section>

<?php
get_footer();
