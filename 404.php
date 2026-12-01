<?php
get_header();
?>
<div class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6 lg:px-8">
    <p class="text-sm font-bold uppercase tracking-widest text-brand-red"><?php esc_html_e( '404 error', 'aradz-themes' ); ?></p>
    <h1 class="mt-2 text-4xl font-extrabold text-slate-900"><?php esc_html_e( 'Page not found', 'aradz-themes' ); ?></h1>
    <p class="mt-4 text-slate-600"><?php esc_html_e( 'The page may have moved or the address may be incorrect.', 'aradz-themes' ); ?></p>
    <div class="mt-8"><?php get_search_form(); ?></div>
</div>
<?php
get_footer();
