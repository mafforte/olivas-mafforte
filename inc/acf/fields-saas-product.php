<?php
/**
 * ACF Fields - SaaS Product (Versão com Campo de Categoria)
 * Preparado para filtro no Archive
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('acf_add_local_field_group')) {
    return;
}

acf_add_local_field_group([
    'key' => 'group_saas_product_with_category',
    'title' => '📋 Informações do SaaS Product',
    'fields' => [

        // VISUAIS
        [
            'key' => 'field_saas_logo',
            'label' => 'Logo do SaaS',
            'name' => 'saas_logo',
            'type' => 'image',
            'instructions' => 'Logo principal (recomendado 512x512)',
            'return_format' => 'array',
        ],

        [
            'key' => 'field_screenshot_1',
            'label' => 'Screenshot 1',
            'name' => 'screenshot_1',
            'type' => 'image',
            'return_format' => 'array',
        ],
        [
            'key' => 'field_screenshot_2',
            'label' => 'Screenshot 2',
            'name' => 'screenshot_2',
            'type' => 'image',
            'return_format' => 'array',
        ],
        [
            'key' => 'field_screenshot_3',
            'label' => 'Screenshot 3',
            'name' => 'screenshot_3',
            'type' => 'image',
            'return_format' => 'array',
        ],

        // COMERCIAL
        [
            'key' => 'field_saas_price',
            'label' => 'Preço',
            'name' => 'saas_price',
            'type' => 'text',
            'instructions' => 'Ex: R$ 89/mês, Freemium, R$ 299/ano',
        ],

        [
            'key' => 'field_saas_purchase_url',
            'label' => 'Link para Compra ou Site',
            'name' => 'saas_purchase_url',
            'type' => 'url',
        ],

        [
            'key' => 'field_saas_is_featured',
            'label' => '⭐ Em Destaque?',
            'name' => 'saas_is_featured',
            'type' => 'true_false',
            'ui' => 1,
        ],

        // CATEGORIA - Novo campo importante para o filtro
        [
            'key' => 'field_saas_category',
            'label' => 'Categoria',
            'name' => 'saas_category',
            'type' => 'taxonomy',
            'instructions' => 'Selecione a categoria principal do SaaS',
            'taxonomy' => 'saas_category',
            'field_type' => 'select',
            'return_format' => 'id',
            'add_term' => 0,           // Não permite criar novas categorias aqui
            'save_terms' => 1,         // Salva na taxonomia real
            'load_terms' => 1,
        ],

        // CONTEÚDO
        [
            'key' => 'field_saas_short_description',
            'label' => 'Descrição Curta',
            'name' => 'saas_short_description',
            'type' => 'textarea',
            'rows' => 3,
            'instructions' => 'Texto que aparece nos cards',
        ],

        [
            'key' => 'field_saas_features',
            'label' => 'Principais Funcionalidades',
            'name' => 'saas_key_features',
            'type' => 'textarea',
            'instructions' => 'Uma funcionalidade por linha',
            'rows' => 8,
            'new_lines' => 'wpautop',
        ],

    ],

    'location' => [[[
        'param' => 'post_type',
        'operator' => '==',
        'value' => 'saas_product',
    ]]],

    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
    'instruction_placement' => 'label',

    'hide_on_screen' => [
        'the_content', 
        'excerpt', 
        'discussion', 
        'comments', 
        'slug', 
        'author'
    ],

    'active' => true,
]);