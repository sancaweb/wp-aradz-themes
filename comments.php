<?php
if ( post_password_required() ) {
    return;
}
?>
<section id="comments" class="mt-10 rounded-2xl border border-slate-200 bg-white p-6">
    <?php if ( have_comments() ) : ?>
        <h2 class="mb-6 text-2xl font-bold text-slate-900">
            <?php
            printf(
                esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'aradz-themes' ) ),
                esc_html( number_format_i18n( get_comments_number() ) )
            );
            ?>
        </h2>
        <ol class="space-y-6">
            <?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?>
        </ol>
        <?php the_comments_navigation(); ?>
    <?php endif; ?>
    <?php if ( comments_open() ) : ?>
        <?php comment_form(); ?>
    <?php endif; ?>
</section>
