<?php get_header(); ?>

<main class="site-main">

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Encontre o SaaS ideal<br>para o seu negócio</h1>
                <p class="hero-subtitle">Marketplace curado de ferramentas SaaS de alta qualidade, selecionadas por especialistas para acelerar sua produtividade.</p>
                
                <div class="hero-ctas">
                    <a href="<?php echo home_url('/?page_id=62/'); ?>" class="btn btn--primary">Explorar Todos os SaaS</a>
                    <a href="#contato" class="btn btn--secondary">Soluções Personalizadas</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Em Destaque -->
    <section class="featured-section">
        <div class="container">
            <div class="section-header">
                <h2>Em Destaque</h2>
                <a href="<?php echo home_url('/?page_id=62/'); ?>" class="see-all">Ver Mais Ferramentas →</a>
            </div>

            <div class="saas-grid">
                <?php
                $featured = new WP_Query([
                    'post_type'      => 'saas_product',
                    'posts_per_page' => 4,
                    'meta_query'     => [
                        ['key' => 'saas_is_featured', 'value' => '1']
                    ]
                ]);

                if ($featured->have_posts()) :
                    while ($featured->have_posts()) : $featured->the_post();
                        get_template_part('template-parts/components/saas-card');
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Contato -->
    <section class="suggest-section" id="contato">
        <div class="container">
            <h2>Entre em contato conosco para soluções personalizadas para o seu negócio</h2>
            <p class="section-desc">Contamos com uma equipe 100% dedicada a resolver o seu problema</p>
            <?php echo do_shortcode('[contact-form-7 id="f34b866" title="Formulário de contato 1"]'); ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>