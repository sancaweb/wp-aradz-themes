<?php
/**
 * Global Gutenberg template editor for WooCommerce single-product pages.
 */

function aradz_product_detail_default_inner_content() {
	return <<<'BLOCKS'
<!-- wp:columns {"className":"aradz-product-template__columns"} -->
<div class="wp-block-columns aradz-product-template__columns"><!-- wp:column {"className":"aradz-product-template__gallery-column"} -->
<div class="wp-block-column aradz-product-template__gallery-column"><!-- wp:aradz/product-gallery /--></div>
<!-- /wp:column -->

<!-- wp:column {"className":"aradz-product-template__details-column"} -->
<div class="wp-block-column aradz-product-template__details-column"><!-- wp:aradz/product-summary /-->

<!-- wp:aradz/product-description {"eyebrow":"Product information","title":"Product Description"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:aradz/product-related {"heading":"Related Products","limit":4,"columns":4} /-->

<!-- wp:aradz/product-contact {"eyebrow":"Trade desk","heading":"Need specifications or a quotation?","description":"Share your target grade, volume, and destination port with our export team.","buttonText":"Request a Quote","buttonUrl":""} /-->
BLOCKS;
}

function aradz_product_detail_default_template_content() {
	return "<!-- wp:aradz/product-layout {\"layout\":\"gallery-left\"} -->\n" . aradz_product_detail_default_inner_content() . "\n<!-- /wp:aradz/product-layout -->";
}

function aradz_register_product_layout_post_type() {
	register_post_type(
		'aradz_product_layout',
		array(
			'labels'              => array(
				'name'          => __( 'Product Detail Layouts', 'aradz-themes' ),
				'singular_name' => __( 'Product Detail Layout', 'aradz-themes' ),
				'edit_item'     => __( 'Edit Product Detail Layout', 'aradz-themes' ),
				'not_found'     => __( 'Product detail layout not found.', 'aradz-themes' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => false,
			'show_in_rest'        => true,
			'query_var'           => false,
			'rewrite'             => false,
			'supports'            => array( 'title', 'editor', 'revisions' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'aradz_register_product_layout_post_type', 5 );

function aradz_get_product_layout_post_id() {
	$post_id = absint( get_option( 'aradz_product_layout_id', 0 ) );
	$post    = $post_id ? get_post( $post_id ) : null;

	if ( $post && 'aradz_product_layout' === $post->post_type ) {
		return $post_id;
	}

	$existing = get_posts(
		array(
			'post_type'        => 'aradz_product_layout',
			'post_status'      => array( 'publish', 'draft', 'private' ),
			'posts_per_page'   => 1,
			'orderby'          => 'ID',
			'order'            => 'ASC',
			'no_found_rows'    => true,
			'suppress_filters' => true,
		)
	);

	if ( $existing ) {
		$post_id = (int) $existing[0]->ID;
		update_option( 'aradz_product_layout_id', $post_id, false );
		return $post_id;
	}

	return 0;
}

function aradz_ensure_product_layout_post() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return 0;
	}

	$post_id = aradz_get_product_layout_post_id();
	if ( $post_id ) {
		return $post_id;
	}

	$post_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'aradz_product_layout',
				'post_status'  => 'publish',
				'post_title'   => __( 'Global Product Detail Layout', 'aradz-themes' ),
				'post_content' => aradz_product_detail_default_template_content(),
			)
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return 0;
	}

	update_option( 'aradz_product_layout_id', (int) $post_id, false );
	return (int) $post_id;
}
add_action( 'admin_init', 'aradz_ensure_product_layout_post', 20 );

function aradz_get_product_layout_content() {
	$post_id = aradz_get_product_layout_post_id();
	$post    = $post_id ? get_post( $post_id ) : null;

	if ( $post && 'publish' === $post->post_status && '' !== trim( $post->post_content ) ) {
		return $post->post_content;
	}

	return aradz_product_detail_default_template_content();
}

function aradz_render_product_layout_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to edit the product layout.', 'aradz-themes' ) );
	}

	$post_id   = aradz_ensure_product_layout_post();
	$edit_link = $post_id ? get_edit_post_link( $post_id, 'raw' ) : '';
	$preview_url = '';
	if ( function_exists( 'wc_get_products' ) ) {
		$preview_products = wc_get_products(
			array(
				'status'  => 'publish',
				'limit'   => 1,
				'orderby' => 'title',
				'order'   => 'ASC',
			)
		);
		if ( $preview_products ) {
			$preview_url = $preview_products[0]->get_permalink();
		}
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Product Detail Layout', 'aradz-themes' ); ?></h1>
		<p><?php esc_html_e( 'This Gutenberg template controls the shared layout for all WooCommerce product detail pages. Product-specific content remains in each WooCommerce product.', 'aradz-themes' ); ?></p>
		<?php if ( $edit_link ) : ?>
			<p><a class="button button-primary" href="<?php echo esc_url( $edit_link ); ?>"><?php esc_html_e( 'Open Gutenberg editor', 'aradz-themes' ); ?></a></p>
		<?php else : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'The product layout could not be initialized. Please reload this page or check the PHP error log.', 'aradz-themes' ); ?></p></div>
		<?php endif; ?>
		<div class="card" style="max-width: 820px; padding: 8px 20px;">
			<h2><?php esc_html_e( 'Available dynamic blocks', 'aradz-themes' ); ?></h2>
			<p><?php esc_html_e( 'Use the Aradz Product blocks for the product gallery, product summary, full description, related products, and contact section. Arrange them with Columns and Group blocks. The blocks load their product data automatically on each product page.', 'aradz-themes' ); ?></p>
			<p><?php esc_html_e( 'The starting layout places the gallery on the left and the product summary and description on the right. Related products and the contact section follow below. Use List View to move blocks and the settings sidebar to adjust each block.', 'aradz-themes' ); ?></p>
			<?php if ( $preview_url ) : ?>
				<p><a class="button" href="<?php echo esc_url( $preview_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Preview a product page', 'aradz-themes' ); ?></a> <span class="description"><?php esc_html_e( 'The preview opens the first published product. Save the template before refreshing it.', 'aradz-themes' ); ?></span></p>
			<?php else : ?>
				<p class="description"><?php esc_html_e( 'Publish a WooCommerce product to preview the layout.', 'aradz-themes' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

function aradz_add_product_layout_settings_page() {
	add_submenu_page(
		'aradz-settings',
		__( 'Product Detail Layout', 'aradz-themes' ),
		__( 'Product Detail Layout', 'aradz-themes' ),
		'manage_options',
		'aradz-product-detail-layout',
		'aradz_render_product_layout_settings_page'
	);
}
add_action( 'admin_menu', 'aradz_add_product_layout_settings_page', 30 );

function aradz_register_product_layout_block_category( $categories, $editor_context ) {
	if ( isset( $editor_context->post ) && 'aradz_product_layout' === $editor_context->post->post_type ) {
		$categories[] = array(
			'slug'  => 'aradz-product-detail',
			'title' => __( 'Aradz Product', 'aradz-themes' ),
		);
	}

	return $categories;
}
add_filter( 'block_categories_all', 'aradz_register_product_layout_block_category', 10, 2 );

function aradz_product_layout_block_definitions() {
	return array(
		'aradz/product-layout' => array(
			'attributes'      => array(
				'layout' => array( 'type' => 'string', 'default' => 'gallery-left' ),
			),
			'render_callback' => 'aradz_render_product_layout_block',
		),
		'aradz/product-gallery' => array(
			'attributes'      => array(),
			'render_callback' => 'aradz_render_product_gallery_block',
		),
		'aradz/product-summary' => array(
			'attributes'      => array(
				'showCategory'          => array( 'type' => 'boolean', 'default' => true ),
				'showTitle'             => array( 'type' => 'boolean', 'default' => true ),
				'showRating'            => array( 'type' => 'boolean', 'default' => true ),
				'showPrice'             => array( 'type' => 'boolean', 'default' => true ),
				'showShortDescription'  => array( 'type' => 'boolean', 'default' => true ),
				'showAddToCart'         => array( 'type' => 'boolean', 'default' => true ),
				'showMeta'              => array( 'type' => 'boolean', 'default' => true ),
			),
			'render_callback' => 'aradz_render_product_summary_block',
		),
		'aradz/product-description' => array(
			'attributes'      => array(
				'eyebrow' => array( 'type' => 'string', 'default' => 'Product information' ),
				'title'   => array( 'type' => 'string', 'default' => 'Product Description' ),
			),
			'render_callback' => 'aradz_render_product_description_block',
		),
		'aradz/product-related' => array(
			'attributes'      => array(
				'heading' => array( 'type' => 'string', 'default' => 'Related Products' ),
				'limit'   => array( 'type' => 'number', 'default' => 4 ),
				'columns' => array( 'type' => 'number', 'default' => 4 ),
			),
			'render_callback' => 'aradz_render_product_related_block',
		),
		'aradz/product-contact' => array(
			'attributes'      => array(
				'eyebrow'     => array( 'type' => 'string', 'default' => 'Trade desk' ),
				'heading'     => array( 'type' => 'string', 'default' => 'Need specifications or a quotation?' ),
				'description' => array( 'type' => 'string', 'default' => 'Share your target grade, volume, and destination port with our export team.' ),
				'buttonText'  => array( 'type' => 'string', 'default' => 'Request a Quote' ),
				'buttonUrl'   => array( 'type' => 'string', 'default' => '' ),
			),
			'render_callback' => 'aradz_render_product_contact_block',
		),
	);
}

function aradz_register_product_layout_blocks() {
	$version = wp_get_theme()->get( 'Version' );
	$block_supports = array(
		'html'      => false,
		'color'     => array( 'text' => true, 'background' => true ),
		'spacing'   => array( 'margin' => true, 'padding' => true ),
		'border'    => array( 'color' => true, 'radius' => true, 'width' => true ),
		'typography' => array( 'fontSize' => true, 'lineHeight' => true, 'textAlign' => true ),
	);
	wp_register_script(
		'aradz-product-layout-editor',
		get_theme_file_uri( '/assets/js/product-detail-template.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		$version,
		true
	);
	wp_register_style(
		'aradz-product-layout-editor-style',
		get_theme_file_uri( '/assets/css/product-detail-editor.css' ),
		array(),
		$version
	);

	foreach ( aradz_product_layout_block_definitions() as $block_name => $definition ) {
		register_block_type(
			$block_name,
			array(
				'api_version'    => 2,
				'attributes'     => $definition['attributes'],
				'editor_script'  => 'aradz-product-layout-editor',
				'editor_style'   => 'aradz-product-layout-editor-style',
				'render_callback' => $definition['render_callback'],
				'supports'       => $block_supports,
			)
		);
	}
}
add_action( 'init', 'aradz_register_product_layout_blocks', 20 );

function aradz_product_layout_current_product() {
	global $product;

	if ( class_exists( 'WC_Product' ) && $product instanceof WC_Product ) {
		return $product;
	}

	$product_id = is_singular( 'product' ) ? absint( get_queried_object_id() ) : 0;
	if ( ! $product_id && isset( $GLOBALS['post']->ID ) && 'product' === get_post_type( $GLOBALS['post']->ID ) ) {
		$product_id = absint( $GLOBALS['post']->ID );
	}

	if ( $product_id && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( $product_id );
		return $product;
	}

	return null;
}

function aradz_product_layout_wrap_block( $content, $class_name, $tag_name = 'div' ) {
	return sprintf(
		'<%1$s %2$s>%3$s</%1$s>',
		tag_escape( $tag_name ),
		get_block_wrapper_attributes( array( 'class' => $class_name ) ),
		$content
	);
}

function aradz_product_detail_attribute_text( $attributes, $key, $default = '' ) {
	$value = isset( $attributes[ $key ] ) && is_scalar( $attributes[ $key ] )
		? (string) $attributes[ $key ]
		: (string) $default;

	return sanitize_text_field( $value );
}

function aradz_render_product_layout_block( $attributes, $content ) {
	$layouts = array( 'gallery-left', 'gallery-right', 'stacked' );
	$layout  = isset( $attributes['layout'] ) ? sanitize_key( $attributes['layout'] ) : 'gallery-left';
	$layout  = in_array( $layout, $layouts, true ) ? $layout : 'gallery-left';

	if ( '' === trim( $content ) ) {
		$content = do_blocks( aradz_product_detail_default_inner_content() );
	}

	return aradz_product_layout_wrap_block( $content, 'aradz-product-layout is-layout-' . $layout, 'div' );
}

function aradz_render_product_gallery_block() {
	if ( ! aradz_product_layout_current_product() || ! function_exists( 'woocommerce_show_product_images' ) ) {
		return '';
	}

	ob_start();
	woocommerce_show_product_images();
	$gallery = ob_get_clean();

	return aradz_product_layout_wrap_block( $gallery, 'aradz-product-gallery', 'div' );
}

function aradz_render_product_summary_block( $attributes ) {
	if ( ! aradz_product_layout_current_product() ) {
		return '';
	}

	$defaults = array(
		'showCategory'         => true,
		'showTitle'            => true,
		'showRating'           => true,
		'showPrice'            => true,
		'showShortDescription' => true,
		'showAddToCart'        => true,
		'showMeta'             => true,
	);
	$settings = wp_parse_args( is_array( $attributes ) ? $attributes : array(), $defaults );
	foreach ( array_keys( $defaults ) as $setting ) {
		$settings[ $setting ] = rest_sanitize_boolean( $settings[ $setting ] );
	}
	$parts    = array(
		'showCategory'         => 'aradz_woocommerce_single_category_label',
		'showTitle'            => 'woocommerce_template_single_title',
		'showRating'           => 'woocommerce_template_single_rating',
		'showPrice'            => 'woocommerce_template_single_price',
		'showShortDescription' => 'aradz_woocommerce_single_product_excerpt',
		'showAddToCart'        => 'woocommerce_template_single_add_to_cart',
		'showMeta'             => 'woocommerce_template_single_meta',
	);

	ob_start();
	echo '<div class="summary entry-summary">';
	foreach ( $parts as $setting => $callback ) {
		if ( ! empty( $settings[ $setting ] ) && function_exists( $callback ) ) {
			call_user_func( $callback );
		}
	}
	echo '</div>';
	$summary = ob_get_clean();

	return aradz_product_layout_wrap_block( $summary, 'aradz-product-summary', 'div' );
}

function aradz_render_product_description_block( $attributes ) {
	if ( ! aradz_product_layout_current_product() || ! function_exists( 'aradz_woocommerce_product_description_section' ) ) {
		return '';
	}

	ob_start();
	aradz_woocommerce_product_description_section( is_array( $attributes ) ? $attributes : array() );
	$description = ob_get_clean();

	return '' !== trim( $description )
		? aradz_product_layout_wrap_block( $description, 'aradz-product-description-block', 'div' )
		: '';
}

function aradz_render_product_related_block( $attributes ) {
	if ( ! aradz_product_layout_current_product() || ! function_exists( 'woocommerce_related_products' ) ) {
		return '';
	}

	$attributes = is_array( $attributes ) ? $attributes : array();
	$heading    = isset( $attributes['heading'] ) && is_scalar( $attributes['heading'] ) ? sanitize_text_field( (string) $attributes['heading'] ) : '';
	$limit      = isset( $attributes['limit'] ) ? absint( $attributes['limit'] ) : 4;
	$columns    = isset( $attributes['columns'] ) ? absint( $attributes['columns'] ) : 4;
	$limit      = min( 12, max( 1, $limit ) );
	$columns    = min( 4, max( 1, $columns ) );
	$heading_filter = static function ( $default_heading ) use ( $heading ) {
		return '' !== $heading ? $heading : $default_heading;
	};

	add_filter( 'woocommerce_product_related_products_heading', $heading_filter, 99 );
	ob_start();
	try {
		woocommerce_related_products(
			array(
				'posts_per_page' => $limit,
				'columns'        => $columns,
				'orderby'        => 'rand',
			)
		);
		$related = ob_get_clean();
	} finally {
		remove_filter( 'woocommerce_product_related_products_heading', $heading_filter, 99 );
	}

	return aradz_product_layout_wrap_block( $related, 'aradz-product-related-block', 'div' );
}

function aradz_render_product_contact_block( $attributes ) {
	$product = aradz_product_layout_current_product();
	if ( ! $product ) {
		return '';
	}

	$defaults   = array(
		'eyebrow'     => 'Trade desk',
		'heading'     => 'Need specifications or a quotation?',
		'description' => 'Share your target grade, volume, and destination port with our export team.',
		'buttonText'  => 'Request a Quote',
		'buttonUrl'   => '',
	);
	$attributes  = wp_parse_args( is_array( $attributes ) ? $attributes : array(), $defaults );
	$eyebrow     = aradz_product_detail_attribute_text( $attributes, 'eyebrow', $defaults['eyebrow'] );
	$heading     = aradz_product_detail_attribute_text( $attributes, 'heading', $defaults['heading'] );
	$description = isset( $attributes['description'] ) && is_scalar( $attributes['description'] )
		? sanitize_textarea_field( (string) $attributes['description'] )
		: $defaults['description'];
	$button_text = aradz_product_detail_attribute_text( $attributes, 'buttonText', $defaults['buttonText'] );
	$button_url  = isset( $attributes['buttonUrl'] ) && is_scalar( $attributes['buttonUrl'] )
		? esc_url( (string) $attributes['buttonUrl'], array( 'http', 'https', 'mailto', 'tel' ) )
		: '';

	if ( '' === $button_url ) {
		$header_settings = function_exists( 'aradz_get_header_settings' ) ? aradz_get_header_settings() : array();
		$whatsapp_number = isset( $header_settings['whatsapp_number'] ) ? preg_replace( '/\D+/', '', (string) $header_settings['whatsapp_number'] ) : '';
		if ( $whatsapp_number ) {
			$message    = sprintf( __( 'Hello, I would like to request specifications and a quotation for %s.', 'aradz-themes' ), $product->get_name() );
			$button_url = 'https://wa.me/' . rawurlencode( $whatsapp_number ) . '?text=' . rawurlencode( $message );
		}
	}
	$button_icon = 0 === strpos( $button_url, 'https://wa.me/' ) ? 'fa-brands fa-whatsapp' : 'fa-solid fa-paper-plane';

	ob_start();
	?>
	<section class="aradz-product-contact">
		<div class="aradz-product-contact__copy">
			<?php if ( '' !== $eyebrow ) : ?><span class="aradz-product-contact__eyebrow"><?php echo esc_html( $eyebrow ); ?></span><?php endif; ?>
			<?php if ( '' !== $heading ) : ?><h2><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
			<?php if ( '' !== $description ) : ?><p><?php echo nl2br( esc_html( $description ) ); ?></p><?php endif; ?>
		</div>
		<?php if ( '' !== $button_url && '' !== $button_text ) : ?>
			<a class="aradz-product-contact__button" href="<?php echo esc_url( $button_url ); ?>"<?php echo 0 === strpos( $button_url, 'https://wa.me/' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
				<i class="<?php echo esc_attr( $button_icon ); ?>" aria-hidden="true"></i><?php echo esc_html( $button_text ); ?>
			</a>
		<?php endif; ?>
	</section>
	<?php
	$contact = ob_get_clean();

	return aradz_product_layout_wrap_block( $contact, 'aradz-product-contact-block', 'div' );
}
