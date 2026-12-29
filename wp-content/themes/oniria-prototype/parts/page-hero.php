<?php
/**
 * Bandeau coloré des pages intérieures.
 * $args : titulo, intro, imagen (fichier dans assets/images), frase (optionnel),
 *         tono (primary|teal|sage|terracotta|slate),
 *         estilo (circulo : photo ronde | arco : photo en arche | banda : photo en fond, teintée).
 */
$args = wp_parse_args($args, ['titulo' => '', 'intro' => '', 'imagen' => '', 'frase' => '', 'tono' => 'primary', 'estilo' => 'circulo']);
if (oniria_es_museo()) {
    get_template_part('parts/museo-hero', null, $args);
    return;
}
// Tache d'aquarelle accordée au ton du bandeau.
$manchas = ['primary' => 'watercolor-2.webp', 'teal' => 'watercolor-4.webp', 'terracotta' => 'watercolor-4.webp', 'slate' => 'watercolor-2.webp', 'sage' => 'watercolor-1.webp'];
$mancha  = $manchas[$args['tono']] ?? 'watercolor-2.webp';
$banda   = 'banda' === $args['estilo'] && $args['imagen'];
?>
<section class="page-hero tono-<?php echo esc_attr($args['tono']); ?> estilo-<?php echo esc_attr($args['estilo']); ?>">
    <?php if ($banda) : ?>
        <?php echo oniria_foto($args['imagen'], 'page-hero-fondo', '', false); ?>
    <?php endif; ?>
    <div class="page-hero-inner">
        <div class="page-hero-copy">
            <?php if ($args['frase']) : ?><p class="frase"><?php echo esc_html($args['frase']); ?></p><?php endif; ?>
            <h1><?php echo esc_html($args['titulo']); ?></h1>
            <?php if ($args['intro']) : ?><p class="page-hero-intro"><?php echo esc_html($args['intro']); ?></p><?php endif; ?>
        </div>
        <?php if ($args['imagen'] && !$banda) : ?>
            <div class="page-hero-art">
                <img class="mancha" src="<?php echo esc_url(oniria_img($mancha)); ?>" alt="">
                <?php echo oniria_foto($args['imagen'], 'foto', '', false); ?>
            </div>
        <?php endif; ?>
    </div>
    <?php get_template_part('parts/onda'); ?>
</section>
