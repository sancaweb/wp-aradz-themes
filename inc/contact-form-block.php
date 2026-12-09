<?php
/**
 * Editable contact form block and server-side submission handler.
 */

function aradz_contact_form_default_settings() {
	return array(
		'recipient_email' => 'sales@garudaagriindonesia.id',
		'cc_email'        => 'admin@garudaagriindonesia.id',
		'recaptcha_site'  => '',
		'recaptcha_secret'=> '',
	);
}

function aradz_get_contact_form_settings() {
	return aradz_get_shared_form_settings();
}

function aradz_get_shared_form_settings() {
	$saved = get_option( 'aradz_contact_form_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), aradz_contact_form_default_settings() );
}

function aradz_shared_form_captcha_is_ready() {
	$settings = aradz_get_shared_form_settings();
	return '' !== $settings['recaptcha_site'] && '' !== $settings['recaptcha_secret'];
}

function aradz_enqueue_shared_recaptcha_script() {
	if ( aradz_shared_form_captcha_is_ready() ) {
		wp_enqueue_script( 'aradz-google-recaptcha-v2', 'https://www.google.com/recaptcha/api.js', array(), null, true );
	}
}

function aradz_sanitize_contact_form_settings( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = aradz_contact_form_default_settings();
	$current  = aradz_get_contact_form_settings();
	$recipient = isset( $input['recipient_email'] ) && is_scalar( $input['recipient_email'] )
		? sanitize_email( (string) $input['recipient_email'] )
		: $defaults['recipient_email'];
	$cc = isset( $input['cc_email'] ) && is_scalar( $input['cc_email'] )
		? sanitize_email( (string) $input['cc_email'] )
		: '';
	$site_key = isset( $input['recaptcha_site'] ) && is_scalar( $input['recaptcha_site'] )
		? sanitize_text_field( (string) $input['recaptcha_site'] )
		: '';
	$secret_input = isset( $input['recaptcha_secret'] ) && is_scalar( $input['recaptcha_secret'] )
		? sanitize_text_field( (string) $input['recaptcha_secret'] )
		: '';
	$secret = ! empty( $input['clear_recaptcha_secret'] )
		? ''
		: ( '' !== $secret_input ? $secret_input : $current['recaptcha_secret'] );

	return array(
		'recipient_email' => is_email( $recipient ) ? $recipient : '',
		'cc_email'        => is_email( $cc ) ? $cc : '',
		'recaptcha_site'  => substr( $site_key, 0, 512 ),
		'recaptcha_secret'=> substr( $secret, 0, 512 ),
	);
}

function aradz_register_contact_form_settings() {
	register_setting(
		'aradz_contact_form_settings_group',
		'aradz_contact_form_settings',
		array(
			'type'              => 'array',
			'default'           => aradz_contact_form_default_settings(),
			'sanitize_callback' => 'aradz_sanitize_contact_form_settings',
		)
	);
}
add_action( 'admin_init', 'aradz_register_contact_form_settings' );

function aradz_add_contact_form_settings_tab( $tabs ) {
	$tabs['contact-form'] = array(
		'label'           => __( 'Contact & RFQ Forms', 'aradz-themes' ),
		'render_callback' => 'aradz_render_contact_form_settings_tab',
	);

	return $tabs;
}
add_filter( 'aradz_settings_tabs', 'aradz_add_contact_form_settings_tab' );

function aradz_render_contact_form_settings_tab() {
	$settings = aradz_get_contact_form_settings();
	$ready    = '' !== $settings['recaptcha_site'] && '' !== $settings['recaptcha_secret'];
	?>
	<p><?php esc_html_e( 'These Google reCAPTCHA v2 keys are shared by the Contact and Request Product Specs & Quotation forms. The secret key is stored on the server and never included in page markup.', 'aradz-themes' ); ?></p>
	<div class="notice notice-<?php echo $ready ? 'success' : 'warning'; ?> inline"><p><?php echo $ready ? esc_html__( 'Shared reCAPTCHA is configured for both forms.', 'aradz-themes' ) : esc_html__( 'Neither form will accept submissions until both shared reCAPTCHA keys are saved.', 'aradz-themes' ); ?></p></div>
	<form action="options.php" method="post">
		<?php settings_fields( 'aradz_contact_form_settings_group' ); ?>
		<table class="form-table" role="presentation"><tbody>
			<tr>
				<th scope="row"><label for="aradz-contact-recipient"><?php esc_html_e( 'Send messages to', 'aradz-themes' ); ?></label></th>
				<td><input id="aradz-contact-recipient" class="regular-text" type="email" name="aradz_contact_form_settings[recipient_email]" value="<?php echo esc_attr( $settings['recipient_email'] ); ?>" required><p class="description"><?php esc_html_e( 'Used by both Contact and RFQ inquiries.', 'aradz-themes' ); ?></p></td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-contact-cc"><?php esc_html_e( 'Send a copy to', 'aradz-themes' ); ?></label></th>
				<td><input id="aradz-contact-cc" class="regular-text" type="email" name="aradz_contact_form_settings[cc_email]" value="<?php echo esc_attr( $settings['cc_email'] ); ?>"><p class="description"><?php esc_html_e( 'Optional. Defaults to the administrator address copied by the legacy form.', 'aradz-themes' ); ?></p></td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-contact-recaptcha-site"><?php esc_html_e( 'reCAPTCHA site key', 'aradz-themes' ); ?></label></th>
				<td><input id="aradz-contact-recaptcha-site" class="regular-text" type="text" name="aradz_contact_form_settings[recaptcha_site]" value="<?php echo esc_attr( $settings['recaptcha_site'] ); ?>" autocomplete="off"><p class="description"><?php esc_html_e( 'Create a reCAPTCHA v2 checkbox key for the hostnames where this site runs.', 'aradz-themes' ); ?></p></td>
			</tr>
			<tr>
				<th scope="row"><label for="aradz-contact-recaptcha-secret"><?php esc_html_e( 'reCAPTCHA secret key', 'aradz-themes' ); ?></label></th>
				<td>
					<input id="aradz-contact-recaptcha-secret" class="regular-text" type="password" name="aradz_contact_form_settings[recaptcha_secret]" value="" autocomplete="new-password" placeholder="<?php echo $settings['recaptcha_secret'] ? esc_attr__( 'Saved; leave blank to keep current key', 'aradz-themes' ) : ''; ?>">
					<?php if ( $settings['recaptcha_secret'] ) : ?><p class="description"><?php esc_html_e( 'A secret key is saved. Its value is hidden.', 'aradz-themes' ); ?></p><label><input type="checkbox" name="aradz_contact_form_settings[clear_recaptcha_secret]" value="1"> <?php esc_html_e( 'Remove the saved secret key', 'aradz-themes' ); ?></label><?php endif; ?>
				</td>
			</tr>
		</tbody></table>
		<?php submit_button( __( 'Save Form Settings', 'aradz-themes' ) ); ?>
	</form>
	<?php
}

function aradz_contact_form_default_attributes() {
	return array(
		'sectionId'   => 'contact-form',
		'eyebrow'     => 'Get in touch',
		'title'       => 'Send Us A Message',
		'description' => 'Tell us what you need and our international trade team will get back to you within 1–2 business days.',
		'buttonText'  => 'Send Message',
		'imageId'     => 0,
		'imageUrl'    => '',
		'imageAlt'    => '',
	);
}

function aradz_sanitize_contact_form_attributes( $attributes ) {
	$defaults   = aradz_contact_form_default_attributes();
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, $defaults );
	foreach ( array( 'eyebrow', 'title', 'buttonText', 'imageAlt' ) as $key ) {
		$values[ $key ] = isset( $values[ $key ] ) && is_scalar( $values[ $key ] ) ? sanitize_text_field( (string) $values[ $key ] ) : $defaults[ $key ];
	}
	$values['description'] = isset( $values['description'] ) && is_scalar( $values['description'] ) ? sanitize_textarea_field( (string) $values['description'] ) : $defaults['description'];
	$values['sectionId']   = isset( $values['sectionId'] ) && is_scalar( $values['sectionId'] ) ? sanitize_html_class( (string) $values['sectionId'] ) : $defaults['sectionId'];
	$values['sectionId']   = '' !== $values['sectionId'] ? $values['sectionId'] : $defaults['sectionId'];
	$values['imageId']     = absint( $values['imageId'] );
	$values['imageUrl']    = isset( $values['imageUrl'] ) && is_scalar( $values['imageUrl'] ) ? esc_url_raw( (string) $values['imageUrl'], array( 'http', 'https' ) ) : '';
	return $values;
}

