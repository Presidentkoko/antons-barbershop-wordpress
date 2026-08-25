<?php
/** Reusable booking call-to-action. */
$anton_messenger = anton_mod( 'anton_messenger', 'https://m.me/61558726857451' );
?>
<section class="booking-cta section">
	<div class="shell booking-cta__inner reveal">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Your next cut', 'anton-barbershop' ); ?></p>
			<h2><?php esc_html_e( 'Ready when you are.', 'anton-barbershop' ); ?></h2>
		</div>
		<div class="booking-cta__actions">
			<a class="button" href="<?php echo esc_url( $anton_messenger ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Book on Messenger', 'anton-barbershop' ); ?></a>
			<a class="text-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get directions', 'anton-barbershop' ); ?> <span aria-hidden="true">↗</span></a>
		</div>
	</div>
</section>
