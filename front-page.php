<?php
/** Front page. */
get_header();
$messenger = anton_mod( 'anton_messenger', 'https://m.me/61558726857451' );
$price     = anton_mod( 'anton_price', '₱150' );
$phone     = anton_mod( 'anton_phone', '0976 175 4212' );
?>
<main id="primary" class="site-main">
	<section class="hero" aria-labelledby="hero-title">
		<div class="hero__media" data-parallax="0.12"><?php echo anton_hero_image(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
		<div class="hero__shade" aria-hidden="true"></div>
		<div class="hero__grain" aria-hidden="true"></div>
		<div class="shell hero__content">
			<p class="eyebrow hero__eyebrow"><?php echo esc_html( anton_mod( 'anton_hero_eyebrow', 'Maasin City · Walk-ins welcome' ) ); ?></p>
			<h1 id="hero-title" class="hero__title" data-reveal-title><?php echo esc_html( anton_mod( 'anton_hero_title', 'Clean cuts. Sharp confidence.' ) ); ?></h1>
			<p class="hero__lead"><?php echo esc_html( anton_mod( 'anton_hero_text', 'Fresh haircuts at a local barbershop built around simple booking and easy walk-ins.' ) ); ?></p>
			<div class="hero__actions">
				<a class="button" href="<?php echo esc_url( $messenger ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Book on Messenger', 'anton-barbershop' ); ?></a>
				<a class="button button--ghost" href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'See our work', 'anton-barbershop' ); ?></a>
			</div>
		</div>
		<div class="hero__rail" aria-label="<?php esc_attr_e( 'Business highlights', 'anton-barbershop' ); ?>">
			<span><?php echo esc_html( $price ); ?> <?php esc_html_e( 'walk-in haircut', 'anton-barbershop' ); ?></span>
			<span><?php esc_html_e( 'Always open', 'anton-barbershop' ); ?></span>
			<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
		</div>
		<a class="scroll-cue" href="#intro"><span><?php esc_html_e( 'Scroll', 'anton-barbershop' ); ?></span><i></i></a>
	</section>

	<section id="intro" class="intro section">
		<div class="shell intro__grid">
			<div class="intro__kicker reveal"><span>01</span><p><?php esc_html_e( 'The shop', 'anton-barbershop' ); ?></p></div>
			<div class="intro__copy">
				<h2 class="display-copy reveal"><?php echo esc_html( anton_mod( 'anton_about_title', 'A neighborhood chair with a sharper point of view.' ) ); ?></h2>
				<div class="intro__body reveal">
					<p><?php echo esc_html( anton_mod( 'anton_about_text', 'Anton Barbershop serves Maasin City from Bantug Street, Tunga-Tunga. Message the page to reserve a time, or walk in for a haircut.' ) ); ?></p>
					<a class="text-link" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Anton', 'anton-barbershop' ); ?> <span aria-hidden="true">↗</span></a>
				</div>
			</div>
		</div>
	</section>

	<section class="feature-split section section--dark">
		<div class="feature-split__media reveal" data-parallax="0.06"><img src="<?php echo esc_url( ANTON_THEME_URI . '/assets/images/haircut-fade-03.jpg' ); ?>" alt="<?php esc_attr_e( 'Fresh haircut at Anton Barbershop', 'anton-barbershop' ); ?>" width="1536" height="2048" loading="lazy" decoding="async"></div>
		<div class="feature-split__content reveal">
			<p class="eyebrow"><?php esc_html_e( 'Simple by design', 'anton-barbershop' ); ?></p>
			<h2><?php esc_html_e( 'Walk in, sit down, leave fresh.', 'anton-barbershop' ); ?></h2>
			<p><?php esc_html_e( 'A direct, easy barbershop experience: walk in for a ₱150 haircut or message the Facebook page to arrange an appointment.', 'anton-barbershop' ); ?></p>
			<a class="button button--light" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Explore services', 'anton-barbershop' ); ?></a>
		</div>
	</section>

	<section class="services-preview section">
		<div class="shell">
			<div class="section-heading reveal">
				<div><p class="eyebrow"><?php esc_html_e( 'What we offer', 'anton-barbershop' ); ?></p><h2><?php esc_html_e( 'The essentials, done with care.', 'anton-barbershop' ); ?></h2></div>
				<a class="text-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'All services', 'anton-barbershop' ); ?> <span aria-hidden="true">↗</span></a>
			</div>
			<div class="service-list">
				<?php
				$services = new WP_Query( array( 'post_type' => 'anton_service', 'posts_per_page' => 3, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
				if ( $services->have_posts() ) :
					$service_index = 1;
					while ( $services->have_posts() ) : $services->the_post();
						get_template_part( 'template-parts/service', 'card', array( 'index' => $service_index++ ) );
					endwhile;
					wp_reset_postdata();
				else :
					$fallback_services = array(
						array( 'Haircut', '₱150', 'Walk in for a fresh haircut at the price published on the Anton Barbershop Facebook page.' ),
						array( 'Appointment booking', 'Message us', 'Arrange your visit directly through the Anton Barbershop Facebook page.' ),
						array( 'Walk-in service', 'Welcome', 'No appointment needed—walk-ins are welcome at the Bantug Street shop.' ),
					);
					foreach ( $fallback_services as $index => $service ) : ?>
						<article class="service-card reveal"><div class="service-card__index" aria-hidden="true">0<?php echo esc_html( $index + 1 ); ?></div><div class="service-card__body"><div class="service-card__top"><h3><?php echo esc_html( $service[0] ); ?></h3><span><?php echo esc_html( $service[1] ); ?></span></div><p><?php echo esc_html( $service[2] ); ?></p></div></article>
					<?php endforeach;
				endif;
				?>
			</div>
		</div>
	</section>

	<section class="work-preview section section--sand">
		<div class="shell">
			<div class="section-heading reveal"><div><p class="eyebrow"><?php esc_html_e( 'From the chair', 'anton-barbershop' ); ?></p><h2><?php esc_html_e( 'Recent cuts.', 'anton-barbershop' ); ?></h2></div></div>
			<div class="masonry-grid">
				<?php
				$projects = new WP_Query( array( 'post_type' => 'anton_project', 'posts_per_page' => 3, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
				if ( $projects->have_posts() ) :
					while ( $projects->have_posts() ) : $projects->the_post(); get_template_part( 'template-parts/project', 'card' ); endwhile;
					wp_reset_postdata();
				else :
					for ( $i = 1; $i <= 3; $i++ ) :
						$src = ANTON_THEME_URI . '/assets/images/haircut-fade-0' . $i . '.jpg'; ?>
						<article class="project-card reveal"><button class="project-card__button" type="button" data-lightbox-src="<?php echo esc_url( $src ); ?>" data-lightbox-alt="<?php echo esc_attr( sprintf( __( 'Anton Barbershop recent cut %d', 'anton-barbershop' ), $i ) ); ?>" data-lightbox-caption="<?php echo esc_attr( sprintf( __( 'Recent cut %02d', 'anton-barbershop' ), $i ) ); ?>"><img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( sprintf( __( 'Anton Barbershop recent cut %d', 'anton-barbershop' ), $i ) ); ?>" width="900" height="1100" loading="lazy" decoding="async"><span class="project-card__overlay"><span><?php esc_html_e( 'View cut', 'anton-barbershop' ); ?></span><span aria-hidden="true">↗</span></span></button><div class="project-card__meta"><h3><?php echo esc_html( sprintf( __( 'Recent cut %02d', 'anton-barbershop' ), $i ) ); ?></h3><p><?php esc_html_e( 'From our Facebook gallery', 'anton-barbershop' ); ?></p></div></article>
					<?php endfor;
				endif;
				?>
			</div>
			<div class="center-action reveal"><a class="button button--dark" href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'View the gallery', 'anton-barbershop' ); ?></a></div>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
