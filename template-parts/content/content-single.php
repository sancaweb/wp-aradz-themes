<?php
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10' ); ?>>
    <header class="mb-8">
        <p class="mb-2 text-sm text-slate-500"><time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
        <h1 class="text-3xl font-extrabold text-slate-900 sm:text-4xl"><?php echo esc_html( get_the_title() ); ?></h1>
    </header>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="mb-8 overflow-hidden rounded-xl"><?php the_post_thumbnail( 'large', array( 'class' => 'h-auto w-full object-cover' ) ); ?></div>
    <?php endif; ?>
    <div class="prose max-w-none text-slate-700"><?php the_content(); ?></div>
</article>
