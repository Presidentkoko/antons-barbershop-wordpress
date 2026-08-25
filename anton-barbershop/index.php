<?php
/**
 * Fallback template.
 *
 * @package Anton_Barbershop
 */

get_header();
?>
<main id="primary" class="site-main section shell page-content">
	<?php if ( have_posts() ) : ?>
		<div class="section-heading reveal">
			<p class="eyebrow"><?php esc_html_e( 'Latest', 'anton-barbershop' ); ?></p>
			<h1><?php echo esc_html( get_the_archive_title() ?: get_bloginfo( 'name' ) ); ?></h1>
		</div>
		<div class="post-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'content-card reveal' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="content-card__media"><?php the_post_thumbnail( 'anton-card', array( 'loading' => 'lazy' ) ); ?></a>
					<?php endif; ?>
					<div class="content-card__body">
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing has been published yet.', 'anton-barbershop' ); ?></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
