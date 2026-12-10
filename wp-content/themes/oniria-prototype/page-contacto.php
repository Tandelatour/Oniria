<?php
/** Page Contacto : localisation, téléphone, courriel et réseaux. Un formulaire pourra s'ajouter plus tard. */
get_header();
$c = oniria_contacto();
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'slate',
        'frase'  => 'Hablemos',
        'titulo' => 'Contacto',
        'intro'  => '¿Necesitas hacernos una pregunta o pedir información? Escríbenos, con gusto te respondemos.',
        'imagen' => 'galeria/pexels-bobotaks-4583874.webp',
    ]); ?>

    <section class="section contacto-grid">
        <article>
            <h2>Localización</h2>
            <p><?php echo esc_html($c['lugar']); ?></p>
        </article>
        <article>
            <h2>Teléfono</h2>
            <p><a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $c['telefono'])); ?>"><?php echo esc_html($c['telefono']); ?></a></p>
        </article>
        <article>
            <h2>Correo</h2>
            <p><a href="mailto:<?php echo esc_attr($c['correo']); ?>"><?php echo esc_html($c['correo']); ?></a></p>
        </article>
        <?php if (array_filter($c['redes'])) : ?>
            <article>
                <h2>Nuestras redes</h2>
                <?php get_template_part('parts/redes'); ?>
            </article>
        <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
