<?php
get_header();
?>
<?php if ( function_exists( 'aradz_news_render_archive_template' ) ) : ?>
	<?php aradz_news_render_archive_template( $wp_query ); ?>
<?php else : ?>
	<div class="mx-auto max-w-6xl space-y-8 px-4 py-12 sm:px-6 lg:px-8">
		<?php if ( have_posts() ) : ?>
			<div class="grid gap-6 md:grid-cols-2">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content/content-entry' ); ?>
				<?php endwhile; ?>
			</div>
			<?php the_posts_navigation(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/content-none' ); ?>
		<?php endif; ?>
	</div>
<?php endif; ?>
<?php
get_footer();
