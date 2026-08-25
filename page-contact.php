<?php
/** Contact page. */
get_header();
$phone     = anton_mod( 'anton_phone', '0976 175 4212' );
$address   = anton_mod( 'anton_address', 'Bantug St. Tunga-Tunga (Pob), Maasin City, Southern Leyte 6600' );
$messenger = anton_mod( 'anton_messenger', 'https://m.me/61558726857451' );
$map_url   = 'https://www.google.com/maps?q=' . rawurlencode( $address ) . '&output=embed';
$status    = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';
get_template_part( 'template-parts/page', 'hero', array( 'eyebrow' => __( 'Contact', 'anton-barbershop' ), 'title' => __( 'Come through.', 'anton-barbershop' ), 'text' => __( 'Walk in, call, or message the page to arrange your next haircut.', 'anton-barbershop' ) ) );
?>
<main id="primary" class="site-main">
	<section class="contact-page section">
		<div class="shell contact-grid">
			<div class="contact-details reveal">
				<p class="eyebrow"><?php esc_html_e( 'Anton Barbershop', 'anton-barbershop' ); ?></p>
				<h2><?php esc_html_e( 'Everything you need to find the chair.', 'anton-barbershop' ); ?></h2>
				<dl>
					<div><dt><?php esc_html_e( 'Address', 'anton-barbershop' ); ?></dt><dd><?php echo esc_html( $address ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Phone', 'anton-barbershop' ); ?></dt><dd><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd></div>
					<div><dt><?php esc_html_e( 'Hours', 'anton-barbershop' ); ?></dt><dd><?php echo esc_html( anton_mod( 'anton_hours', __( 'Always open', 'anton-barbershop' ) ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Walk-in haircut', 'anton-barbershop' ); ?></dt><dd><?php echo esc_html( anton_mod( 'anton_price', '₱150' ) ); ?></dd></div>
				</dl>
				<a class="button button--dark" href="<?php echo esc_url( $messenger ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open Messenger', 'anton-barbershop' ); ?></a>
			</div>

			<div class="contact-form-wrap reveal">
				<?php if ( 'sent' === $status ) : ?><div class="form-notice form-notice--success" role="status"><?php esc_html_e( 'Thanks—your message was sent.', 'anton-barbershop' ); ?></div><?php endif; ?>
				<?php if ( in_array( $status, array( 'invalid', 'failed', 'limited' ), true ) ) : ?><div class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'We could not send that message. Check the fields or use Messenger instead.', 'anton-barbershop' ); ?></div><?php endif; ?>
				<form class="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="anton_contact">
					<?php wp_nonce_field( 'anton_contact_submit', 'anton_contact_nonce' ); ?>
					<div class="honeypot" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
					<div class="field-row"><div class="field"><label for="name"><?php esc_html_e( 'Name', 'anton-barbershop' ); ?> *</label><input id="name" name="name" required autocomplete="name"></div><div class="field"><label for="email"><?php esc_html_e( 'Email', 'anton-barbershop' ); ?> *</label><input id="email" name="email" type="email" required autocomplete="email"></div></div>
					<div class="field-row"><div class="field"><label for="phone"><?php esc_html_e( 'Phone', 'anton-barbershop' ); ?></label><input id="phone" name="phone" type="tel" autocomplete="tel"></div><div class="field"><label for="service"><?php esc_html_e( 'Interested in', 'anton-barbershop' ); ?></label><select id="service" name="service"><option value="Haircut"><?php esc_html_e( 'Haircut', 'anton-barbershop' ); ?></option><option value="Appointment"><?php esc_html_e( 'Appointment', 'anton-barbershop' ); ?></option><option value="Other"><?php esc_html_e( 'Other question', 'anton-barbershop' ); ?></option></select></div></div>
					<div class="field"><label for="message"><?php esc_html_e( 'Message', 'anton-barbershop' ); ?> *</label><textarea id="message" name="message" rows="6" required></textarea></div>
					<button class="button button--dark" type="submit"><?php esc_html_e( 'Send message', 'anton-barbershop' ); ?></button>
				</form>
			</div>
		</div>
	</section>
	<section class="map-section">
		<iframe title="<?php esc_attr_e( 'Map showing Anton Barbershop in Maasin City', 'anton-barbershop' ); ?>" src="<?php echo esc_url( $map_url ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
	</section>
</main>
<?php get_footer(); ?>