function aradz_contact_form_notice_markup() {
	$status = isset( $_GET['aradz_contact_status'] ) ? sanitize_key( wp_unslash( $_GET['aradz_contact_status'] ) ) : '';
	$notices = array(
		'success' => array( 'success', __( 'Thank you for contacting us. Our team will get back to you within 1–2 business days.', 'aradz-themes' ) ),
		'invalid' => array( 'error', __( 'Please check the required fields and try submitting the form again.', 'aradz-themes' ) ),
		'captcha' => array( 'error', __( 'Please complete the reCAPTCHA check and submit the form again.', 'aradz-themes' ) ),
		'setup'   => array( 'error', __( 'This form is temporarily unavailable. Please contact us by email or phone.', 'aradz-themes' ) ),
		'mail'    => array( 'error', __( 'We could not send your message right now. Please try again later.', 'aradz-themes' ) ),
	);
	if ( ! isset( $notices[ $status ] ) ) {
		return '';
	}
	$class = 'success' === $notices[ $status ][0] ? 'is-success' : 'is-error';
	return '<div class="aradz-contact-form__notice ' . esc_attr( $class ) . '" role="' . ( 'is-success' === $class ? 'status' : 'alert' ) . '">' . esc_html( $notices[ $status ][1] ) . '</div>';
}

