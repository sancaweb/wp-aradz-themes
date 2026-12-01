<?php
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10' ); ?>>
    <header class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 sm:text-4xl"><?php echo esc_html( get_the_title() ); ?></h1>
    </header>
    <div class="prose max-w-none text-slate-700">
        <?php the_content(); ?>
        <?php wp_link_pages( array( 'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'aradz-themes' ) . '">' ) ); ?>
    </div>
</article>
