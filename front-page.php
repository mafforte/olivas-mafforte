<?php
/**
 * Template: Front Page - Olivas SaaS Hub
 */
get_header(); ?>

<main class="site-main">
    <section class="hero">
        <div class="container">
            <h1>Encontre o SaaS ideal para o seu negócio</h1>
            <p class="hero__subtitle">Marketplace curado de ferramentas SaaS de alta qualidade</p>
        </div>
    </section>

    <!-- Produtos em Destaque -->
    <section class="featured-saas">
        <div class="container">
            <h2>Em Destaque</h2>
            <div class="saas-grid">
                <?php
                $featured = new WP_Query(array(
                    'post_type'      => 'saas_product',
                    'posts_per_page' => 6,
                    'meta_query'     => array(
                        array(
                            'key'     => 'saas_is_featured',
                            'value'   => '1',
                            'compare' => '='
                        )
                    )
                ));

                if ($featured->have_posts()) :
                    while ($featured->have_posts()) : $featured->the_post();
                        get_template_part('template-parts/components/saas-card');
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>Nenhum produto em destaque no momento.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Formulário de Contato simples -->
    <section class="contact-form">
        <div class="container">
            <h2>Quer sugerir um SaaS?</h2>
            <?php echo do_shortcode('[contact-form-7 id="SEU_ID_AQUI" title="Formulário de Contato"]'); ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>