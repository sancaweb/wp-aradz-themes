<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-brand-cream text-slate-800 antialiased selection:bg-brand-red selection:text-white' ); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'template-parts/global/announcement-bar' ); ?>
<?php get_template_part( 'template-parts/global/site-header' ); ?>
<main id="primary" class="site-main">
