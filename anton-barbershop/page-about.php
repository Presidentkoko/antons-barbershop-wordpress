<?php
/** About page. */
get_header();
get_template_part( 'template-parts/page', 'hero', array( 'eyebrow' => __( 'Our chair, our city', 'anton-barbershop' ), 'title' => __( 'About Anton.', 'anton-barbershop' ), 'text' => __( 'A local barbershop serving Maasin City from Bantug Street, Tunga-Tunga.', 'anton-barbershop' ) ) );
?>
<main id="primary" class="site-main">
	<section class="story section">
		<div class="shell story__grid">
			<div class="story__image reveal"><img src="<?php echo esc_url( ANTON_THEME_URI . '/assets/images/shop-cover.jpg' ); ?>" alt="<?php esc_attr_e( 'Haircut collection from Anton Barbershop', 'anton-barbershop' ); ?>" width="1334" height="2000" loading="eager" decoding="async"></div>
			<div class="story__copy reveal">
				<p class="eyebrow"><?php esc_html_e( 'Straightforward service', 'anton-barbershop' ); ?></p>
				<h2><?php esc_html_e( 'A fresh cut without the friction.', 'anton-barbershop' ); ?></h2>
				<p><?php echo esc_html( anton_mod( 'anton_about_text', 'Anton Barbershop serves Maasin City from Bantug Street, Tunga-Tunga. Message the page to reserve a time, or walk in for a haircut.' ) ); ?></p>
				<p><?php esc_html_e( 'The Facebook page keeps the promise simple: appointments are handled through messages, walk-ins are welcome, and the published haircut price is ₱150.', 'anton-barbershop' ); ?></p>
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) : ?><div class="editor-content"><?php the_content(); ?></div><?php endif; endwhile; endif; ?>
			</div>
		</div>
	</section>
	<section class="principles section section--dark">
		<div class="shell">
			<div class="section-heading reveal"><div><p class="eyebrow"><?php esc_html_e( 'What guides the experience', 'anton-barbershop' ); ?></p><h2><?php esc_html_e( 'Clear. Convenient. Local.', 'anton-barbershop' ); ?></h2></div></div>
			<div class="principles__grid">
				<article class="reveal"><span>01</span><h3><?php esc_html_e( 'Easy to visit', 'anton-barbershop' ); ?></h3><p><?php esc_html_e( 'Walk-ins are welcome at the Bantug Street shop.', 'anton-barbershop' ); ?></p></article>
				<article class="reveal"><span>02</span><h3><?php esc_html_e( 'Easy to book', 'anton-barbershop' ); ?></h3><p><?php esc_html_e( 'Send the Facebook page a message to arrange an appointment.', 'anton-barbershop' ); ?></p></article>
				<article class="reveal"><span>03</span><h3><?php esc_html_e( 'Easy to reach', 'anton-barbershop' ); ?></h3><p><?php esc_html_e( 'Call the listed number or use the map on the contact page.', 'anton-barbershop' ); ?></p></article>
			</div>
		</div>
	</section>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
