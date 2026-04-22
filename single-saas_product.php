<?php
/**
 * Single: saas_product
 * Página interna do produto - Versão aprimorada
 */

get_header(); 

$logo          = get_field('saas_logo');
$screenshot1   = get_field('screenshot_1');
$screenshot2   = get_field('screenshot_2');
$screenshot3   = get_field('screenshot_3');
$price         = get_field('saas_price');
$purchase_url  = get_field('saas_purchase_url');
$short_desc    = get_field('saas_short_description');
$features      = get_field('saas_key_features');   // textarea
?>

<main class="single-saas">

    <!-- Hero da Página Interna -->
    <section class="single-hero">
        <div class="container">
            <div class="single-hero-grid">
                <div class="single-hero-content">
                    <?php if ($logo) : ?>
                        <div class="single-logo">
                            <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php the_title(); ?>">
                        </div>
                    <?php endif; ?>

                    <h1><?php the_title(); ?></h1>
                    
                    <?php if ($price) : ?>
                        <div class="single-price"><?php echo esc_html($price); ?></div>
                    <?php endif; ?>

                    <?php if ($short_desc) : ?>
                        <p class="single-short-desc"><?php echo esc_html($short_desc); ?></p>
                    <?php endif; ?>

                    <div class="single-ctas">
                        <?php if ($purchase_url) : ?>
                            <a href="<?php echo esc_url($purchase_url); ?>" 
                               target="_blank" 
                               class="btn btn--buy">Comprar Agora →</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="single-hero-image">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['class' => 'featured-image']); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <div class="container">

        <div class="single-content-grid">

            <!-- Coluna Principal -->
            <div class="single-main">
                <?php the_content(); ?>

                <?php if ($features) : ?>
                    <div class="features-section">
                        <h2>Principais Funcionalidades</h2>
                        <div class="features-list">
                            <?php 
                            // Divide por linha e limpa o texto
                            $features_list = array_filter(array_map('trim', explode("\n", $features)));
                            
                            foreach ($features_list as $item) {
                                if (!empty($item)) {
                                    // Remove tags HTML caso ainda existam
                                    $clean_item = strip_tags($item);
                                    echo '<div class="feature-item">' . esc_html($clean_item) . '</div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Screenshots -->
            <?php if ($screenshot1 || $screenshot2 || $screenshot3) : ?>
                <section class="screenshots-section">
                    <h2>Screenshots da Ferramenta</h2>
                    <div class="screenshots-grid">
                        <?php if ($screenshot1) : ?>
                            <div class="screenshot-item">
                                <img src="<?php echo esc_url($screenshot1['url']); ?>" alt="Screenshot 1" loading="lazy">
                            </div>
                        <?php endif; ?>
                        <?php if ($screenshot2) : ?>
                            <div class="screenshot-item">
                                <img src="<?php echo esc_url($screenshot2['url']); ?>" alt="Screenshot 2" loading="lazy">
                            </div>
                        <?php endif; ?>
                        <?php if ($screenshot3) : ?>
                            <div class="screenshot-item">
                                <img src="<?php echo esc_url($screenshot3['url']); ?>" alt="Screenshot 3" loading="lazy">
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endif; ?>
            
            <div class="single-sidebar">
                <div class="sidebar-box">
                    <h3>Informações</h3>
                    <?php if ($price) : ?>
                        <p><strong>Preço:</strong> <?php echo esc_html($price); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($purchase_url) : ?>
                        <p><strong>Link:</strong> <a href="<?php echo esc_url($purchase_url); ?>" target="_blank">Acessar Site</a></p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </div>
</main>

<?php get_footer(); ?>