function aradz_render_contact_form_block( $attributes = array() ) {
	$values     = aradz_sanitize_contact_form_attributes( $attributes );
	$settings   = aradz_get_shared_form_settings();
	$header     = aradz_get_header_settings();
	$brand_name = isset( $header['brand_name'] ) && is_scalar( $header['brand_name'] ) ? (string) $header['brand_name'] : '';
	$ready      = '' !== $settings['recaptcha_site'] && '' !== $settings['recaptcha_secret'];
	$image    = '';
	if ( $values['imageId'] && wp_attachment_is_image( $values['imageId'] ) ) {
		$image_alt = '' !== $values['imageAlt'] ? $values['imageAlt'] : (string) get_post_meta( $values['imageId'], '_wp_attachment_image_alt', true );
		$image     = wp_get_attachment_image( $values['imageId'], 'large', false, array( 'class' => 'aradz-contact-form__image', 'alt' => $image_alt, 'loading' => 'lazy' ) );
	} elseif ( '' !== $values['imageUrl'] ) {
		$image = sprintf( '<img class="aradz-contact-form__image" src="%1$s" alt="%2$s" loading="lazy">', esc_url( $values['imageUrl'] ), esc_attr( $values['imageAlt'] ) );
	}
	aradz_enqueue_shared_recaptcha_script();
	$block_id = 'aradz-contact-' . wp_unique_id();
	ob_start();
	?>
	<section id="<?php echo esc_attr( $values['sectionId'] ); ?>" class="aradz-contact-form">
		<div class="aradz-contact-form__inner">
			<header class="aradz-contact-form__heading">
				<?php if ( '' !== $values['eyebrow'] ) : ?><span class="aradz-contact-form__eyebrow"><?php echo esc_html( $values['eyebrow'] ); ?></span><?php endif; ?>
				<?php if ( '' !== $values['title'] ) : ?><h2><?php echo esc_html( $values['title'] ); ?></h2><?php endif; ?>
				<?php if ( '' !== $values['description'] ) : ?><p><?php echo nl2br( esc_html( $values['description'] ) ); ?></p><?php endif; ?>
			</header>
			<div class="aradz-contact-form__card">
				<div class="aradz-contact-form__form-panel">
					<?php echo aradz_contact_form_notice_markup(); // Output is generated from a fixed, escaped status map. ?>
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="aradz-contact-form__fields">
						<input type="hidden" name="action" value="aradz_contact_submit">
						<input type="hidden" name="redirect_to" value="<?php echo esc_url( get_permalink() ); ?>">
						<?php wp_nonce_field( 'aradz_contact_submit', 'aradz_contact_nonce' ); ?>
						<div class="aradz-contact-form__honeypot" aria-hidden="true"><label for="<?php echo esc_attr( $block_id ); ?>-website">Leave this field blank</label><input id="<?php echo esc_attr( $block_id ); ?>-website" type="text" name="company_website" value="" tabindex="-1" autocomplete="off"></div>
						<div class="aradz-contact-form__field"><label for="<?php echo esc_attr( $block_id ); ?>-name"><?php esc_html_e( 'Full Name', 'aradz-themes' ); ?> <span aria-hidden="true">*</span></label><input id="<?php echo esc_attr( $block_id ); ?>-name" type="text" name="full_name" autocomplete="name" maxlength="150" required></div>
						<div class="aradz-contact-form__field"><label for="<?php echo esc_attr( $block_id ); ?>-company"><?php esc_html_e( 'Company Name', 'aradz-themes' ); ?> <span aria-hidden="true">*</span></label><input id="<?php echo esc_attr( $block_id ); ?>-company" type="text" name="company_name" autocomplete="organization" maxlength="180" required></div>
						<div class="aradz-contact-form__field"><label for="<?php echo esc_attr( $block_id ); ?>-email"><?php esc_html_e( 'Email Address', 'aradz-themes' ); ?> <span aria-hidden="true">*</span></label><input id="<?php echo esc_attr( $block_id ); ?>-email" type="email" name="email" autocomplete="email" maxlength="254" required></div>
						<div class="aradz-contact-form__field"><label for="<?php echo esc_attr( $block_id ); ?>-phone"><?php esc_html_e( 'Phone Number', 'aradz-themes' ); ?> <span aria-hidden="true">*</span></label><input id="<?php echo esc_attr( $block_id ); ?>-phone" type="tel" name="phone" autocomplete="tel" maxlength="40" required></div>
						<div class="aradz-contact-form__field is-full"><label for="<?php echo esc_attr( $block_id ); ?>-subject"><?php esc_html_e( 'Subject', 'aradz-themes' ); ?></label><input id="<?php echo esc_attr( $block_id ); ?>-subject" type="text" name="subject" maxlength="200"></div>
						<div class="aradz-contact-form__field is-full"><label for="<?php echo esc_attr( $block_id ); ?>-message"><?php esc_html_e( 'Message', 'aradz-themes' ); ?></label><textarea id="<?php echo esc_attr( $block_id ); ?>-message" name="message" rows="6" maxlength="10000"></textarea></div>
						<?php if ( $ready ) : ?><div class="aradz-contact-form__captcha is-full"><div class="g-recaptcha" data-sitekey="<?php echo esc_attr( $settings['recaptcha_site'] ); ?>"></div></div><?php else : ?><p class="aradz-contact-form__setup is-full"><?php esc_html_e( 'Google reCAPTCHA keys must be added in Aradz Settings → Contact & RFQ Forms before this form can accept submissions.', 'aradz-themes' ); ?></p><?php endif; ?>
						<div class="aradz-contact-form__submit is-full"><button type="submit" <?php disabled( ! $ready ); ?>><?php echo esc_html( $values['buttonText'] ); ?><span aria-hidden="true">→</span></button><small><?php esc_html_e( 'Your information is used only to respond to this inquiry.', 'aradz-themes' ); ?></small></div>
					</form>
				</div>
				<?php if ( '' !== $image ) : ?><figure class="aradz-contact-form__media"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated by escaped WordPress attachment helpers or escaped image attributes. ?><figcaption><?php esc_html_e( 'Jakarta Head Office', 'aradz-themes' ); ?><?php if ( '' !== trim( $brand_name ) ) : ?><span><?php echo esc_html( $brand_name ); ?></span><?php endif; ?></figcaption></figure><?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function aradz_register_contact_form_block() {
	register_block_type( get_theme_file_path( '/blocks/contact-form' ), array( 'render_callback' => 'aradz_render_contact_form_block' ) );
}
add_action( 'init', 'aradz_register_contact_form_block' );

function aradz_contact_form_submission_redirect( $status, $redirect_to ) {
	$url = wp_validate_redirect( $redirect_to, home_url( '/contact/' ) );
	$url = remove_query_arg( 'aradz_contact_status', $url );
	$url = add_query_arg( 'aradz_contact_status', $status, $url ) . '#contact-form';
	wp_safe_redirect( $url );
	exit;
}

function aradz_verify_shared_recaptcha( $token, $secret ) {
	$response = wp_remote_post(
		'https://www.google.com/recaptcha/api/siteverify',
		array(
			'timeout' => 10,
			'body'    => array(
				'secret'   => $secret,
				'response' => $token,
			),
		)
	);
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return false;
	}
	$result = json_decode( wp_remote_retrieve_body( $response ), true );
	$host   = strtolower( (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST ) );
	return is_array( $result ) && ! empty( $result['success'] ) && isset( $result['hostname'] ) && strtolower( (string) $result['hostname'] ) === $host;
}

