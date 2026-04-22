<?php
/**
 * Olivas SaaS Hub - Functions
 * Tema desenvolvido do zero para vaga Desenvolvedor Full-Stack WordPress
 * @package Olivas_SaaS_Hub
 */

if (!defined('ABSPATH')) {
    exit; // Segurança
}

// Definir constantes do tema
define('OLIVAS_THEME_VERSION', '1.0.0');
define('OLIVAS_THEME_DIR', get_template_directory());
define('OLIVAS_THEME_URI', get_template_directory_uri());

// Carregar arquivos auxiliares
require_once OLIVAS_THEME_DIR . '/inc/enqueue.php';
require_once OLIVAS_THEME_DIR . '/inc/cpt/saas-product.php';
require_once OLIVAS_THEME_DIR . '/inc/acf/fields-saas-product.php';

// Inicialização do tema
function olivas_saas_hub_setup() {
    load_theme_textdomain('olivas-saas-hub', OLIVAS_THEME_DIR . '/languages');
    
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    
    // Menu principal
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'olivas-saas-hub'),
    ));
}
add_action('after_setup_theme', 'olivas_saas_hub_setup');

add_action('init', function() {
    flush_rewrite_rules(true); // true = força rewrite rules
}, 9999);