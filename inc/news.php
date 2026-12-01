<?php
/**
 * News archive block and editorial templates for WordPress posts.
 */

function aradz_news_category_terms() {
	$terms = get_categories(
		array(
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	return array_values(
		array_filter(
			$terms,
			static function ( $term ) {
				return 0 === stripos( $term->name, 'News:' ) || 0 === stripos( $term->slug, 'news-' );
			}
		)
	);
}

function aradz_news_category_label( $term ) {
	$name = $term instanceof WP_Term ? $term->name : '';
	$name = preg_replace( '/^News:\s*/i', '', $name );
	return '' !== $name ? $name : __( 'News', 'aradz-themes' );
}

function aradz_news_post_categories( $post_id ) {
	$news_term_ids = wp_list_pluck( aradz_news_category_terms(), 'term_id' );
	$terms         = get_the_category( $post_id );
	$terms         = is_array( $terms ) ? $terms : array();

	return array_values(
		array_filter(
			$terms,
			static function ( $term ) use ( $news_term_ids ) {
				return in_array( (int) $term->term_id, array_map( 'intval', $news_term_ids ), true );
			}
		)
	);
}

function aradz_news_excerpt( $post_id, $word_count = 30 ) {
	$excerpt = trim( (string) get_post_field( 'post_excerpt', $post_id ) );
	$content = '' !== $excerpt ? $excerpt : (string) get_post_field( 'post_content', $post_id );
	$content = preg_replace( '/\[\/?fusion_[^\]]*\]/i', ' ', $content );
	$content = strip_shortcodes( $content );
	$content = preg_replace( '/\[[^\]]*\]/', ' ', $content );
	$content = html_entity_decode( wp_strip_all_tags( $content ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$content = preg_replace( '/\s+/u', ' ', $content );
	$content = trim( $content );

	return '' !== $content ? wp_trim_words( $content, absint( $word_count ), '…' ) : '';
}

function aradz_news_render_category_chips( $active_term_id = 0, $category_order = array() ) {
	$terms         = aradz_news_category_terms();
	$category_order = is_array( $category_order ) ? array_map( 'absint', $category_order ) : array();
	$term_ranks    = array_flip( $category_order );
	$news_page     = get_page_by_path( 'news' );
	$all_news_url  = $news_page ? get_permalink( $news_page->ID ) : home_url( '/news/' );
	usort(
		$terms,
		static function ( $left, $right ) use ( $term_ranks ) {
			$left_id  = (int) $left->term_id;
			$right_id = (int) $right->term_id;
			$left_rank  = isset( $term_ranks[ $left_id ] ) ? $term_ranks[ $left_id ] : PHP_INT_MAX;
			$right_rank = isset( $term_ranks[ $right_id ] ) ? $term_ranks[ $right_id ] : PHP_INT_MAX;

			if ( $left_rank === $right_rank ) {
				return strcasecmp( $left->name, $right->name );
			}

			return $left_rank < $right_rank ? -1 : 1;
		}
	);
	?>
	<nav class="aradz-news__categories" aria-label="<?php esc_attr_e( 'Filter news by category', 'aradz-themes' ); ?>">
		<a class="aradz-news__category-chip<?php echo $active_term_id ? '' : ' is-active'; ?>" href="<?php echo esc_url( $all_news_url ); ?>"><?php esc_html_e( 'All News', 'aradz-themes' ); ?></a>
		<?php foreach ( $terms as $term ) : ?>
			<a class="aradz-news__category-chip<?php echo (int) $active_term_id === (int) $term->term_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $term->term_id ) ); ?>"><?php echo esc_html( aradz_news_category_label( $term ) ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

function aradz_news_render_category_badges( $post_id ) {
	$terms = aradz_news_post_categories( $post_id );
	if ( empty( $terms ) ) {
		return;
	}
	?>
	<div class="aradz-news__badges">
		<?php foreach ( $terms as $term ) : ?>
			<a class="aradz-news__badge" href="<?php echo esc_url( get_category_link( $term->term_id ) ); ?>"><?php echo esc_html( aradz_news_category_label( $term ) ); ?></a>
		<?php endforeach; ?>
	</div>
	<?php
}

function aradz_news_render_post_card( $post_id, $featured = false ) {
	$post_id  = absint( $post_id );
	$title    = get_the_title( $post_id );
	$permalink = get_permalink( $post_id );
	$thumbnail_args = array(
		'class'    => $featured ? 'aradz-news-card__image is-featured' : 'aradz-news-card__image',
		'alt'      => $title,
		'loading'  => $featured ? 'eager' : 'lazy',
	);
	if ( $featured ) {
		$thumbnail_args['fetchpriority'] = 'high';
	}
	$thumbnail = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail( $post_id, $featured ? 'large' : 'medium_large', $thumbnail_args ) : '';
	$classes   = $featured ? 'aradz-news-card is-featured' : 'aradz-news-card';
	?>
	<article class="<?php echo esc_attr( $classes ); ?>">
		<a class="aradz-news-card__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read: %s', 'aradz-themes' ), $title ) ); ?>">
			<?php if ( $thumbnail ) : ?><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated with WordPress attachment helpers and escaped attributes. ?><?php else : ?><span class="aradz-news-card__placeholder" aria-hidden="true"><i class="fa-regular fa-newspaper"></i><span>Garuda Agri Journal</span></span><?php endif; ?>
		</a>
		<div class="aradz-news-card__content">
			<div class="aradz-news-card__meta">
				<?php aradz_news_render_category_badges( $post_id ); ?>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>"><?php echo esc_html( get_the_date( get_option( 'date_format' ), $post_id ) ); ?></time>
			</div>
			<h2 class="aradz-news-card__title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a></h2>
			<?php $excerpt = aradz_news_excerpt( $post_id, $featured ? 38 : 24 ); ?>
			<?php if ( '' !== $excerpt ) : ?><p class="aradz-news-card__excerpt"><?php echo esc_html( $excerpt ); ?></p><?php endif; ?>
			<a class="aradz-news-card__link" href="<?php echo esc_url( $permalink ); ?>"><?php esc_html_e( 'Read article', 'aradz-themes' ); ?><span aria-hidden="true">→</span></a>
		</div>
	</article>
	<?php
}

function aradz_news_render_query_pagination( $current_page, $total_pages, $base_url ) {
	if ( $total_pages < 2 ) {
		return;
	}
	$base = add_query_arg( 'news_page', 999999999, $base_url );
	$base = str_replace( '999999999', '%#%', esc_url( $base ) );
	$links = paginate_links(
		array(
			'base'      => $base,
			'format'    => '',
			'current'   => max( 1, absint( $current_page ) ),
			'total'     => absint( $total_pages ),
			'type'      => 'list',
			'prev_text' => __( 'Previous', 'aradz-themes' ),
			'next_text' => __( 'Next', 'aradz-themes' ),
		)
	);
	if ( $links ) :
		?><nav class="aradz-news__pagination" aria-label="<?php esc_attr_e( 'News pages', 'aradz-themes' ); ?>"><?php echo wp_kses_post( $links ); ?></nav><?php
	endif;
}

function aradz_news_render_listing( $query, $current_page, $page_url, $show_featured = true, $custom_pagination = false ) {
	$posts = is_object( $query ) && isset( $query->posts ) && is_array( $query->posts ) ? $query->posts : array();
	if ( empty( $posts ) ) :
		?>
		<div class="aradz-news__empty">
			<span class="aradz-news__empty-icon" aria-hidden="true"><i class="fa-regular fa-newspaper"></i></span>
			<h2><?php esc_html_e( 'No news published yet', 'aradz-themes' ); ?></h2>
			<p><?php esc_html_e( 'Please check back soon for company updates and industry insights.', 'aradz-themes' ); ?></p>
		</div>
		<?php
		return;
	endif;

	$featured_post = ( $show_featured && 1 === (int) $current_page ) ? array_shift( $posts ) : null;
	if ( $featured_post ) :
		?><div class="aradz-news__featured"><?php aradz_news_render_post_card( $featured_post->ID, true ); ?></div><?php
	endif;
	if ( ! empty( $posts ) ) :
		?>
		<div class="aradz-news__grid">
			<?php foreach ( $posts as $post ) : ?><?php aradz_news_render_post_card( $post->ID ); ?><?php endforeach; ?>
		</div>
		<?php
	endif;
	if ( $custom_pagination ) {
		aradz_news_render_query_pagination( $current_page, isset( $query->max_num_pages ) ? $query->max_num_pages : 1, $page_url );
	} else {
		the_posts_pagination(
			array(
				'mid_size'           => 1,
				'prev_text'          => __( 'Previous', 'aradz-themes' ),
				'next_text'          => __( 'Next', 'aradz-themes' ),
				'screen_reader_text' => __( 'News pages', 'aradz-themes' ),
			)
		);
	}
}

function aradz_news_render_archive_shell( $query, $heading, $description, $eyebrow, $page_url, $active_term_id = 0, $current_page = 1, $show_featured = true, $custom_pagination = false, $category_order = array() ) {
	?>
	<main class="aradz-news-archive">
		<div class="aradz-news-archive__inner">
			<header class="aradz-news-archive__heading">
				<?php if ( '' !== $eyebrow ) : ?><span class="aradz-news__eyebrow"><?php echo esc_html( $eyebrow ); ?></span><?php endif; ?>
				<h1><?php echo esc_html( $heading ); ?></h1>
				<?php if ( '' !== $description ) : ?><p><?php echo wp_kses_post( $description ); ?></p><?php endif; ?>
			</header>
			<?php aradz_news_render_category_chips( $active_term_id, $category_order ); ?>
			<?php aradz_news_render_listing( $query, $current_page, $page_url, $show_featured, $custom_pagination ); ?>
		</div>
	</main>
	<?php
}

function aradz_news_block_default_attributes() {
	return array(
		'eyebrow'       => 'Garuda Agri Journal',
		'title'         => 'News & Updates',
		'description'   => 'Stay informed with industry trends, market insights, and company activities.',
		'postsPerPage'  => 6,
		'showFeatured'  => true,
		'categoryOrder' => array(),
	);
}

function aradz_sanitize_news_block_attributes( $attributes ) {
	$defaults   = aradz_news_block_default_attributes();
	$attributes = is_array( $attributes ) ? $attributes : array();
	$values     = wp_parse_args( $attributes, $defaults );
	$values['eyebrow']     = sanitize_text_field( is_scalar( $values['eyebrow'] ) ? (string) $values['eyebrow'] : $defaults['eyebrow'] );
	$values['title']       = sanitize_text_field( is_scalar( $values['title'] ) ? (string) $values['title'] : $defaults['title'] );
	$values['description'] = sanitize_textarea_field( is_scalar( $values['description'] ) ? (string) $values['description'] : $defaults['description'] );
	$values['postsPerPage'] = min( 24, max( 1, absint( $values['postsPerPage'] ) ) );
	$values['showFeatured'] = ! empty( $values['showFeatured'] );
	$available_term_ids    = array_map( 'intval', wp_list_pluck( aradz_news_category_terms(), 'term_id' ) );
	$category_order        = is_array( $values['categoryOrder'] ) ? array_map( 'absint', $values['categoryOrder'] ) : array();
	$values['categoryOrder'] = array_values(
		array_unique(
			array_filter(
				$category_order,
				static function ( $term_id ) use ( $available_term_ids ) {
					return in_array( $term_id, $available_term_ids, true );
				}
			)
		)
	);
	return $values;
}

function aradz_render_news_archive_block( $attributes = array() ) {
	$values       = aradz_sanitize_news_block_attributes( $attributes );
	$news_terms   = aradz_news_category_terms();
	$term_ids     = array_map( 'intval', wp_list_pluck( $news_terms, 'term_id' ) );
	$page_value   = isset( $_GET['news_page'] ) && is_scalar( $_GET['news_page'] ) ? wp_unslash( (string) $_GET['news_page'] ) : '1';
	$current_page = max( 1, absint( $page_value ) );
	$query_args   = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => $values['postsPerPage'],
		'paged'               => $current_page,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => false,
		'category__in'         => $term_ids ? $term_ids : array( 0 ),
	);
	$query        = new WP_Query( $query_args );
	$page_url     = get_permalink();
	if ( ! $page_url ) {
		$page_url = home_url( '/news/' );
	}
	$empty_message = '';
	if ( empty( $term_ids ) ) {
		$empty_message = __( 'Create a published post category beginning with “News:” to include news articles here.', 'aradz-themes' );
	}
	if ( '' !== $empty_message ) {
		$query->posts = array();
		$query->post_count = 0;
		$query->max_num_pages = 0;
	}

	ob_start();
	aradz_news_render_archive_shell( $query, $values['title'], $values['description'], $values['eyebrow'], $page_url, 0, $current_page, $values['showFeatured'], true, $values['categoryOrder'] );
	$html = ob_get_clean();
	if ( '' !== $empty_message ) {
		$html = str_replace( __( 'Please check back soon for company updates and industry insights.', 'aradz-themes' ), $empty_message, $html );
	}
	wp_reset_postdata();
	return $html;
}

function aradz_register_news_archive_block() {
	$script_path = get_theme_file_path( '/blocks/news-archive/index.js' );
	wp_register_script(
		'aradz-news-archive-editor',
		get_theme_file_uri( '/blocks/news-archive/index.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		file_exists( $script_path ) ? filemtime( $script_path ) : false,
		true
	);
	register_block_type( get_theme_file_path( '/blocks/news-archive' ), array( 'render_callback' => 'aradz_render_news_archive_block' ) );
	$categories = array_map(
		static function ( $term ) {
			return array(
				'id'   => (int) $term->term_id,
				'name' => aradz_news_category_label( $term ),
			);
		},
		aradz_news_category_terms()
	);
	wp_localize_script( 'aradz-news-archive-editor', 'aradzNewsArchiveEditorData', array( 'categories' => $categories ) );
}
add_action( 'init', 'aradz_register_news_archive_block' );

function aradz_news_render_posts_index( $query ) {
	$terms       = aradz_news_category_terms();
	$term_ids    = array_map( 'intval', wp_list_pluck( $terms, 'term_id' ) );
	$posts_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 6,
			'paged'               => max( 1, absint( get_query_var( 'paged' ) ) ),
			'ignore_sticky_posts' => true,
			'category__in'        => $term_ids ? $term_ids : array( 0 ),
		)
	);
	$news_page = get_page_by_path( 'news' );
	$url       = $news_page ? get_permalink( $news_page->ID ) : home_url( '/news/' );
	aradz_news_render_archive_shell(
		$posts_query,
		__( 'News & Updates', 'aradz-themes' ),
		__( 'Stay informed with industry trends, market insights, and company activities.', 'aradz-themes' ),
		__( 'Garuda Agri Journal', 'aradz-themes' ),
		$url,
		0,
		max( 1, absint( get_query_var( 'paged' ) ) ),
		true,
		true
	);
	wp_reset_postdata();
}

function aradz_news_render_archive_template( $query ) {
	$term       = is_category() ? get_queried_object() : null;
	$is_news    = $term instanceof WP_Term && 0 === stripos( $term->name, 'News:' );
	$heading    = $is_news ? aradz_news_category_label( $term ) : wp_strip_all_tags( get_the_archive_title() );
	$description = $is_news && '' !== trim( (string) $term->description )
		? wp_kses_post( category_description( $term->term_id ) )
		: ( $is_news ? sprintf( esc_html__( 'Latest %s updates from PT Garuda Agri Indonesia.', 'aradz-themes' ), esc_html( strtolower( aradz_news_category_label( $term ) ) ) ) : '' );
	$news_page = get_page_by_path( 'news' );
	$url       = $news_page ? get_permalink( $news_page->ID ) : home_url( '/news/' );
	$current   = max( 1, absint( get_query_var( 'paged' ) ) );
	$eyebrow   = $is_news ? __( 'News category', 'aradz-themes' ) : __( 'Garuda Agri Journal', 'aradz-themes' );

	aradz_news_render_archive_shell( $query, $heading, $description, $eyebrow, get_pagenum_link( 1 ), $is_news ? (int) $term->term_id : 0, $current, true, false );
}

function aradz_render_news_single_article( $post_id ) {
	$post_id    = absint( $post_id );
	$title      = get_the_title( $post_id );
	$terms      = aradz_news_post_categories( $post_id );
	$news_page  = get_page_by_path( 'news' );
	$news_url   = $news_page ? get_permalink( $news_page->ID ) : home_url( '/news/' );
	$excerpt    = aradz_news_excerpt( $post_id, 48 );
	$thumbnail  = has_post_thumbnail( $post_id )
		? get_the_post_thumbnail( $post_id, 'full', array( 'class' => 'aradz-news-single__image', 'alt' => $title, 'loading' => 'eager', 'fetchpriority' => 'high' ) )
		: '';
	?>
	<main class="aradz-news-single">
		<header class="aradz-news-single__header">
			<div class="aradz-news-single__header-inner">
				<nav class="aradz-news-single__breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aradz-themes' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'aradz-themes' ); ?></a><span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $news_url ); ?>"><?php esc_html_e( 'News', 'aradz-themes' ); ?></a>
					<?php if ( ! empty( $terms ) ) : ?><span aria-hidden="true">/</span><a href="<?php echo esc_url( get_category_link( $terms[0]->term_id ) ); ?>"><?php echo esc_html( aradz_news_category_label( $terms[0] ) ); ?></a><?php endif; ?>
				</nav>
				<?php aradz_news_render_category_badges( $post_id ); ?>
				<time class="aradz-news-single__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>"><?php echo esc_html( get_the_date( get_option( 'date_format' ), $post_id ) ); ?></time>
				<h1><?php echo esc_html( $title ); ?></h1>
				<?php if ( '' !== $excerpt ) : ?><p class="aradz-news-single__excerpt"><?php echo esc_html( $excerpt ); ?></p><?php endif; ?>
			</div>
		</header>
		<div class="aradz-news-single__layout">
			<article id="post-<?php echo esc_attr( $post_id ); ?>" <?php post_class( 'aradz-news-single__article', $post_id ); ?>>
				<?php if ( $thumbnail ) : ?><figure class="aradz-news-single__media"><?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Generated with escaped WordPress attachment helpers. ?></figure><?php endif; ?>
				<div class="aradz-news-single__body">
					<div class="aradz-news-single__content entry-content"><?php echo apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPress content filters handle post blocks and embeds. ?></div>
					<footer class="aradz-news-single__footer"><a href="<?php echo esc_url( $news_url ); ?>"><span aria-hidden="true">←</span> <?php esc_html_e( 'Back to all news', 'aradz-themes' ); ?></a></footer>
				</div>
			</article>
			<?php aradz_news_render_single_sidebar( $post_id, $news_url ); ?>
		</div>
		<?php aradz_news_render_related_posts( $post_id, $news_url ); ?>
	</main>
	<?php
}

function aradz_news_render_single_sidebar( $post_id, $news_url ) {
	$terms        = aradz_news_category_terms();
	$contact_page = get_page_by_path( 'contact' );
	$contact_url  = $contact_page ? get_permalink( $contact_page->ID ) : home_url( '/contact/' );
	$share_url    = rawurlencode( get_permalink( $post_id ) );
	$share_title  = rawurlencode( get_the_title( $post_id ) );
	?>
	<aside class="aradz-news-single__sidebar" aria-label="<?php esc_attr_e( 'News article sidebar', 'aradz-themes' ); ?>">
		<section class="aradz-news-single__widget">
			<span class="aradz-news__eyebrow"><?php esc_html_e( 'Explore', 'aradz-themes' ); ?></span>
			<h2><?php esc_html_e( 'News categories', 'aradz-themes' ); ?></h2>
			<nav aria-label="<?php esc_attr_e( 'News categories', 'aradz-themes' ); ?>">
				<ul class="aradz-news-single__category-list">
					<li><a href="<?php echo esc_url( $news_url ); ?>"><?php esc_html_e( 'All news', 'aradz-themes' ); ?><span aria-hidden="true">↗</span></a></li>
					<?php foreach ( $terms as $term ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $term->term_id ) ); ?>"><?php echo esc_html( aradz_news_category_label( $term ) ); ?><span aria-hidden="true">↗</span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</section>
		<section class="aradz-news-single__widget is-contact">
			<span class="aradz-news__eyebrow"><?php esc_html_e( 'Get in touch', 'aradz-themes' ); ?></span>
			<h2><?php esc_html_e( 'Questions about our business?', 'aradz-themes' ); ?></h2>
			<p><?php esc_html_e( 'Our team can help with company, product, and export enquiries.', 'aradz-themes' ); ?></p>
			<a class="aradz-news-single__contact-link" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Contact our team', 'aradz-themes' ); ?><span aria-hidden="true">→</span></a>
		</section>
		<section class="aradz-news-single__widget is-share">
			<h2><?php esc_html_e( 'Share this story', 'aradz-themes' ); ?></h2>
			<div class="aradz-news-single__share-links">
				<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url ); ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i><span><?php esc_html_e( 'LinkedIn', 'aradz-themes' ); ?></span></a>
				<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url ); ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i><span><?php esc_html_e( 'Facebook', 'aradz-themes' ); ?></span></a>
				<a href="<?php echo esc_url( 'https://wa.me/?text=' . $share_title . '%20' . $share_url ); ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span><?php esc_html_e( 'WhatsApp', 'aradz-themes' ); ?></span></a>
			</div>
		</section>
	</aside>
	<?php
}

function aradz_news_render_related_posts( $post_id, $news_url ) {
	$post_categories = wp_list_pluck( aradz_news_post_categories( $post_id ), 'term_id' );
	$news_categories = array_map( 'intval', wp_list_pluck( aradz_news_category_terms(), 'term_id' ) );
	$related_categories = array_values( array_intersect( array_map( 'intval', $post_categories ), $news_categories ) );
	$query_categories = $related_categories ? $related_categories : $news_categories;
	if ( empty( $query_categories ) ) {
		return;
	}
	$related = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'post__not_in'        => array( absint( $post_id ) ),
			'category__in'        => $query_categories,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	?>
	<?php if ( $related->have_posts() ) : ?>
		<section class="aradz-news-related" aria-labelledby="aradz-news-related-title">
			<div class="aradz-news-related__inner">
				<div class="aradz-news-related__heading"><div><span class="aradz-news__eyebrow"><?php esc_html_e( 'Continue reading', 'aradz-themes' ); ?></span><h2 id="aradz-news-related-title"><?php esc_html_e( 'Related News', 'aradz-themes' ); ?></h2></div><a href="<?php echo esc_url( $news_url ); ?>"><?php esc_html_e( 'View all news', 'aradz-themes' ); ?><span aria-hidden="true">→</span></a></div>
				<div class="aradz-news__grid is-related">
					<?php foreach ( $related->posts as $related_post ) : ?><?php aradz_news_render_post_card( $related_post->ID ); ?><?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
	wp_reset_postdata();
}
