<?php
/**
 * Reusable Product Portfolio block backed by WooCommerce products.
 */

function aradz_product_portfolio_default_attributes() {
	return array(
		'sectionId'             => 'products',
		'eyebrow'               => 'Agricultural Export Catalog',
		'title'                 => 'Our Product Portfolio',
		'description'           => 'Browse our export-ready products from Indonesian agricultural producers.',
		'categoryIds'           => array(),
		'manualProducts'        => array( 'all' => array() ),
		'displayCount'          => 13,
		'orderBy'               => 'menu_order',
		'order'                 => 'ASC',
		'columns'               => 4,
		'showSearch'            => true,
		'searchPlaceholder'     => 'Search products...',
		'showFilters'           => true,
		'allLabel'              => 'All',
		'showBadges'            => true,
		'showDescription'       => true,
		'showProductLink'       => true,
		'productLinkText'       => 'View Product',
		'emptyMessage'          => 'No published WooCommerce products found.',
	);
}

function aradz_sanitize_product_portfolio_attributes( $attributes ) {
	$defaults   = aradz_product_portfolio_default_attributes();
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, $defaults );

	foreach ( array( 'eyebrow', 'title', 'searchPlaceholder', 'allLabel', 'productLinkText', 'emptyMessage' ) as $key ) {
		$values[ $key ] = isset( $attributes[ $key ] ) && is_scalar( $attributes[ $key ] )
			? sanitize_text_field( (string) $attributes[ $key ] )
			: $defaults[ $key ];
	}
	$values['description'] = isset( $attributes['description'] ) && is_scalar( $attributes['description'] )
		? sanitize_textarea_field( (string) $attributes['description'] )
		: $defaults['description'];

	$values['sectionId'] = isset( $attributes['sectionId'] ) && is_scalar( $attributes['sectionId'] )
		? sanitize_html_class( (string) $attributes['sectionId'] )
		: $defaults['sectionId'];
	$values['sectionId'] = '' !== $values['sectionId'] ? $values['sectionId'] : $defaults['sectionId'];

	foreach ( array( 'showSearch', 'showFilters', 'showBadges', 'showDescription', 'showProductLink' ) as $toggle ) {
		$values[ $toggle ] = isset( $attributes[ $toggle ] )
			? rest_sanitize_boolean( $attributes[ $toggle ] )
			: $defaults[ $toggle ];
	}

	$columns         = isset( $attributes['columns'] ) ? absint( $attributes['columns'] ) : $defaults['columns'];
	$values['columns'] = in_array( $columns, array( 2, 3, 4 ), true ) ? $columns : $defaults['columns'];
	$count             = isset( $attributes['displayCount'] ) ? absint( $attributes['displayCount'] ) : $defaults['displayCount'];
	$values['displayCount'] = min( 50, max( 1, $count ) );

	$allowed_order_by  = array( 'menu_order', 'date', 'title', 'popularity', 'rating' );
	$order_by           = isset( $attributes['orderBy'] ) && is_scalar( $attributes['orderBy'] )
		? sanitize_key( (string) $attributes['orderBy'] )
		: $defaults['orderBy'];
	$values['orderBy'] = in_array( $order_by, $allowed_order_by, true ) ? $order_by : $defaults['orderBy'];
	$order             = isset( $attributes['order'] ) && is_scalar( $attributes['order'] )
		? strtoupper( sanitize_text_field( (string) $attributes['order'] ) )
		: $defaults['order'];
	$values['order'] = in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : $defaults['order'];

	$values['categoryIds'] = array();
	if ( isset( $attributes['categoryIds'] ) && is_array( $attributes['categoryIds'] ) ) {
		foreach ( array_slice( $attributes['categoryIds'], 0, 50 ) as $category_id ) {
			$category_id = absint( $category_id );
			$term        = $category_id ? get_term( $category_id, 'product_cat' ) : null;

			if ( $term && ! is_wp_error( $term ) ) {
				$values['categoryIds'][] = $category_id;
			}
		}
		$values['categoryIds'] = array_values( array_unique( $values['categoryIds'] ) );
	}

	$values['manualProducts'] = array( 'all' => array() );
	if ( isset( $attributes['manualProducts'] ) && is_array( $attributes['manualProducts'] ) ) {
		foreach ( $attributes['manualProducts'] as $tab_key => $product_ids ) {
			$tab_key = 'all' === (string) $tab_key ? 'all' : (string) absint( $tab_key );
			if ( 'all' !== $tab_key && ! in_array( absint( $tab_key ), $values['categoryIds'], true ) ) {
				continue;
			}
			if ( ! is_array( $product_ids ) ) {
				continue;
			}

			$values['manualProducts'][ $tab_key ] = array();
			foreach ( array_slice( $product_ids, 0, 50 ) as $product_id ) {
				$product_id = absint( $product_id );
				if ( $product_id && ! in_array( $product_id, $values['manualProducts'][ $tab_key ], true ) ) {
					$values['manualProducts'][ $tab_key ][] = $product_id;
				}
			}
		}
	}

	return $values;
}

