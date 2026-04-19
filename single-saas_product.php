<?php
/**
 * Single: saas_product
 */
get_header(); 

$logo = get_field('saas_logo');
$screenshots = get_field('saas_screenshots');
$price = get_field('saas_price');
$purchase_url = get_field('saas_purchase_url');
$features = get_field('saas_key_features');
?>

<main class="site-main single-saas">
    <div class="container">
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="single-header">
                <?php if ($logo) : ?>
                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php the_title(); ?>" class="single-logo">
                <?php endif; ?>
                
                <h1><?php the_title(); ?></h1>
                
                <?php if ($price) : ?>
                    <div class="single-price"><?php echo esc_html($price); ?></div>
                <?php endif; ?>
            </header>

            <div class="single-content">
                <?php the_content(); ?>

                <?php if ($features) : ?>
                    <h2>Principais Funcionalidades</h2>
                    <ul class="features-list">
                        <?php foreach ($features as $feature) : ?>
                            <li><?php echo esc_html($feature['feature']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if ($purchase_url) : ?>
                    <a href="<?php echo esc_url($purchase_url); ?>" 
                       target="_blank" 
                       class="btn btn--buy">Ir para o Site e Comprar</a>
                <?php endif; ?>
            </div>

            <?php if ($screenshots) : ?>
                <h2>Screenshots</h2>
                <div class="screenshots-gallery">
                    <?php foreach ($screenshots as $img) : ?>
                        <img src="<?php echo esc_url($img['url']); ?>" 
                             alt="<?php echo esc_attr($img['alt']); ?>" 
                             loading="lazy">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </article>
    </div>
</main>

<?php get_footer(); ?>