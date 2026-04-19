<?php
/**
 * ACF Fields - SaaS Product
 * Olivas SaaS Hub - Campos personalizados para o marketplace
 * Desenvolvido do zero com nomenclatura clara e componentização
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registra os campos ACF para o CPT saas_product
 */
function olivas_register_acf_fields_saas_product() {

    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_saas_product_fields',
        'title' => 'Informações do SaaS Product',
        'fields' => array(
            
            // Seção Principal
            array(
                'key' => 'field_saas_logo',
                'label' => 'Logo do SaaS',
                'name' => 'saas_logo',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
            ),
            
            array(
                'key' => 'field_saas_screenshots',
                'label' => 'Screenshots (Galeria)',
                'name' => 'saas_screenshots',
                'type' => 'gallery',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
            ),
            
            // Informações Comerciais
            array(
                'key' => 'field_saas_price',
                'label' => 'Preço (ex: R$ 49/mês)',
                'name' => 'saas_price',
                'type' => 'text',
                'placeholder' => 'R$ 49/mês ou Freemium',
            ),
            
            array(
                'key' => 'field_saas_purchase_url',
                'label' => 'Link para Compra / Site',
                'name' => 'saas_purchase_url',
                'type' => 'url',
                'placeholder' => 'https://exemplo.com/signup',
            ),
            
            array(
                'key' => 'field_saas_is_featured',
                'label' => 'Produto em Destaque?',
                'name' => 'saas_is_featured',
                'type' => 'true_false',
                'default_value' => 0,
                'ui' => 1,
            ),
            
            // Informações Técnicas / Marketing
            array(
                'key' => 'field_saas_short_description',
                'label' => 'Descrição Curta (para cards)',
                'name' => 'saas_short_description',
                'type' => 'textarea',
                'rows' => 3,
                'new_lines' => 'wpautop',
            ),
            
            array(
                'key' => 'field_saas_key_features',
                'label' => 'Principais Funcionalidades',
                'name' => 'saas_key_features',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Adicionar Funcionalidade',
                'sub_fields' => array(
                    array(
                        'key' => 'field_saas_feature_text',
                        'label' => 'Funcionalidade',
                        'name' => 'feature',
                        'type' => 'text',
                    ),
                ),
            ),
            
            array(
                'key' => 'field_saas_website_url',
                'label' => 'Website Oficial',
                'name' => 'saas_website_url',
                'type' => 'url',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'saas_product',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => array(),
        'active' => true,
        'description' => 'Campos personalizados para produtos SaaS no Olivas SaaS Hub',
        'show_in_rest' => true,
    ));
}
add_action('acf/init', 'olivas_register_acf_fields_saas_product');