function aradz_product_portfolio_get_products( $values ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$query = array(
		'status'     => 'publish',
		'limit'      => $values['displayCount'],
		'orderby'    => $values['orderBy'],
		'order'      => $values['order'],
		'visibility' => 'catalog',
	);
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$query['stock_status'] = 'instock';
	}

	$category_slugs = array();
	foreach ( $values['categoryIds'] as $category_id ) {
		$term = get_term( $category_id, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$category_slugs[] = $term->slug;
		}
	}
	if ( $category_slugs ) {
		$query['category'] = array_values( array_unique( $category_slugs ) );
	}

	$products = wc_get_products( $query );
	return is_array( $products ) ? $products : array();
}

function aradz_product_portfolio_get_manual_products( $values ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$product_ids = isset( $values['manualProducts']['all'] ) ? $values['manualProducts']['all'] : array();
	foreach ( $values['categoryIds'] as $category_id ) {
		$tab_key = (string) $category_id;
		if ( isset( $values['manualProducts'][ $tab_key ] ) ) {
			$product_ids = array_merge( $product_ids, $values['manualProducts'][ $tab_key ] );
		}
	}
	$product_ids = array_values( array_unique( array_map( 'absint', $product_ids ) ) );
	if ( ! $product_ids ) {
		return array();
	}

	$query = array(
		'status'     => 'publish',
		'limit'      => count( $product_ids ),
		'include'    => $product_ids,
		'visibility' => 'catalog',
	);
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$query['stock_status'] = 'instock';
	}

	$queried_products = wc_get_products( $query );
	$product_map      = array();
	foreach ( is_array( $queried_products ) ? $queried_products : array() as $product ) {
		if ( is_object( $product ) && method_exists( $product, 'get_id' ) ) {
			$product_map[ absint( $product->get_id() ) ] = $product;
		}
	}

	$ordered_products = array();
	foreach ( $product_ids as $product_id ) {
		if ( isset( $product_map[ $product_id ] ) ) {
			$ordered_products[] = $product_map[ $product_id ];
		}
	}

	return $ordered_products;
}

function aradz_product_portfolio_category_classes( $category_slug ) {
	$category_slug = sanitize_title( $category_slug );
	if ( preg_match( '/coffee|bean/', $category_slug ) ) {
		return array( 'badge' => 'bg-amber-800', 'accent' => 'text-amber-800' );
	}
	if ( preg_match( '/coconut|copra/', $category_slug ) ) {
		return array( 'badge' => 'bg-emerald-800', 'accent' => 'text-emerald-800' );
	}

	return array( 'badge' => 'bg-brand-red', 'accent' => 'text-brand-red' );
}

function aradz_product_portfolio_product_terms( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! is_array( $terms ) ) {
		return array();
	}

	$categories = array();
	foreach ( $terms as $term ) {
		$term_ids = array_merge( array( (int) $term->term_id ), array_map( 'absint', get_ancestors( $term->term_id, 'product_cat' ) ) );
		foreach ( $term_ids as $term_id ) {
			$category = get_term( $term_id, 'product_cat' );
			if ( $category && ! is_wp_error( $category ) ) {
				$categories[ $category->slug ] = $category;
			}
		}
	}

	return array_values( $categories );
}

function aradz_render_product_portfolio( $attributes = array() ) {
	return aradz_render_product_portfolio_section( $attributes, false );
}

function aradz_render_product_portfolio_manual( $attributes = array() ) {
	return aradz_render_product_portfolio_section( $attributes, true );
}

