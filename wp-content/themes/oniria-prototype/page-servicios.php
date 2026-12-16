<?php
/**
 * Page Servicios, pour les personnes et les communautés : arteterapia individual, arte comunitario, mediación artística.
 * Capacitaciones a organizaciones à la suite (retour d'Aleida, 16/12) ; les diplomados ont leur page (/formacion/).
 */
get_header();
$servicios = oniria_datos('servicios');
$cap       = oniria_datos('capacitaciones');
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'primary',
        'frase'  => oniria_t('Para personas y comunidades'),
        'titulo' => oniria_t('Servicios'),
        'intro'  => oniria_t('Acompañamos a personas, grupos y comunidades a través de las artes, en espacios presenciales y en línea.'),
        'imagen' => 'galeria/pexels-anete-lusina-31280577.webp',
        'estilo' => 'arco',
    ]); ?>

    <nav class="subnav" aria-label="<?php echo esc_attr(oniria_t('Servicios')); ?>">
        <?php foreach ($servicios as $s) : ?>
            <a class="tono-<?php echo esc_attr($s['tono']); ?>" href="#<?php echo esc_attr($s['id']); ?>"><?php echo esc_html($s['corto']); ?></a>
        <?php endforeach; ?>
        <a class="tono-teal" href="#capacitaciones"><?php echo esc_html(oniria_t('Capacitaciones')); ?></a>
    </nav>

    <?php foreach ($servicios as $n => $s) : ?>
        <section class="section servicio tono-<?php echo esc_attr($s['tono']); ?><?php echo $n % 2 ? ' servicio-reverso' : ''; ?>" id="<?php echo esc_attr($s['id']); ?>" aria-labelledby="<?php echo esc_attr($s['id']); ?>-titulo">
            <figure class="servicio-foto">
                <?php echo oniria_foto($s['foto']); ?>
            </figure>
            <div class="servicio-texto prose">
                <p class="servicio-num"><?php echo esc_html(sprintf('%02d', $n + 1)); ?></p>
                <h2 id="<?php echo esc_attr($s['id']); ?>-titulo"><?php echo esc_html($s['titulo']); ?></h2>
                <?php foreach ($s['intro'] as $i => $p) : ?>
                    <p class="<?php echo 0 === $i ? 'lead' : ''; ?>"><?php echo esc_html($p); ?></p>
                <?php endforeach; ?>
                <?php if (!empty($s['nota'])) : ?><p class="nota"><?php echo esc_html($s['nota']); ?></p><?php endif; ?>

                <?php foreach ($s['bloques'] as $b) : ?>
                    <?php if (!empty($b['datos'])) : ?>
                        <h3><?php echo esc_html($b['titulo']); ?></h3>
                        <dl class="datos">
                            <?php foreach ($b['datos'] as $k => $v) : ?>
                                <div><dt><?php echo esc_html($k); ?></dt><dd><?php echo esc_html($v); ?></dd></div>
                            <?php endforeach; ?>
                        </dl>
                    <?php elseif (!empty($b['lista'])) : ?>
                        <h3><?php echo esc_html($b['titulo']); ?></h3>
                        <ul class="beneficios">
                            <?php foreach ($b['lista'] as $item) :
                                $partes = explode(': ', $item, 2);
                                ?>
                                <li><?php if (2 === count($partes)) : ?><strong><?php echo esc_html(rtrim($partes[0]) . ('fr' === oniria_lang() ? ' :' : ':')); ?></strong> <?php echo esc_html($partes[1]); ?><?php else : echo esc_html($item); endif; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <details class="desplegable"<?php echo !empty($b['abierto']) ? ' open' : ''; ?>>
                            <summary><?php echo esc_html($b['titulo']); ?></summary>
                            <?php foreach ($b['textos'] as $p) : ?><p><?php echo esc_html($p); ?></p><?php endforeach; ?>
                        </details>
                    <?php endif; ?>
                <?php endforeach; ?>

                <a class="button button-tono" href="<?php echo esc_url(oniria_url('contacto')); ?>"><?php echo esc_html($s['boton']); ?></a>
            </div>
        </section>
    <?php endforeach; ?>

    <section class="section servicio tono-teal<?php echo count($servicios) % 2 ? ' servicio-reverso' : ''; ?>" id="capacitaciones" aria-labelledby="capacitaciones-titulo">
        <figure class="servicio-foto">
            <?php echo oniria_foto('pexels-shvetsa-5642025.webp'); ?>
        </figure>
        <div class="servicio-texto prose">
            <p class="servicio-num"><?php echo esc_html(sprintf('%02d', count($servicios) + 1)); ?></p>
            <h2 id="capacitaciones-titulo"><?php echo esc_html(oniria_t('Capacitaciones a organizaciones')); ?></h2>
            <?php foreach ($cap['intro'] as $i => $p) : ?>
                <p class="<?php echo 0 === $i ? 'lead' : ''; ?>"><?php echo esc_html($p); ?></p>
            <?php endforeach; ?>
            <ul class="etiquetas">
                <li><?php echo esc_html(oniria_t('Escuelas')); ?></li><li><?php echo esc_html(oniria_t('Empresas')); ?></li><li><?php echo esc_html(oniria_t('Asociaciones')); ?></li><li><?php echo esc_html(oniria_t('Colectivos')); ?></li>
            </ul>
        </div>
    </section>

    <section class="section areas" aria-labelledby="areas-titulo">
        <div class="section-heading">
            <h2 id="areas-titulo"><?php echo esc_html(oniria_t('Áreas temáticas')); ?></h2>
        </div>
        <ol class="areas-grid">
            <?php foreach ($cap['areas'] as $area => $temas) : ?>
                <li>
                    <h3><?php echo esc_html($area); ?></h3>
                    <ul><?php foreach ($temas as $t) : ?><li><?php echo esc_html($t); ?></li><?php endforeach; ?></ul>
                </li>
            <?php endforeach; ?>
        </ol>
        <div class="como">
            <h3><?php echo esc_html(oniria_t('¿Cómo trabajamos?')); ?></h3>
            <p><?php echo esc_html($cap['como']); ?></p>
            <a class="button button-teal" href="<?php echo esc_url(oniria_url('contacto')); ?>"><?php echo esc_html(oniria_t('Solicita una capacitación')); ?></a>
        </div>
    </section>

    <section class="section puente">
        <div class="puente-inner">
            <p class="frase"><?php echo esc_html(oniria_t('Para profesionales')); ?></p>
            <h2><?php echo esc_html(oniria_t('Diplomados')); ?></h2>
            <p><?php echo esc_html(oniria_t('¿Quieres formarte en arteterapia y mediación artística? Descubre nuestros diplomados para profesionales.')); ?></p>
            <a class="button button-sage" href="<?php echo esc_url(oniria_url('formacion')); ?>"><?php echo esc_html(oniria_t('Ver los diplomados')); ?></a>
        </div>
    </section>

    <?php get_template_part('parts/cta'); ?>
</main>
<?php get_footer(); ?>
