<?php
/** Services page. */
get_header();
get_template_part( 'template-parts/page', 'hero', array( 'eyebrow' => __( 'Services', 'anton-barbershop' ), 'title' => __( 'A better cut starts here.', 'anton-barbershop' ), 'text' => __( 'Walk in for a haircut or message the Facebook page to arrange an appointment.', 'anton-barbershop' ) ) );
?>
<main id="primary" class="site-main">
	<section class="services-page section">
		<div class="shell service-list service-list--large">
			<?php
			$services = new WP_Query( array( 'post_type' => 'anton_service', 'posts_per_page' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
			if ( $services->have_posts() ) :
				$index = 1;
				while ( $services->have_posts() ) : $services->the_post(); get_template_part( 'template-parts/service', 'card', array( 'index' => $index++ ) ); endwhile;
				wp_reset_postdata();
			else :
				$fallback = array(
					array( 'Haircut', anton_mod( 'anton_price', '₱150' ), __( 'Walk in for a fresh haircut at the price currently published on the Anton Barbershop Facebook page.', 'anton-barbershop' ), __( 'Walk-ins welcome', 'anton-barbershop' ) ),
					array( __( 'Appointment booking', 'anton-barbershop' ), __( 'Message us', 'anton-barbershop' ), __( 'Contact the Anton Barbershop Facebook page to arrange a preferred time.', 'anton-barbershop' ), __( 'Facebook Messenger', 'anton-barbershop' ) ),
					array( __( 'Walk-in service', 'anton-barbershop' ), __( 'Welcome', 'anton-barbershop' ), __( 'Visit the shop directly on Bantug Street, Tunga-Tunga in Maasin City.', 'anton-barbershop' ), anton_mod( 'anton_hours', __( 'Always open', 'anton-barbershop' ) ) ),
				);
				foreach ( $fallback as $i => $item ) : ?>
					<article class="service-card reveal"><div class="service-card__index" aria-hidden="true">0<?php echo esc_html( $i + 1 ); ?></div><div class="service-card__body"><div class="service-card__top"><h2><?php echo esc_html( $item[0] ); ?></h2><span><?php echo esc_html( $item[1] ); ?></span></div><p><?php echo esc_html( $item[2] ); ?></p><p class="service-card__note"><?php echo esc_html( $item[3] ); ?></p></div></article>
				<?php endforeach;
			endif;
			?>
		</div>
		<div class="shell source-note reveal"><p><?php esc_html_e( 'Only the haircut price and booking/walk-in options are confirmed by the Facebook page. Add or revise services from Dashboard → Services as the menu develops.', 'anton-barbershop' ); ?></p></div>
	</section>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
