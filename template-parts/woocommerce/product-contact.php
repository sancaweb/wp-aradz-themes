<?php
global $product;

if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
	return;
}

$header_settings = function_exists( 'aradz_get_header_settings' ) ? aradz_get_header_settings() : array();
$whatsapp_number = isset( $header_settings['whatsapp_number'] ) ? preg_replace( '/\D+/', '', (string) $header_settings['whatsapp_number'] ) : '';
$product_name    = $product->get_name();
$message         = sprintf(
	/* translators: %s is the product name. */
	__( 'Hello, I would like to request specifications and a quotation for %s.', 'aradz-themes' ),
	$product_name
);
$whatsapp_url = $whatsapp_number
	? 'https://wa.me/' . rawurlencode( $whatsapp_number ) . '?text=' . rawurlencode( $message )
	: '';
?>
<section class="aradz-product-contact">
	<div class="aradz-product-contact__copy">
		<span class="aradz-product-contact__eyebrow"><?php esc_html_e( 'Trade desk', 'aradz-themes' ); ?></span>
		<h2><?php esc_html_e( 'Need specifications or a quotation?', 'aradz-themes' ); ?></h2>
		<p><?php esc_html_e( 'Share your target grade, volume, and destination port with our export team.', 'aradz-themes' ); ?></p>
	</div>
	<?php if ( $whatsapp_url ) : ?>
		<a class="aradz-product-contact__button" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer">
			<i class="fa-brands fa-whatsapp" aria-hidden="true"></i><?php esc_html_e( 'Request a Quote', 'aradz-themes' ); ?>
		</a>
	<?php endif; ?>
</section>
