<?php
/**
 * Renders the shared Aradz Gutenberg product layout with live WooCommerce data.
 */

defined( 'ABSPATH' ) || exit;

global $product;
$product = wc_get_product( get_the_ID() );

if ( ! $product ) {
	return;
}

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress generates the password form.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'aradz-product-layout-product', $product ); ?>>
	<?php echo do_blocks( aradz_get_product_layout_content() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic blocks render sanitized WooCommerce product data and escaped template settings. ?>
</div>
<?php
do_action( 'woocommerce_after_single_product' );
