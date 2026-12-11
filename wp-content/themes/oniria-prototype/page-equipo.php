<?php
/**
 * Page Equipo : une fiche par personne (portrait, nom, titres, courte présentation, « Saber más »),
 * et la page dédiée de chaque personne à l'adresse /equipo/<prenom-nom>/ (biographie complète).
 */
get_header();
$equipo  = oniria_datos('equipo');
$persona = oniria_persona_actual();
$tonos   = ['primary', 'sage', 'terracotta', 'teal', 'slate'];
?>
<main id="contenido">
<?php if (!$persona) : ?>
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'primary',
        'frase'  => oniria_t('Quienes hacen Oniria'),
        'titulo' => oniria_t('El equipo'),
        'intro'  => oniria_t('Psicólogas, arteterapeutas, educadoras y artistas que acompañan cada proceso desde la escucha y la creación.'),
        'imagen' => 'galeria/pexels-roberto-hund-5318960.webp',
        'estilo' => 'arco',
    ]); ?>

    <section class="section equipo" aria-label="<?php echo esc_attr(oniria_t('El equipo')); ?>">
        <ul class="equipo-grid">
            <?php foreach ($equipo as $i => $p) : $url = oniria_persona_url($p); ?>
                <li class="ficha tono-<?php echo esc_attr($tonos[$i % count($tonos)]); ?>">
                    <a class="ficha-retrato retrato-arco" href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true"><?php oniria_retrato($p); ?></a>
                    <h2 class="ficha-nombre"><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($p['nombre']); ?></a></h2>
                    <p class="ficha-titulos"><?php echo esc_html($p['titulos']); ?></p>
                    <p class="ficha-intro"><?php echo esc_html($p['intro']); ?></p>
                    <a class="ficha-mas" href="<?php echo esc_url($url); ?>"><?php echo esc_html(oniria_t('Saber más')); ?><span class="screen-reader-text"> — <?php echo esc_html($p['nombre']); ?></span><span aria-hidden="true"> →</span></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <?php get_template_part('parts/cta'); ?>

<?php else :
    $i     = array_search($persona['nombre'], array_column($equipo, 'nombre'), true);
    $tono  = $tonos[$i % count($tonos)];
    $antes = $equipo[($i - 1 + count($equipo)) % count($equipo)];
    $luego = $equipo[($i + 1) % count($equipo)];
    ?>
    <article class="persona-pagina tono-<?php echo esc_attr($tono); ?>">
        <header class="persona-hero">
            <div class="persona-hero-inner">
                <div class="persona-hero-retrato retrato-arco"><?php oniria_retrato($persona); ?></div>
                <div class="persona-hero-texto">
                    <a class="persona-volver" href="<?php echo esc_url(oniria_url('equipo')); ?>"><span aria-hidden="true">← </span><?php echo esc_html(oniria_t('El equipo')); ?></a>
                    <h1><?php echo esc_html($persona['nombre']); ?></h1>
                    <p class="persona-titulos"><?php echo esc_html($persona['titulos']); ?></p>
                    <p class="persona-intro"><?php echo esc_html($persona['intro']); ?></p>
                </div>
            </div>
        </header>

        <div class="section persona-bio-pagina">
            <div class="persona-bio-texto prose">
                <?php foreach ($persona['bio'] as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
            </div>
        </div>

        <nav class="persona-otras" aria-label="<?php echo esc_attr(oniria_t('El equipo')); ?>">
            <a class="persona-otra" href="<?php echo esc_url(oniria_persona_url($antes)); ?>" rel="prev">
                <span class="persona-otra-dir"><span aria-hidden="true">← </span><?php echo esc_html(oniria_t('Anterior')); ?></span>
                <span class="persona-otra-nombre"><?php echo esc_html($antes['nombre']); ?></span>
            </a>
            <a class="persona-otra persona-otra-sig" href="<?php echo esc_url(oniria_persona_url($luego)); ?>" rel="next">
                <span class="persona-otra-dir"><?php echo esc_html(oniria_t('Siguiente')); ?><span aria-hidden="true"> →</span></span>
                <span class="persona-otra-nombre"><?php echo esc_html($luego['nombre']); ?></span>
            </a>
        </nav>
    </article>

    <?php get_template_part('parts/cta'); ?>
<?php endif; ?>
</main>
<?php get_footer(); ?>
