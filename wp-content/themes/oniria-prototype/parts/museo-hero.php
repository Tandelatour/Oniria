<?php
/** Sitio 5 : bandeau des pages intérieures. Fond uni, titre, une image découpée net sur un aplat. $args : voir page-hero.php. */
[$foto, $corte, $color] = oniria_museo_portada(oniria_actual());
?>
<section class="page-hero m-portada">
    <div class="m-portada-inner">
        <div class="m-portada-texto">
            <?php if ($args['frase']) : ?><p class="m-rotulo"><?php echo esc_html($args['frase']); ?></p><?php endif; ?>
            <h1><?php echo esc_html($args['titulo']); ?></h1>
            <?php if ($args['intro']) : ?><p class="page-hero-intro"><?php echo esc_html($args['intro']); ?></p><?php endif; ?>
        </div>
        <div class="m-portada-arte m-corte-<?php echo esc_attr($corte); ?>">
            <?php if ($color) { echo oniria_museo_mancha(strlen($foto), 'c-' . $color); } // SVG fixe. ?>
            <img src="<?php echo esc_url(oniria_img('museo/' . $foto)); ?>" alt="" width="900" height="<?php echo 'recorte' === $corte ? 1050 : 1125; ?>">
        </div>
    </div>
</section>
