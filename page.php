<?php
/** Generic page template. */
get_header();
while ( have_posts() ) : the_post();
	get_template_part( 'template-parts/page', 'hero', array( 'title' => get_the_title(), 'text' => has_excerpt() ? get_the_excerpt() : '' ) );
	?>
	<main id="primary" class="site-main section shell page-content"><article <?php post_class( 'editor-content reveal' ); ?>><?php the_content(); ?></article></main>
	<?php
endwhile;
get_footer();
