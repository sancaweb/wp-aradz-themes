<?php
get_header();
?>
<?php while ( have_posts() ) : the_post(); ?>
	<?php if ( function_exists( 'aradz_render_news_single_article' ) ) : ?>
		<?php aradz_render_news_single_article( get_the_ID() ); ?>
	<?php else : ?>
		<div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8"><?php get_template_part( 'template-parts/content/content-single' ); ?></div>
	<?php endif; ?>
	<?php if ( comments_open() || get_comments_number() ) : ?>
		<?php comments_template(); ?>
	<?php endif; ?>
<?php endwhile; ?>
<?php
get_footer();
