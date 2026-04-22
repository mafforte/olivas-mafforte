<?php
/**
 * Enqueue Assets - Olivas SaaS Hub
 * Versão mínima e direta para Build
 */

if (!defined('ABSPATH')) {
    exit;
}

function olivas_enqueue_assets() {
    $version = OLIVAS_THEME_VERSION;

    // Enqueue CSS principal (build)
    wp_enqueue_style(
        'olivas-main-css',
        OLIVAS_THEME_URI . '/dist/assets/css/main.css',   // caminho comum gerado pelo Vite
        [],
        $version
    );

    // Enqueue JS
    wp_enqueue_script(
        'olivas-main-js',
        OLIVAS_THEME_URI . '/dist/assets/js/main.js',
        [],
        $version,
        true
    );
}
add_action('wp_enqueue_scripts', 'olivas_enqueue_assets');