<?php
/**
 * Componente: Card de SaaS Product
 * Versão atualizada baseada no layout do Stitch
 */

$logo          = get_field('saas_logo');
$price         = get_field('saas_price');
$purchase_url  = get_field('saas_purchase_url');
$short_desc    = get_field('saas_short_description');
$categories    = get_the_terms(get_the_ID(), 'saas_category');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('saas-card'); ?>>
    <div class="saas-card__inner">
        
        <!-- Logo -->
        <div class="saas-card__logo">
            <?php if ($logo) : ?>
                <img src="<?php echo esc_url($logo['url']); ?>" 
                     alt="<?php echo esc_attr($logo['alt'] ?: get_the_title()); ?>" 
                     loading="lazy">
            <?php elseif (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('medium', ['loading' => 'lazy']); ?>
            <?php endif; ?>
        </div>

        <!-- Preço -->
        <?php if ($price) : ?>
            <div class="saas-card__price">
                <?php echo esc_html($price); ?>
            </div>
        <?php endif; ?>

        <!-- Título -->
        <h3 class="saas-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <!-- Descrição curta -->
        <?php if ($short_desc) : ?>
            <p class="saas-card__description"><?php echo esc_html($short_desc); ?></p>
        <?php endif; ?>

        <!-- Categorias / Tags -->
        <?php if ($categories && !is_wp_error($categories)) : ?>
            <div class="saas-card__categories">
                <?php foreach ($categories as $cat) : ?>
                    <span class="saas-card__category"><?php echo esc_html($cat->name); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Ações -->
        <div class="saas-card__actions">
            <a href="<?php the_permalink(); ?>" class="btn btn--details">Ver Detalhes</a>
            
            <?php if ($purchase_url) : ?>
                <a href="<?php echo esc_url($purchase_url); ?>" 
                   target="_blank" 
                   class="btn btn--buy">Comprar Agora</a>
            <?php endif; ?>
        </div>
    </div>
</article>