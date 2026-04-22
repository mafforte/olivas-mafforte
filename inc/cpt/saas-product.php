<?php
/**
 * Custom Post Type: saas_product
 * Com flush rewrite rules forçado para resolver o 404
 */

if (!defined('ABSPATH')) {
    exit;
}

function olivas_register_saas_product_cpt() {

    $labels = array(
        'name'                  => 'SaaS Products',
        'singular_name'         => 'SaaS Product',
        'menu_name'             => 'SaaS Products',
        'add_new'               => 'Adicionar Novo',
        'add_new_item'          => 'Adicionar Novo SaaS',
        'edit_item'             => 'Editar SaaS',
        'view_item'             => 'Ver SaaS',
        'all_items'             => 'Todos os SaaS',
    );

    $args = array(
        'labels'                => $labels,
        'public'                => true,
        'publicly_queryable'    => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-cloud',
        'has_archive'           => true,
        'rewrite'               => array(
            'slug'       => 'saas',
            'with_front' => false
        ),
        'capability_type'       => 'post',
        'supports'              => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest'          => true,
    );

    register_post_type('saas_product', $args);

    // Flush rewrite rules - executa apenas uma vez após registro
    flush_rewrite_rules(false);
}
add_action('init', 'olivas_register_saas_product_cpt', 0);

// Taxonomia
function olivas_register_saas_taxonomies() {
    register_taxonomy('saas_category', 'saas_product', array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'              => 'Categorias',
            'singular_name'     => 'Categoria',
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'categoria'),
        'show_in_rest'      => true,
    ));
}
add_action('init', 'olivas_register_saas_taxonomies', 0);