function aradz_render_product_portfolio_section( $attributes = array(), $manual = false ) {
	$values   = aradz_sanitize_product_portfolio_attributes( $attributes );
	$products = $manual
		? aradz_product_portfolio_get_manual_products( $values )
		: aradz_product_portfolio_get_products( $values );
	$columns  = array(
		2 => 'grid grid-cols-1 sm:grid-cols-2 gap-6',
		3 => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6',
		4 => 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6',
	);
	$cards             = array();
	$filter_categories = array();
	$manual_metadata   = array();

	if ( $manual ) {
		$all_product_ids = isset( $values['manualProducts']['all'] ) ? $values['manualProducts']['all'] : array();
		foreach ( $all_product_ids as $position => $product_id ) {
			$manual_metadata[ $product_id ]['inAll']          = true;
			$manual_metadata[ $product_id ]['orderByTab']['all'] = $position;
		}

		foreach ( $values['categoryIds'] as $category_id ) {
			$category = get_term( $category_id, 'product_cat' );
			if ( ! $category || is_wp_error( $category ) ) {
				continue;
			}
			$filter_categories[ $category->slug ] = $category;
			$tab_key                             = (string) $category_id;
			$product_ids                         = isset( $values['manualProducts'][ $tab_key ] ) ? $values['manualProducts'][ $tab_key ] : array();
			foreach ( $product_ids as $position => $product_id ) {
				$manual_metadata[ $product_id ]['categorySlugs'][]               = $category->slug;
				$manual_metadata[ $product_id ]['categoryNames'][]               = $category->name;
				$manual_metadata[ $product_id ]['orderByTab'][ $category->slug ] = $position;
			}
		}
	}

	foreach ( $products as $product ) {
		if ( ! is_object( $product ) || ! method_exists( $product, 'get_id' ) ) {
			continue;
		}

		$product_id = absint( $product->get_id() );
		$name       = $product->get_name();
		$description = $product->get_short_description();
		if ( '' === trim( wp_strip_all_tags( $description ) ) ) {
			$description = $product->get_description();
		}
		$description = wp_trim_words( wp_strip_all_tags( $description ), 20 );
		$categories  = aradz_product_portfolio_product_terms( $product_id );
		$category_slugs = array();
		$category_names = array();
		foreach ( $categories as $category ) {
			$category_slugs[] = $category->slug;
			$category_names[] = $category->name;
			if ( ! $manual ) {
				$filter_categories[ $category->slug ] = $category;
			}
		}
		$filter_slugs = $category_slugs;
		$in_all       = true;
		$order_by_tab = array();
		if ( $manual ) {
			$product_metadata = isset( $manual_metadata[ $product_id ] ) ? $manual_metadata[ $product_id ] : array();
			$filter_slugs     = isset( $product_metadata['categorySlugs'] ) ? array_values( array_unique( $product_metadata['categorySlugs'] ) ) : array();
			$in_all           = ! empty( $product_metadata['inAll'] );
			$order_by_tab     = isset( $product_metadata['orderByTab'] ) ? $product_metadata['orderByTab'] : array();
		}
		$search_category_names = $manual && isset( $product_metadata['categoryNames'] )
			? array_merge( $category_names, $product_metadata['categoryNames'] )
			: $category_names;

		$sku       = $product->get_sku();
		$image_id  = absint( $product->get_image_id() );
		$image_html = $image_id
			? wp_get_attachment_image(
				$image_id,
				'woocommerce_thumbnail',
				false,
				array(
					'class'   => 'w-full h-full object-cover group-hover:scale-105 transition duration-500',
					'loading' => 'lazy',
					'alt'     => $name,
				)
			)
			: '';
		if ( ! $image_html ) {
			$image_html = '';
		}

		$cards[] = array(
			'name'           => $name,
			'permalink'      => $product->get_permalink(),
			'description'    => $description,
			'categorySlugs'  => array_values( array_unique( $category_slugs ) ),
			'filterSlugs'    => $filter_slugs,
			'inAll'          => $in_all,
			'orderByTab'     => $order_by_tab,
			'categoryNames'  => array_values( array_unique( $category_names ) ),
			'searchText'     => trim( implode( ' ', array_filter( array_merge( array( $name, $sku, $description ), $search_category_names ) ) ) ),
			'imageHtml'      => $image_html,
		);
	}

	if ( $filter_categories ) {
		uasort(
			$filter_categories,
			static function ( $left, $right ) {
				return strcasecmp( $left->name, $right->name );
			}
		);
	}

	$search_id      = 'aradz-product-search-' . wp_unique_id();
	$empty_message  = function_exists( 'wc_get_products' )
		? $values['emptyMessage']
		: __( 'Activate WooCommerce to display products in this section.', 'aradz-themes' );

	ob_start();
	?>
<section id="<?php echo esc_attr( $values['sectionId'] ); ?>" class="py-20 bg-brand-cream" data-aradz-product-portfolio data-manual-order="<?php echo $manual ? 'true' : 'false'; ?>">
	<div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-8">
		<div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8 mb-12">
			<div class="max-w-xl">
				<span class="text-brand-red font-bold tracking-wider uppercase text-xs"><?php echo esc_html( $values['eyebrow'] ); ?></span>
				<h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2"><?php echo esc_html( $values['title'] ); ?></h2>
				<p class="text-slate-500 mt-3"><?php echo esc_html( $values['description'] ); ?></p>
			</div>
			<div class="flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
				<?php if ( $values['showSearch'] ) : ?>
					<div class="relative w-full sm:w-80">
						<label class="screen-reader-text" for="<?php echo esc_attr( $search_id ); ?>"><?php esc_html_e( 'Search products', 'aradz-themes' ); ?></label>
						<i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-slate-400" aria-hidden="true"></i>
						<input type="search" id="<?php echo esc_attr( $search_id ); ?>" data-product-search placeholder="<?php echo esc_attr( $values['searchPlaceholder'] ); ?>" class="pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-brand-red w-full bg-white shadow-sm">
					</div>
				<?php endif; ?>
				<?php if ( $values['showFilters'] && ( $filter_categories || $manual ) ) : ?>
					<div class="flex flex-wrap gap-1 bg-white p-1 rounded-xl border border-slate-200 shadow-sm" role="group" aria-label="<?php esc_attr_e( 'Filter products by category', 'aradz-themes' ); ?>">
						<button type="button" data-cat="all" class="cat-btn active px-4 py-2 rounded-lg text-sm font-bold bg-brand-red text-white"><?php echo esc_html( $values['allLabel'] ); ?></button>
						<?php foreach ( $filter_categories as $category ) : ?>
							<button type="button" data-cat="<?php echo esc_attr( $category->slug ); ?>" class="cat-btn px-4 py-2 rounded-lg text-sm font-bold text-slate-600 hover:text-brand-red"><?php echo esc_html( $category->name ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="<?php echo esc_attr( $columns[ $values['columns'] ] ); ?>" data-product-grid>
			<?php foreach ( $cards as $card_index => $card ) : ?>
				<?php
				$category_name  = isset( $card['categoryNames'][0] ) ? $card['categoryNames'][0] : '';
				$category_slug  = isset( $card['categorySlugs'][0] ) ? $card['categorySlugs'][0] : '';
				$category_style = aradz_product_portfolio_category_classes( $category_slug );
				?>
				<article class="product-card bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition overflow-hidden group" data-category="<?php echo esc_attr( implode( ' ', $card['filterSlugs'] ) ); ?>" data-in-all="<?php echo $card['inAll'] ? '1' : '0'; ?>" data-order-by-tab="<?php echo esc_attr( wp_json_encode( $card['orderByTab'] ) ); ?>" data-original-order="<?php echo esc_attr( $card_index ); ?>" data-name="<?php echo esc_attr( strtolower( $card['searchText'] ) ); ?>">
					<a href="<?php echo esc_url( $card['permalink'] ); ?>" class="block relative h-56 bg-slate-100 overflow-hidden" aria-label="<?php echo esc_attr( sprintf( __( 'View %s', 'aradz-themes' ), $card['name'] ) ); ?>">
						<?php if ( '' !== $card['imageHtml'] ) : ?>
							<?php echo $card['imageHtml']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated by wp_get_attachment_image(). ?>
						<?php else : ?>
							<span class="w-full h-full flex items-center justify-center text-slate-300"><i class="fa-solid fa-leaf text-4xl" aria-hidden="true"></i></span>
						<?php endif; ?>
						<?php if ( $values['showBadges'] && '' !== $category_name ) : ?>
							<span class="absolute top-3 left-3 <?php echo esc_attr( $category_style['badge'] ); ?> text-white text-[10px] font-bold px-2.5 py-1 rounded-md"><?php echo esc_html( $category_name ); ?></span>
						<?php endif; ?>
					</a>
					<div class="p-5">
						<h3 class="text-xl font-bold text-slate-900"><a href="<?php echo esc_url( $card['permalink'] ); ?>" class="hover:text-brand-red"><?php echo esc_html( $card['name'] ); ?></a></h3>
						<?php if ( $values['showDescription'] && '' !== $card['description'] ) : ?><p class="text-slate-500 text-xs mt-2"><?php echo esc_html( $card['description'] ); ?></p><?php endif; ?>
						<?php if ( $values['showProductLink'] ) : ?>
							<div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
								<a href="<?php echo esc_url( $card['permalink'] ); ?>" class="text-xs font-bold <?php echo esc_attr( $category_style['accent'] ); ?> hover:underline"><?php echo esc_html( $values['productLinkText'] ); ?> &rarr;</a>
							</div>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php if ( empty( $cards ) ) : ?><p class="mt-6 text-sm text-slate-500" data-product-empty><?php echo esc_html( $empty_message ); ?></p><?php else : ?><p class="mt-6 hidden text-sm text-slate-500" data-product-empty><?php echo esc_html( $empty_message ); ?></p><?php endif; ?>
	</div>
</section>
	<?php
	return ob_get_clean();
}

function aradz_register_product_portfolio_block() {
	$asset_path = get_theme_file_path( '/blocks/product-portfolio/index.asset.php' );
	$asset      = file_exists( $asset_path ) ? require $asset_path : array();
	$dependencies = isset( $asset['dependencies'] ) && is_array( $asset['dependencies'] ) ? $asset['dependencies'] : array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' );
	$version      = isset( $asset['version'] ) ? $asset['version'] : wp_get_theme()->get( 'Version' );
	$manual_asset_path = get_theme_file_path( '/blocks/product-portfolio-manual/index.asset.php' );
	$manual_asset      = file_exists( $manual_asset_path ) ? require $manual_asset_path : array();
	$manual_dependencies = isset( $manual_asset['dependencies'] ) && is_array( $manual_asset['dependencies'] ) ? $manual_asset['dependencies'] : $dependencies;
	$manual_version      = isset( $manual_asset['version'] ) ? $manual_asset['version'] : $version;

	wp_register_script(
		'aradz-product-portfolio-editor',
		get_theme_file_uri( '/blocks/product-portfolio/index.js' ),
		$dependencies,
		$version,
		true
	);
	wp_register_script(
		'aradz-product-portfolio-manual-editor',
		get_theme_file_uri( '/blocks/product-portfolio-manual/index.js' ),
		$manual_dependencies,
		$manual_version,
		true
	);

	$category_terms = taxonomy_exists( 'product_cat' )
		? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'orderby' => 'name', 'order' => 'ASC' ) )
		: array();
	$editor_categories = array();
	if ( is_array( $category_terms ) ) {
		foreach ( $category_terms as $term ) {
			$editor_categories[] = array( 'id' => (int) $term->term_id, 'name' => $term->name );
		}
	}
	wp_localize_script( 'aradz-product-portfolio-editor', 'aradzProductPortfolioEditorData', array( 'categories' => $editor_categories ) );

	register_block_type(
		get_theme_file_path( '/blocks/product-portfolio' ),
		array( 'render_callback' => 'aradz_render_product_portfolio' )
	);
	register_block_type(
		get_theme_file_path( '/blocks/product-portfolio-manual' ),
		array( 'render_callback' => 'aradz_render_product_portfolio_manual' )
	);
}
add_action( 'init', 'aradz_register_product_portfolio_block' );

