<?php
/** Secure, plugin-free contact form handler. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function anton_handle_contact_form() {
	$redirect = wp_get_referer() ?: home_url( '/contact/' );

	if ( ! isset( $_POST['anton_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['anton_contact_nonce'] ) ), 'anton_contact_submit' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', $redirect ) );
		exit;
	}

	if ( ! empty( $_POST['website'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'sent', $redirect ) );
		exit;
	}

	$ip_key = isset( $_SERVER['REMOTE_ADDR'] ) ? hash( 'sha256', sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) . wp_salt() ) : 'unknown';
	if ( get_transient( 'anton_contact_' . $ip_key ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'limited', $redirect ) );
		exit;
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$service = isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', $redirect ) );
		exit;
	}

	$recipient = sanitize_email( anton_mod( 'anton_email', get_option( 'admin_email' ) ) );
	$subject   = sprintf( __( 'Website inquiry from %s', 'anton-barbershop' ), $name );
	$body      = sprintf(
		"Name: %s\nEmail: %s\nPhone: %s\nService: %s\n\nMessage:\n%s",
		$name,
		$email,
		$phone,
		$service,
		$message
	);
	$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = wp_mail( $recipient, $subject, $body, $headers );
	set_transient( 'anton_contact_' . $ip_key, 1, MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'contact', $sent ? 'sent' : 'failed', $redirect ) );
	exit;
}
add_action( 'admin_post_anton_contact', 'anton_handle_contact_form' );
add_action( 'admin_post_nopriv_anton_contact', 'anton_handle_contact_form' );
