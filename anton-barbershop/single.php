<?php
/** Singular content template. */
get_header();
while ( have_posts() ) : the_post();
	get_template_part( 'template-parts/page', 'hero', array( 'title' => get_the_title(), 'eyebrow' => get_post_type_object( get_post_type() )->labels->singular_name ?? __( 'Anton Barbershop', 'anton-barbershop' ) ) );
	?>
	<main id="primary" class="site-main section shell page-content"><article <?php post_class( 'editor-content reveal' ); ?>><?php if ( has_post_thumbnail() ) : ?><figure class="single-featured"><?php the_post_thumbnail( 'anton-hero', array( 'loading' => 'eager' ) ); ?></figure><?php endif; ?><?php the_content(); ?></article></main>
	<?php
endwhile;
get_template_part( 'template-parts/cta' );
get_footer();