function aradz_localize_product_portfolio_manual_editor_data() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->base, array( 'post', 'post-new' ), true ) ) {
		return;
	}

	$category_terms = taxonomy_exists( 'product_cat' )
		? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'orderby' => 'name', 'order' => 'ASC' ) )
		: array();
	$categories = array();
	if ( is_array( $category_terms ) ) {
		foreach ( $category_terms as $term ) {
			$categories[] = array( 'id' => (int) $term->term_id, 'name' => $term->name );
		}
	}

	$products = array();
	if ( function_exists( 'wc_get_products' ) ) {
		$query = array(
			'status'     => 'publish',
			'limit'      => -1,
			'orderby'    => 'title',
			'order'      => 'ASC',
			'visibility' => 'catalog',
		);
		if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
			$query['stock_status'] = 'instock';
		}

		$catalog_products = wc_get_products( $query );
		foreach ( is_array( $catalog_products ) ? $catalog_products : array() as $product ) {
			if ( ! is_object( $product ) || ! method_exists( $product, 'get_id' ) || ( method_exists( $product, 'is_type' ) && $product->is_type( 'variation' ) ) ) {
				continue;
			}
			$products[] = array(
				'id'   => absint( $product->get_id() ),
				'name' => $product->get_name(),
				'sku'  => $product->get_sku(),
			);
		}
	}

	wp_localize_script(
		'aradz-product-portfolio-manual-editor',
		'aradzProductPortfolioManualEditorData',
		array(
			'categories' => $categories,
			'products'   => $products,
		)
	);
}
add_action( 'enqueue_block_editor_assets', 'aradz_localize_product_portfolio_manual_editor_data', 20 );

function aradz_page_has_product_portfolio_block( $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_queried_object_id();
	if ( ! $post_id ) {
		return false;
	}

	$content = get_post_field( 'post_content', $post_id );
	return is_string( $content ) && (
		has_block( 'aradz/product-portfolio', $content ) ||
		has_block( 'aradz/product-portfolio-manual', $content )
	);
}
