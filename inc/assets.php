<?php
function aradz_themes_enqueue_assets() {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style( 'aradz-theme-style', get_stylesheet_uri(), array(), $theme_version );
    wp_enqueue_style(
        'aradz-font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );
    wp_enqueue_style(
        'aradz-google-fonts',
        'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap',
        array(),
        null
    );
    wp_enqueue_style(
        'aradz-sample-styles',
        get_theme_file_uri( '/assets/css/sample.css' ),
        array( 'aradz-theme-style' ),
        $theme_version
    );
    wp_enqueue_style(
        'aradz-social-links',
        get_theme_file_uri( '/assets/css/social-links.css' ),
        array( 'aradz-sample-styles' ),
        $theme_version
    );

    if ( is_page( 'qc-facility' ) ) {
        wp_enqueue_style(
            'aradz-qc-facility',
            get_theme_file_uri( '/assets/css/qc-facility.css' ),
            array( 'aradz-sample-styles' ),
            $theme_version
        );
    }

    if ( is_page( 'news' ) || is_home() || is_archive() || is_singular( 'post' ) ) {
        wp_enqueue_style(
            'aradz-news',
            get_theme_file_uri( '/assets/css/news.css' ),
            array( 'aradz-sample-styles' ),
            $theme_version
        );
    }

    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style(
            'aradz-woocommerce',
            get_theme_file_uri( '/assets/css/woocommerce.css' ),
            array( 'aradz-sample-styles' ),
            $theme_version
        );
    }

    wp_enqueue_script( 'aradz-tailwind', 'https://cdn.tailwindcss.com', array(), null, false );
    wp_enqueue_script(
        'aradz-tailwind-config',
        get_theme_file_uri( '/assets/js/tailwind-config.js' ),
        array( 'aradz-tailwind' ),
        $theme_version,
        false
    );

    if ( is_front_page() || ( function_exists( 'aradz_page_has_product_portfolio_block' ) && aradz_page_has_product_portfolio_block() ) ) {
        wp_enqueue_script(
            'aradz-sample-interactions',
            get_theme_file_uri( '/assets/js/sample.js' ),
            array(),
            $theme_version,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'aradz_themes_enqueue_assets' );

function aradz_themes_enqueue_qc_facility_editor_style() {
    $screen   = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    $post_id  = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
    $post_slug = $post_id ? get_post_field( 'post_name', $post_id ) : '';

    if ( ! $screen || 'page' !== $screen->post_type || 'qc-facility' !== $post_slug ) {
        return;
    }

    $theme_version = wp_get_theme()->get( 'Version' );
    wp_enqueue_style(
        'aradz-qc-facility-editor',
        get_theme_file_uri( '/assets/css/qc-facility.css' ),
        array(),
        $theme_version
    );
}
add_action( 'enqueue_block_editor_assets', 'aradz_themes_enqueue_qc_facility_editor_style' );

function aradz_themes_enqueue_news_editor_style() {
    $screen    = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    $post_id   = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
    $post_slug = $post_id ? get_post_field( 'post_name', $post_id ) : '';

    if ( ! $screen || 'page' !== $screen->post_type || 'news' !== $post_slug ) {
        return;
    }

    $theme_version = wp_get_theme()->get( 'Version' );
    wp_enqueue_style(
        'aradz-news-editor',
        get_theme_file_uri( '/assets/css/news-editor.css' ),
        array(),
        $theme_version
    );
}
add_action( 'enqueue_block_editor_assets', 'aradz_themes_enqueue_news_editor_style' );
