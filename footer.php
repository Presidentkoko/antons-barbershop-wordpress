<?php
/** Site footer. */
$phone     = anton_mod( 'anton_phone', '0976 175 4212' );
$phone_url = preg_replace( '/[^0-9+]/', '', $phone );
$facebook  = anton_mod( 'anton_facebook', 'https://www.facebook.com/profile.php?id=61558726857451' );
$messenger = anton_mod( 'anton_messenger', 'https://m.me/61558726857451' );
$tiktok    = anton_mod( 'anton_tiktok', 'https://www.tiktok.com/@fmg87' );
?>
<footer class="site-footer">
	<div class="shell site-footer__grid">
		<div class="site-footer__brand">
			<span class="brand__monogram" aria-hidden="true">A</span>
			<p><?php esc_html_e( 'Fresh cuts in the heart of Maasin City.', 'anton-barbershop' ); ?></p>
		</div>
		<div>
			<p class="footer-label"><?php esc_html_e( 'Visit', 'anton-barbershop' ); ?></p>
			<address><?php echo esc_html( anton_mod( 'anton_address', 'Bantug St. Tunga-Tunga (Pob), Maasin City, Southern Leyte 6600' ) ); ?></address>
		</div>
		<div>
			<p class="footer-label"><?php esc_html_e( 'Contact', 'anton-barbershop' ); ?></p>
			<a href="tel:<?php echo esc_attr( $phone_url ); ?>"><?php echo esc_html( $phone ); ?></a><br>
			<a href="<?php echo esc_url( $messenger ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Message on Facebook', 'anton-barbershop' ); ?></a>
		</div>
		<div>
			<p class="footer-label"><?php esc_html_e( 'Follow', 'anton-barbershop' ); ?></p>
			<div class="social-links">
				<a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer">Facebook</a>
				<a href="<?php echo esc_url( $tiktok ); ?>" target="_blank" rel="noopener noreferrer">TikTok</a>
			</div>
		</div>
	</div>
	<div class="shell site-footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.</p>
		<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
	</div>
</footer>

<a class="floating-contact" href="<?php echo esc_url( $messenger ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Book an appointment on Messenger', 'anton-barbershop' ); ?>">
	<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.15 2 11.27c0 2.92 1.46 5.52 3.74 7.22V22l3.42-1.88c.9.25 1.85.38 2.84.38 5.52 0 10-4.15 10-9.23S17.52 2 12 2Zm1 12.48-2.55-2.72-4.98 2.72 5.48-5.82 2.61 2.72 4.92-2.72L13 14.48Z"/></svg>
	<span><?php esc_html_e( 'Message us', 'anton-barbershop' ); ?></span>
</a>

<div class="lightbox" data-lightbox-dialog role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Project image viewer', 'anton-barbershop' ); ?>" hidden>
	<button class="lightbox__close" type="button" data-lightbox-close aria-label="<?php esc_attr_e( 'Close image viewer', 'anton-barbershop' ); ?>">&times;</button>
	<img src="" alt="" data-lightbox-image>
	<p data-lightbox-caption></p>
</div>
<?php wp_footer(); ?>
</body>
</html>
