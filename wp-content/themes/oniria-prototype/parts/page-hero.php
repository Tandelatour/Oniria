<?php
/**
 * Bandeau coloré des pages intérieures.
 * $args : titulo, intro, imagen (fichier dans assets/images), frase (optionnel), tono (primary|teal|sage|terracotta|slate).
 */
$args = wp_parse_args($args, ['titulo' => '', 'intro' => '', 'imagen' => '', 'frase' => '', 'tono' => 'primary']);
?>
<section class="page-hero tono-<?php echo esc_attr($args['tono']); ?>">
    <div class="page-hero-inner">
        <div class="page-hero-copy">
            <?php if ($args['frase']) : ?><p class="frase"><?php echo esc_html($args['frase']); ?></p><?php endif; ?>
            <h1><?php echo esc_html($args['titulo']); ?></h1>
            <?php if ($args['intro']) : ?><p class="page-hero-intro"><?php echo esc_html($args['intro']); ?></p><?php endif; ?>
        </div>
        <?php if ($args['imagen']) : ?>
            <div class="page-hero-art">
                <img class="mancha" src="<?php echo esc_url(oniria_img('watercolor-2.webp')); ?>" alt="">
                <img class="foto" src="<?php echo esc_url(oniria_img($args['imagen'])); ?>" alt="" loading="eager">
            </div>
        <?php endif; ?>
    </div>
    <?php get_template_part('parts/onda'); ?>
</section>
