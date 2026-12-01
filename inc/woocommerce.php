<?php
/**
 * WooCommerce presentation helpers for the Aradz catalog.
 */

function aradz_woocommerce_prepare_template_hooks() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_action( 'woocommerce_shop_loop_item_title', 'aradz_woocommerce_loop_category_label', 5 );
	add_action( 'woocommerce_after_shop_loop_item_title', 'aradz_woocommerce_loop_description', 8 );
	add_action( 'woocommerce_single_product_summary', 'aradz_woocommerce_single_category_label', 4 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	add_action( 'woocommerce_single_product_summary', 'aradz_woocommerce_single_product_excerpt', 20 );
	add_action( 'woocommerce_single_product_summary', 'aradz_woocommerce_product_description_section', 45 );
	add_filter( 'woocommerce_product_tabs', 'aradz_woocommerce_remove_description_tab', 20 );
}
add_action( 'wp', 'aradz_woocommerce_prepare_template_hooks', 20 );

function aradz_woocommerce_template_include( $template ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return $template;
	}

	if ( is_product() ) {
		$aradz_template = get_theme_file_path( '/woocommerce/single-product.php' );
	} elseif ( is_shop() || is_product_taxonomy() ) {
		$aradz_template = get_theme_file_path( '/woocommerce/archive-product.php' );
	} else {
		return $template;
	}

	return file_exists( $aradz_template ) ? $aradz_template : $template;
}
add_filter( 'template_include', 'aradz_woocommerce_template_include', 99 );

function aradz_woocommerce_product_category_term( $product ) {
	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return null;
	}

	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( ! is_array( $terms ) || ! $terms ) {
		return null;
	}

	$current_term_id = is_product_category() ? absint( get_queried_object_id() ) : 0;
	foreach ( $terms as $term ) {
		if ( $current_term_id === (int) $term->term_id ) {
			return $term;
		}
	}

	return reset( $terms );
}

function aradz_woocommerce_loop_category_label() {
	global $product;
	$term = aradz_woocommerce_product_category_term( $product );

	if ( ! $term ) {
		return;
	}

	printf( '<span class="aradz-product-card__category">%s</span>', esc_html( $term->name ) );
}

function aradz_woocommerce_loop_description() {
	global $product;

	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	$description = $product->get_short_description();
	if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
		$description = $product->get_description();
	}
	$description = wp_trim_words( wp_strip_all_tags( $description ), 18 );

	if ( '' !== $description ) {
		printf( '<span class="aradz-product-card__description">%s</span>', esc_html( $description ) );
	}
}

function aradz_woocommerce_single_category_label() {
	global $product;
	$term = aradz_woocommerce_product_category_term( $product );

	if ( $term ) {
		printf( '<span class="aradz-product-detail__category">%s</span>', esc_html( $term->name ) );
	}
}

function aradz_woocommerce_single_product_excerpt() {
	global $product;

	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	$short_description = $product->get_short_description();
	$full_description  = $product->get_description();

	if ( '' === trim( wp_strip_all_tags( $short_description ) ) || '' === trim( wp_strip_all_tags( $full_description ) ) ) {
		return;
	}

	printf(
		'<div class="woocommerce-product-details__short-description">%s</div>',
		apply_filters( 'the_content', $short_description ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Product content uses WordPress's standard content filters.
	);
}

function aradz_woocommerce_product_description_section( $attributes = array() ) {
	global $product;

	if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
		return;
	}

	$description = $product->get_description();
	if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
		$description = $product->get_short_description();
	}

	if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
		return;
	}

	$attributes = wp_parse_args(
		is_array( $attributes ) ? $attributes : array(),
		array(
			'eyebrow' => __( 'Product information', 'aradz-themes' ),
			'title'   => __( 'Product Description', 'aradz-themes' ),
		)
	);
	$eyebrow = isset( $attributes['eyebrow'] ) && is_scalar( $attributes['eyebrow'] )
		? sanitize_text_field( (string) $attributes['eyebrow'] )
		: __( 'Product information', 'aradz-themes' );
	$title = isset( $attributes['title'] ) && is_scalar( $attributes['title'] )
		? sanitize_text_field( (string) $attributes['title'] )
		: __( 'Product Description', 'aradz-themes' );
	$title_id = wp_unique_id( 'aradz-product-description-title-' );
	?>
	<section class="aradz-product-description"<?php echo '' !== $title ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : ''; ?>>
		<header class="aradz-product-description__heading">
			<?php if ( '' !== $eyebrow ) : ?><span class="aradz-product-description__eyebrow"><?php echo esc_html( $eyebrow ); ?></span><?php endif; ?>
			<?php if ( '' !== $title ) : ?><h2 id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( $title ); ?></h2><?php endif; ?>
		</header>
		<div class="aradz-product-description__content"><?php echo apply_filters( 'the_content', $description ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Product content uses WordPress's standard content filters. ?></div>
	</section>
	<?php
}

function aradz_woocommerce_remove_description_tab( $tabs ) {
	unset( $tabs['description'] );
	return $tabs;
}
