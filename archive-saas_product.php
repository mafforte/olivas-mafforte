<?php
/**
 * Archive: saas_product
 * Listagem com filtro por Categoria e Preço (corrigido)
 */

get_header(); 
?>

<main class="archive-saas">
    <div class="container">
        
        <div class="archive-header">
            <h1>Marketplace - Todos os SaaS</h1>
            <p>Explore nossa curadoria de ferramentas de alta qualidade.</p>
        </div>

        <!-- Filtro -->
        <div class="filter-container">
            <form method="GET" class="filter-form">
                <input type="hidden" name="post_type" value="saas_product">

                <div class="filter-row">
                    <!-- Categoria -->
                    <div class="filter-group">
                        <label for="category">Categoria</label>
                        <select name="category" id="category" class="filter-select">
                            <option value="">Todas as Categorias</option>
                            <?php
                            $categories = get_terms(['taxonomy' => 'saas_category', 'hide_empty' => true]);
                            if ($categories) {
                                foreach ($categories as $cat) {
                                    $selected = (isset($_GET['category']) && $_GET['category'] == $cat->slug) ? 'selected' : '';
                                    echo '<option value="' . esc_attr($cat->slug) . '" ' . $selected . '>' . esc_html($cat->name) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Preço -->
                    <div class="filter-group">
                        <label for="price_range">Faixa de Preço</label>
                        <select name="price_range" id="price_range" class="filter-select">
                            <option value="">Qualquer preço</option>
                            <option value="low"    <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == 'low') ? 'selected' : ''; ?>>Até R$ 100/mês</option>
                            <option value="medium" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == 'medium') ? 'selected' : ''; ?>>R$ 101 - R$ 300/mês</option>
                            <option value="high"   <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == 'high') ? 'selected' : ''; ?>>Acima de R$ 300/mês</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn--primary">Aplicar Filtros</button>
                        <a href="<?php echo add_query_arg('post_type', 'saas_product', home_url()); ?>" class="btn btn--outline">Limpar Filtros</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Grid -->
        <div class="saas-grid">
            <?php
            $args = array(
                'post_type'      => 'saas_product',
                'posts_per_page' => 12,
                'orderby'        => 'date',
                'order'          => 'DESC'
            );

            // Filtro por Categoria
            if (!empty($_GET['category'])) {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'saas_category',
                        'field'    => 'slug',
                        'terms'    => sanitize_text_field($_GET['category']),
                    )
                );
            }

            // Filtro por Preço
            if (!empty($_GET['price_range'])) {
                $range = sanitize_text_field($_GET['price_range']);
                if ($range == 'low') {
                    $args['meta_query'][] = [
                        'key'     => 'saas_price',
                        'value'   => 100,
                        'compare' => '<=',
                        'type'    => 'NUMERIC'
                    ];
                } elseif ($range == 'medium') {
                    $args['meta_query'][] = [
                        'key'     => 'saas_price',
                        'value'   => [101, 300],
                        'compare' => 'BETWEEN',
                        'type'    => 'NUMERIC'
                    ];
                } elseif ($range == 'high') {
                    $args['meta_query'][] = [
                        'key'     => 'saas_price',
                        'value'   => 300,
                        'compare' => '>',
                        'type'    => 'NUMERIC'
                    ];
                }
            }

            $query = new WP_Query($args);

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    get_template_part('template-parts/components/saas-card');
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p class="no-results">Nenhum SaaS encontrado com os filtros selecionados.</p>';
            endif;
            ?>
        </div>

    </div>
</main>

<?php get_footer(); ?>