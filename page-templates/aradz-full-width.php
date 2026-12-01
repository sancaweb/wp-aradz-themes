<?php
/**
 * Template Name: Aradz Full Width
 * Template Post Type: page
 *
 * A canvas for Gutenberg sections that provide their own full-width layout.
 */

get_header();
?>
<div class="aradz-full-width-content">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php the_content(); ?>
		<?php wp_link_pages( array( 'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'aradz-themes' ) . '">' ) ); ?>
	<?php endwhile; ?>
</div>
<?php if ( function_exists( 'aradz_should_display_rfq' ) && aradz_should_display_rfq() ) : ?>
	<?php get_template_part( 'template-parts/home/rfq' ); ?>
<?php endif; ?>
<?php
get_footer();
