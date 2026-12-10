<?php
/**
 * Bandeau d'en-tête des pages intérieures.
 * $args : titulo, intro (optionnel), imagen (fichier dans assets/images), frase (optionnel).
 */
$args = wp_parse_args($args, ['titulo' => '', 'intro' => '', 'imagen' => '', 'frase' => '']);
?>
<section class="page-hero">
    <div class="page-hero-copy">
        <h1><?php echo esc_html($args['titulo']); ?></h1>
        <?php if ($args['intro']) : ?><p><?php echo esc_html($args['intro']); ?></p><?php endif; ?>
        <?php if ($args['frase']) : ?><p class="frase"><?php echo esc_html($args['frase']); ?></p><?php endif; ?>
    </div>
    <?php if ($args['imagen']) : ?>
        <div class="page-hero-art"><img src="<?php echo esc_url(oniria_img($args['imagen'])); ?>" alt="" loading="eager"></div>
    <?php endif; ?>
</section>
