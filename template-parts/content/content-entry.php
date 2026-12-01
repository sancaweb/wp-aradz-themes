<?php
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'rounded-2xl border border-slate-200 bg-white p-6 shadow-sm' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php echo esc_url( get_permalink() ); ?>" class="mb-5 block overflow-hidden rounded-xl">
            <?php the_post_thumbnail( 'large', array( 'class' => 'h-auto w-full object-cover' ) ); ?>
        </a>
    <?php endif; ?>
    <header class="mb-3">
        <h2 class="text-2xl font-bold text-slate-900">
            <a href="<?php echo esc_url( get_permalink() ); ?>" class="hover:text-brand-red"><?php echo esc_html( get_the_title() ); ?></a>
        </h2>
        <time class="mt-2 block text-sm text-slate-500" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
            <?php echo esc_html( get_the_date() ); ?>
        </time>
    </header>
    <div class="text-slate-600"><?php the_excerpt(); ?></div>
    <a href="<?php echo esc_url( get_permalink() ); ?>" class="mt-4 inline-block font-semibold text-brand-red"><?php esc_html_e( 'Read more', 'aradz-themes' ); ?></a>
</article>
