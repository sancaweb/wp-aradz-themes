<?php
get_header();
?>
<div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
    <?php while ( have_posts() ) : the_post(); ?>
        <?php get_template_part( 'template-parts/content/content-page' ); ?>
        <?php if ( comments_open() || get_comments_number() ) : ?>
            <?php comments_template(); ?>
        <?php endif; ?>
    <?php endwhile; ?>
</div>
<?php if ( function_exists( 'aradz_should_display_rfq' ) && aradz_should_display_rfq() ) : ?>
    <?php get_template_part( 'template-parts/home/rfq' ); ?>
<?php endif; ?>
<?php
get_footer();
