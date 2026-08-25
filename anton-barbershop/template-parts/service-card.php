<?php
/** Service card for the service CPT loop. */
$anton_price = get_post_meta( get_the_ID(), '_anton_price', true );
$anton_note  = get_post_meta( get_the_ID(), '_anton_service_note', true );
?>
<article <?php post_class( 'service-card reveal' ); ?>>
	<div class="service-card__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $args['index'] ?? 1 ), 2, '0', STR_PAD_LEFT ) ); ?></div>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="service-card__media"><?php the_post_thumbnail( 'anton-card', array( 'loading' => 'lazy' ) ); ?></div>
	<?php endif; ?>
	<div class="service-card__body">
		<div class="service-card__top"><h2><?php the_title(); ?></h2><?php if ( $anton_price ) : ?><span><?php echo esc_html( $anton_price ); ?></span><?php endif; ?></div>
		<?php if ( has_excerpt() ) : the_excerpt(); else : ?><p><?php echo esc_html( wp_trim_words( get_the_content(), 24 ) ); ?></p><?php endif; ?>
		<?php if ( $anton_note ) : ?><p class="service-card__note"><?php echo esc_html( $anton_note ); ?></p><?php endif; ?>
	</div>
</article>
