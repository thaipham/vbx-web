<?php
/**
 * Contact form handler.
 *
 * @package VBX_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles contact form POST.
 */
function vbx_theme_handle_contact_form() {
	if ( ! isset( $_POST['vbx_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vbx_contact_nonce'] ) ), 'vbx_contact_form' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}

	$name    = isset( $_POST['vbx_name'] ) ? sanitize_text_field( wp_unslash( $_POST['vbx_name'] ) ) : '';
	$email   = isset( $_POST['vbx_email'] ) ? sanitize_email( wp_unslash( $_POST['vbx_email'] ) ) : '';
	$phone   = isset( $_POST['vbx_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['vbx_phone'] ) ) : '';
	$message = isset( $_POST['vbx_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vbx_message'] ) ) : '';

	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	if ( empty( $name ) || empty( $email ) || empty( $message ) || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', $redirect ) );
		exit;
	}

	$to      = vbx_get_option( 'vbx_email', get_option( 'admin_email' ) );
	$subject = sprintf(
		/* translators: %s: sender name */
		__( '[VBX] Liên hệ mới từ %s', 'vbx-theme' ),
		$name
	);
	$body = sprintf(
		"Họ tên: %s\nEmail: %s\nĐiện thoại: %s\n\nNội dung:\n%s\n",
		$name,
		$email,
		$phone,
		$message
	);

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'contact', $sent ? 'success' : 'error', $redirect ) );
	exit;
}
add_action( 'admin_post_nopriv_vbx_contact', 'vbx_theme_handle_contact_form' );
add_action( 'admin_post_vbx_contact', 'vbx_theme_handle_contact_form' );
