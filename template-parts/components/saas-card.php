<?php
/**
 * Componente: Card de SaaS Product
 * Olivas SaaS Hub
 */
$logo = get_field('saas_logo');
$short_desc = get_field('saas_short_description');
$price = get_field('saas_price');
$purchase_url = get_field('saas_purchase_url');
$categories = get_the_terms(get_the_ID(), 'saas_category');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('saas-card'); ?>>
    <div class="saas-card__inner">
        <?php if ($logo) : ?>
            <div class="saas-card__logo">
                <img src="<?php echo esc_url($logo['url']); ?>" 
                     alt="<?php echo esc_attr($logo['alt']); ?>" 
                     loading="lazy">
            </div>
        <?php elseif (has_post_thumbnail()) : ?>
            <div class="saas-card__logo">
                <?php the_post_thumbnail('medium', ['loading' => 'lazy']); ?>
            </div>
        <?php endif; ?>

        <div class="saas-card__content">
            <h3 class="saas-card__title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>

            <?php if ($short_desc) : ?>
                <p class="saas-card__description"><?php echo esc_html($short_desc); ?></p>
            <?php endif; ?>

            <?php if ($price) : ?>
                <div class="saas-card__price"><?php echo esc_html($price); ?></div>
            <?php endif; ?>

            <?php if ($categories && !is_wp_error($categories)) : ?>
                <div class="saas-card__categories">
                    <?php foreach ($categories as $cat) : ?>
                        <span class="saas-card__category"><?php echo esc_html($cat->name); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="saas-card__actions">
                <a href="<?php the_permalink(); ?>" class="saas-card__btn saas-card__btn--details">
                    Ver Detalhes
                </a>
                <?php if ($purchase_url) : ?>
                    <a href="<?php echo esc_url($purchase_url); ?>" 
                       target="_blank" 
                       class="saas-card__btn saas-card__btn--buy">
                        Comprar Agora
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>