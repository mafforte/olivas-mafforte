<?php
/**
 * Custom Post Type: SaaS Product
 * Olivas SaaS Hub - Marketplace de SaaS
 * Desenvolvido do zero para demonstrar arquitetura limpa
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registra o Custom Post Type saas_product
 */
function olivas_register_saas_product_cpt() {
    $labels = array(
        'name'                  => 'SaaS Products',
        'singular_name'         => 'SaaS Product',
        'menu_name'             => 'SaaS Products',
        'name_admin_bar'        => 'SaaS Product',
        'add_new'               => 'Adicionar Novo',
        'add_new_item'          => 'Adicionar Novo SaaS',
        'new_item'              => 'Novo SaaS',
        'edit_item'             => 'Editar SaaS',
        'view_item'             => 'Ver SaaS',
        'all_items'             => 'Todos os SaaS',
        'search_items'          => 'Buscar SaaS',
        'not_found'             => 'Nenhum SaaS encontrado',
        'not_found_in_trash'    => 'Nenhum SaaS na lixeira',
    );

    $args = array(
        'labels'                => $labels,
        'public'                => true,
        'publicly_queryable'    => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'show_in_nav_menus'     => true,
        'show_in_admin_bar'     => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-cloud',        // ícone bonito
        'can_export'            => true,
        'has_archive'           => true,
        'rewrite'               => array('slug' => 'saas'),  // URL amigável: /saas/nome-do-produto
        'capability_type'       => 'post',
        'supports'              => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'custom-fields',
            'revisions'
        ),
        'show_in_rest'          => true,   // importante para Gutenberg e futuro headless
    );

    register_post_type('saas_product', $args);
}
add_action('init', 'olivas_register_saas_product_cpt', 0);

/**
 * Registra Taxonomias
 */
function olivas_register_saas_taxonomies() {
    // Taxonomia: Categoria (hierárquica)
    register_taxonomy('saas_category', 'saas_product', array(
        'hierarchical'      => true,
        'labels'            => array(
            'name'              => 'Categorias',
            'singular_name'     => 'Categoria',
            'menu_name'         => 'Categorias',
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'categoria'),
        'show_in_rest'      => true,
    ));

    // Taxonomia: Modelo de Preço (não hierárquica)
    register_taxonomy('saas_pricing', 'saas_product', array(
        'hierarchical'      => false,
        'labels'            => array(
            'name'              => 'Modelos de Preço',
            'singular_name'     => 'Modelo de Preço',
            'menu_name'         => 'Preços',
        ),
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array('slug' => 'preco'),
        'show_in_rest'      => true,
    ));
}
add_action('init', 'olivas_register_saas_taxonomies', 0);