function aradz_contact_post_value( $key, $max_length, $is_multiline = false ) {
	if ( ! isset( $_POST[ $key ] ) || ! is_scalar( $_POST[ $key ] ) ) {
		return '';
	}
	$raw   = wp_unslash( (string) $_POST[ $key ] );
	$value = $is_multiline ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
	return substr( $value, 0, $max_length );
}

function aradz_handle_contact_form_submission() {
	if ( 'POST' !== strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' ) ) {
		wp_die( esc_html__( 'Invalid request method.', 'aradz-themes' ), '', array( 'response' => 405 ) );
	}
	check_admin_referer( 'aradz_contact_submit', 'aradz_contact_nonce' );
	$redirect_to = isset( $_POST['redirect_to'] ) && is_scalar( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( (string) $_POST['redirect_to'] ) ) : home_url( '/contact/' );
	if ( '' !== aradz_contact_post_value( 'company_website', 255 ) ) {
		aradz_contact_form_submission_redirect( 'success', $redirect_to );
	}
	$fields = array(
		'name'    => aradz_contact_post_value( 'full_name', 150 ),
		'company' => aradz_contact_post_value( 'company_name', 180 ),
		'email'   => sanitize_email( aradz_contact_post_value( 'email', 254 ) ),
		'phone'   => aradz_contact_post_value( 'phone', 40 ),
		'subject' => aradz_contact_post_value( 'subject', 200 ),
		'message' => aradz_contact_post_value( 'message', 10000, true ),
	);
	if ( '' === $fields['name'] || '' === $fields['company'] || ! is_email( $fields['email'] ) || '' === $fields['phone'] ) {
		aradz_contact_form_submission_redirect( 'invalid', $redirect_to );
	}
	$settings = aradz_get_shared_form_settings();
	if ( '' === $settings['recipient_email'] || '' === $settings['recaptcha_site'] || '' === $settings['recaptcha_secret'] ) {
		aradz_contact_form_submission_redirect( 'setup', $redirect_to );
	}
	$token = aradz_contact_post_value( 'g-recaptcha-response', 4096 );
	if ( '' === $token || ! aradz_verify_shared_recaptcha( $token, $settings['recaptcha_secret'] ) ) {
		aradz_contact_form_submission_redirect( 'captcha', $redirect_to );
	}
	$subject     = '' !== $fields['subject'] ? $fields['subject'] : __( 'Website contact inquiry', 'aradz-themes' );
	$reply_name  = str_replace( array( "\r", "\n", '<', '>', '"', ',' ), '', $fields['name'] );
	$body    = implode(
		"\n",
		array(
			__( 'New message from the Garuda Agri contact form', 'aradz-themes' ),
			'',
			__( 'Name:', 'aradz-themes' ) . ' ' . $fields['name'],
			__( 'Company:', 'aradz-themes' ) . ' ' . $fields['company'],
			__( 'Email:', 'aradz-themes' ) . ' ' . $fields['email'],
			__( 'Phone:', 'aradz-themes' ) . ' ' . $fields['phone'],
			__( 'Subject:', 'aradz-themes' ) . ' ' . $subject,
			'',
			__( 'Message:', 'aradz-themes' ),
			$fields['message'],
		)
	);
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $reply_name . ' <' . $fields['email'] . '>' );
	if ( is_email( $settings['cc_email'] ) ) {
		$headers[] = 'Cc: ' . $settings['cc_email'];
	}
	$sent = wp_mail( $settings['recipient_email'], sprintf( '[Garuda Agri] %s', $subject ), $body, $headers );
	aradz_contact_form_submission_redirect( $sent ? 'success' : 'mail', $redirect_to );
}
add_action( 'admin_post_nopriv_aradz_contact_submit', 'aradz_handle_contact_form_submission' );
add_action( 'admin_post_aradz_contact_submit', 'aradz_handle_contact_form_submission' );
