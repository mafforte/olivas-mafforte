<?php
/**
 * Archive: saas_product
 */
get_header(); ?>

<main class="site-main archive-saas">
    <div class="container">
        <header class="archive-header">
            <h1>Todos os SaaS Products</h1>
        </header>

        <div class="saas-grid">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    get_template_part('template-parts/components/saas-card');
                endwhile;
            else :
                echo '<p>Nenhum SaaS encontrado.</p>';
            endif;
            ?>
        </div>

        <?php the_posts_pagination(); ?>
    </div>
</main>

<?php get_footer(); ?>