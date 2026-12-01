<?php
/**
 * Aradz single-product shell. A shared Gutenberg template arranges the
 * dynamic WooCommerce product blocks rendered by content-single-product.php.
 */

defined( 'ABSPATH' ) || exit;

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

get_header();
?>
<div class="aradz-single-product-page">
	<div class="aradz-single-product-page__inner">
		<?php do_action( 'woocommerce_before_main_content' ); ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<?php wc_get_template_part( 'content', 'single-product' ); ?>
		<?php endwhile; ?>
		<?php do_action( 'woocommerce_after_main_content' ); ?>
	</div>
</div>
<?php
get_footer();
