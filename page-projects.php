<?php
/** Projects and gallery page. */
get_header();
get_template_part( 'template-parts/page', 'hero', array( 'eyebrow' => __( 'Projects / Gallery', 'anton-barbershop' ), 'title' => __( 'Fresh work from the chair.', 'anton-barbershop' ), 'text' => __( 'A selection of business-owned haircut imagery from the Anton Barbershop Facebook page.', 'anton-barbershop' ) ) );
?>
<main id="primary" class="site-main">
	<section class="gallery-page section section--sand">
		<div class="shell masonry-grid masonry-grid--gallery">
			<?php
			$projects = new WP_Query( array( 'post_type' => 'anton_project', 'posts_per_page' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
			if ( $projects->have_posts() ) :
				while ( $projects->have_posts() ) : $projects->the_post(); get_template_part( 'template-parts/project', 'card' ); endwhile;
				wp_reset_postdata();
			else :
				for ( $i = 1; $i <= 3; $i++ ) :
					$src = ANTON_THEME_URI . '/assets/images/haircut-fade-0' . $i . '.jpg'; ?>
					<article class="project-card reveal"><button class="project-card__button" type="button" data-lightbox-src="<?php echo esc_url( $src ); ?>" data-lightbox-alt="<?php echo esc_attr( sprintf( __( 'Anton Barbershop recent cut %d', 'anton-barbershop' ), $i ) ); ?>" data-lightbox-caption="<?php echo esc_attr( sprintf( __( 'Recent cut %02d', 'anton-barbershop' ), $i ) ); ?>"><img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( sprintf( __( 'Anton Barbershop recent cut %d', 'anton-barbershop' ), $i ) ); ?>" width="900" height="1100" loading="<?php echo 1 === $i ? 'eager' : 'lazy'; ?>" decoding="async"><span class="project-card__overlay"><span><?php esc_html_e( 'View cut', 'anton-barbershop' ); ?></span><span aria-hidden="true">↗</span></span></button><div class="project-card__meta"><h2><?php echo esc_html( sprintf( __( 'Recent cut %02d', 'anton-barbershop' ), $i ) ); ?></h2><p><?php esc_html_e( 'From the Anton Barbershop Facebook gallery', 'anton-barbershop' ); ?></p></div></article>
				<?php endfor;
			endif;
			?>
		</div>
		<div class="shell source-note reveal"><p><?php esc_html_e( 'Gallery defaults are business-owned Facebook images. Add projects and featured images in WordPress to replace or expand this selection.', 'anton-barbershop' ); ?></p></div>
	</section>
	<?php get_template_part( 'template-parts/cta' ); ?>
</main>
<?php get_footer(); ?>
