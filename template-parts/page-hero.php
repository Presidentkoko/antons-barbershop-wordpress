<?php
/** Reusable interior page hero. */
$anton_eyebrow = $args['eyebrow'] ?? __( 'Anton Barbershop', 'anton-barbershop' );
$anton_title   = $args['title'] ?? get_the_title();
$anton_text    = $args['text'] ?? '';
?>
<section class="page-hero">
	<div class="page-hero__texture" aria-hidden="true"></div>
	<div class="shell page-hero__inner">
		<p class="eyebrow reveal"><?php echo esc_html( $anton_eyebrow ); ?></p>
		<h1 class="reveal"><?php echo esc_html( $anton_title ); ?></h1>
		<?php if ( $anton_text ) : ?><p class="page-hero__lead reveal"><?php echo esc_html( $anton_text ); ?></p><?php endif; ?>
	</div>
</section>
