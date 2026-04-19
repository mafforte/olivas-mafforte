<?php
/**
 * Enqueue Assets - Olivas SaaS Hub
 * Suporte inteligente a Vite (desenvolvimento) e build de produção
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Verifica se estamos em modo desenvolvimento (Vite server rodando)
 */
function olivas_is_vite_dev() {
    return file_exists(OLIVAS_THEME_DIR . '/assets/hot'); // arquivo de flag simples
}

/**
 * Enfileira os assets do tema
 */
function olivas_enqueue_assets() {
    $version = OLIVAS_THEME_VERSION;

    if (olivas_is_vite_dev()) {
        // Modo Desenvolvimento - carrega direto do Vite server (HMR)
        wp_enqueue_script_module(
            'olivas-vite-client',
            'http://localhost:5173/@vite/client',
            [],
            null
        );
        
        wp_enqueue_script_module(
            'olivas-main-js',
            'http://localhost:5173/assets/js/main.js',
            ['olivas-vite-client'],
            null
        );
        
        // CSS em dev é injetado pelo Vite
    } else {
        // Modo Produção - carrega arquivos do dist/
        $manifest_path = OLIVAS_THEME_DIR . '/dist/manifest.json';
        
        if (file_exists($manifest_path)) {
            $manifest = json_decode(file_get_contents($manifest_path), true);
            
            if (isset($manifest['assets/js/main.js'])) {
                $entry = $manifest['assets/js/main.js'];
                
                // Enqueue CSS gerado
                if (!empty($entry['css'])) {
                    foreach ($entry['css'] as $css_file) {
                        wp_enqueue_style(
                            'olivas-main-css',
                            OLIVAS_THEME_URI . '/dist/' . $css_file,
                            [],
                            $version
                        );
                    }
                }
                
                // Enqueue JS
                wp_enqueue_script(
                    'olivas-main-js',
                    OLIVAS_THEME_URI . '/dist/' . $entry['file'],
                    [],
                    $version,
                    true
                );
            }
        }
    }
}
add_action('wp_enqueue_scripts', 'olivas_enqueue_assets');