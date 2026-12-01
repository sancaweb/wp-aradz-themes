<?php
get_header();
$has_product_portfolio_block = false;
$has_corporate_offices_block = false;

if ( 'page' === get_option( 'show_on_front' ) && have_posts() ) :
	while ( have_posts() ) :
		the_post();
		$page_content   = get_the_content();
		$has_hero_block = has_block( 'aradz/hero', $page_content );
		$has_product_portfolio_block = has_block( 'aradz/product-portfolio', $page_content ) || has_block( 'aradz/product-portfolio-manual', $page_content );
		$has_corporate_offices_block = has_block( 'aradz/corporate-offices', $page_content );

		if ( ! $has_hero_block ) {
			get_template_part( 'template-parts/home/hero' );
		}

		echo aradz_render_homepage_editor_blocks( parse_blocks( $page_content ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Only theme-owned blocks are rendered.
	endwhile;
else :
	get_template_part( 'template-parts/home/hero' );
endif;

if ( ! $has_product_portfolio_block ) {
	get_template_part( 'template-parts/home/product-catalog' );
}
if ( ! $has_corporate_offices_block ) {
	get_template_part( 'template-parts/home/offices' );
}
if ( function_exists( 'aradz_should_display_rfq' ) && aradz_should_display_rfq() ) {
	get_template_part( 'template-parts/home/rfq' );
}

get_footer();
