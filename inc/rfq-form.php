<?php
/**
 * Request for quotation form rendering and submission handling.
 */

function aradz_rfq_form_notice_markup() {
	$status = isset( $_GET['aradz_rfq_status'] ) ? sanitize_key( wp_unslash( $_GET['aradz_rfq_status'] ) ) : '';
	$notices = array(
		'success' => array( 'success', __( 'Thank you. Our trade team will review your inquiry and get back to you.', 'aradz-themes' ) ),
		'invalid' => array( 'error', __( 'Please check the required fields and try submitting the form again.', 'aradz-themes' ) ),
		'captcha' => array( 'error', __( 'Please complete the reCAPTCHA check and submit the form again.', 'aradz-themes' ) ),
		'setup'   => array( 'error', __( 'This form is temporarily unavailable. Please contact us by email or phone.', 'aradz-themes' ) ),
		'mail'    => array( 'error', __( 'We could not send your inquiry right now. Please try again later.', 'aradz-themes' ) ),
	);

	if ( ! isset( $notices[ $status ] ) ) {
		return '';
	}

	$is_success = 'success' === $notices[ $status ][0];
	$class      = $is_success ? 'bg-emerald-100 text-emerald-900' : 'bg-red-100 text-red-900';
	$role       = $is_success ? 'status' : 'alert';

	return '<div class="mb-6 rounded-xl px-5 py-4 text-sm ' . esc_attr( $class ) . '" role="' . esc_attr( $role ) . '">' . esc_html( $notices[ $status ][1] ) . '</div>';
}

function aradz_rfq_form_redirect( $status, $redirect_to ) {
	$url = wp_validate_redirect( $redirect_to, home_url( '/' ) );
	$url = remove_query_arg( 'aradz_rfq_status', $url );
	$url = add_query_arg( 'aradz_rfq_status', sanitize_key( $status ), $url );
	wp_safe_redirect( $url . '#rfq' );
	exit;
}

function aradz_handle_rfq_form_submission() {
	$request_method = isset( $_SERVER['REQUEST_METHOD'] ) && is_scalar( $_SERVER['REQUEST_METHOD'] )
		? strtoupper( sanitize_text_field( wp_unslash( (string) $_SERVER['REQUEST_METHOD'] ) ) )
		: '';

	if ( 'POST' !== $request_method ) {
		wp_die( esc_html__( 'Invalid request method.', 'aradz-themes' ), '', array( 'response' => 405 ) );
	}

	check_admin_referer( 'aradz_rfq_submit', 'aradz_rfq_nonce' );
	$redirect_to = isset( $_POST['redirect_to'] ) && is_scalar( $_POST['redirect_to'] )
		? esc_url_raw( wp_unslash( (string) $_POST['redirect_to'] ) )
		: home_url( '/' );

	if ( '' !== aradz_contact_post_value( 'company_website', 255 ) ) {
		aradz_rfq_form_redirect( 'success', $redirect_to );
	}

	$products = array(
		'spices'  => __( 'Premium Spices', 'aradz-themes' ),
		'coffee'  => __( 'Green Coffee Beans', 'aradz-themes' ),
		'coconut' => __( 'Coconut Derivatives & Oil', 'aradz-themes' ),
	);
	$product_key = aradz_contact_post_value( 'product_interest', 32 );
	$fields = array(
		'name'     => aradz_contact_post_value( 'full_name', 150 ),
		'company'  => aradz_contact_post_value( 'company_name', 180 ),
		'email'    => sanitize_email( aradz_contact_post_value( 'email', 254 ) ),
		'phone'    => aradz_contact_post_value( 'phone', 40 ),
		'volume'   => aradz_contact_post_value( 'estimated_volume', 200 ),
		'details'  => aradz_contact_post_value( 'specification_details', 10000, true ),
	);

	if ( '' === $fields['name'] || '' === $fields['company'] || ! is_email( $fields['email'] ) || '' === $fields['phone'] || ! isset( $products[ $product_key ] ) ) {
		aradz_rfq_form_redirect( 'invalid', $redirect_to );
	}

	$settings = aradz_get_shared_form_settings();
	if ( ! is_email( $settings['recipient_email'] ) || '' === $settings['recaptcha_site'] || '' === $settings['recaptcha_secret'] ) {
		aradz_rfq_form_redirect( 'setup', $redirect_to );
	}

	$token = aradz_contact_post_value( 'g-recaptcha-response', 4096 );
	if ( '' === $token || ! aradz_verify_shared_recaptcha( $token, $settings['recaptcha_secret'] ) ) {
		aradz_rfq_form_redirect( 'captcha', $redirect_to );
	}

	$reply_name = str_replace( array( "\r", "\n", '<', '>', '"', '\\' ), '', $fields['name'] );
	$body       = implode(
		"\n",
		array(
			__( 'New request from the Product Specs & Quotation form', 'aradz-themes' ),
			'',
			__( 'Name:', 'aradz-themes' ) . ' ' . $fields['name'],
			__( 'Company:', 'aradz-themes' ) . ' ' . $fields['company'],
			__( 'Email:', 'aradz-themes' ) . ' ' . $fields['email'],
			__( 'Phone / WhatsApp:', 'aradz-themes' ) . ' ' . $fields['phone'],
			__( 'Product interest:', 'aradz-themes' ) . ' ' . $products[ $product_key ],
			__( 'Estimated volume / Incoterm:', 'aradz-themes' ) . ' ' . $fields['volume'],
			'',
			__( 'Specification & order details:', 'aradz-themes' ),
			$fields['details'],
		)
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $reply_name . ' <' . $fields['email'] . '>',
	);
	if ( is_email( $settings['cc_email'] ) ) {
		$headers[] = 'Cc: ' . $settings['cc_email'];
	}

	$sent = wp_mail( $settings['recipient_email'], __( '[Garuda Agri] Product specifications & quotation request', 'aradz-themes' ), $body, $headers );
	aradz_rfq_form_redirect( $sent ? 'success' : 'mail', $redirect_to );
}

add_action( 'admin_post_nopriv_aradz_rfq_submit', 'aradz_handle_rfq_form_submission' );
add_action( 'admin_post_aradz_rfq_submit', 'aradz_handle_rfq_form_submission' );
