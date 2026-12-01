<?php
function aradz_themes_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'block-patterns' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 320,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    add_editor_style( 'assets/css/editor-alignments.css' );

    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'aradz-themes' ),
        'footer'  => __( 'Footer Menu', 'aradz-themes' ),
    ) );
}
add_action( 'after_setup_theme', 'aradz_themes_setup' );
