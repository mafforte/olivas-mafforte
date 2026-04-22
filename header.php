<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <div class="container">
        <div class="header-inner">
            <div class="logo">
                <a href="<?php echo home_url(); ?>">
                    Olivas <span class="highlight">SaaS Hub</span>
                </a>
            </div>
            
            <nav class="main-nav">
                <a href="<?php echo home_url('/?page_id=62/'); ?>" class="active">Marketplace</a>
                <a href="#">Quem Somos</a>
                <a href="#contato">Soluções</a>
            </nav>

            <div class="header-actions">
                <button id="theme-toggle" class="theme-toggle" aria-label="Alternar tema claro/escuro">
                    <span class="theme-icon sun">☀️</span>
                    <span class="theme-icon moon">🌙</span>
                </button>
            </div>
        </div>
    </div>
</header>