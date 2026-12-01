<?php
?>
<section class="rounded-2xl border border-slate-200 bg-white p-8 text-center">
    <h2 class="text-2xl font-bold text-slate-900"><?php esc_html_e( 'Nothing found', 'aradz-themes' ); ?></h2>
    <p class="mt-2 text-slate-600"><?php esc_html_e( 'Try another search or browse the latest posts.', 'aradz-themes' ); ?></p>
    <?php get_search_form(); ?>
</section>
