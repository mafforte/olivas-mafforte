<?php
/**
 * Template: Index (Fallback)
 * Olivas SaaS Hub - Tema customizado do zero
 * Este arquivo serve como fallback quando nenhum template específico for encontrado.
 */

get_header(); ?>

<main class="site-main">
    <div class="container">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                get_template_part('template-parts/components/saas-card');
            endwhile;

            the_posts_pagination();
        else :
            ?>
            <p><?php esc_html_e('Nenhum conteúdo encontrado.', 'olivas-saas-hub'); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>