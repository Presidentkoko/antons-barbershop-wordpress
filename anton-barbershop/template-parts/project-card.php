<?php
/** Project card for the gallery CPT loop. */
$anton_style = get_post_meta( get_the_ID(), '_anton_project_style', true );
$anton_image = get_the_post_thumbnail_url( get_the_ID(), 'full' );
?>
<article <?php post_class( 'project-card reveal' ); ?>>
	<?php if ( $anton_image ) : ?>
		<button class="project-card__button" type="button" data-lightbox-src="<?php echo esc_url( $anton_image ); ?>" data-lightbox-alt="<?php echo esc_attr( get_the_title() ); ?>" data-lightbox-caption="<?php echo esc_attr( $anton_style ?: get_the_title() ); ?>">
			<?php the_post_thumbnail( 'anton-gallery', array( 'loading' => 'lazy' ) ); ?>
			<span class="project-card__overlay"><span><?php esc_html_e( 'View cut', 'anton-barbershop' ); ?></span><span aria-hidden="true">↗</span></span>
		</button>
	<?php endif; ?>
	<div class="project-card__meta"><h2><?php the_title(); ?></h2><?php if ( $anton_style ) : ?><p><?php echo esc_html( $anton_style ); ?></p><?php endif; ?></div>
</article>
