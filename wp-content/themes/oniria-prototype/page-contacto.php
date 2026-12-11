<?php
/** Page Contacto : localisation, téléphone, courriel et réseaux. Un formulaire pourra s'ajouter plus tard. */
get_header();
$c = oniria_contacto();
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'slate',
        'frase'  => oniria_t('Hablemos'),
        'titulo' => oniria_t('Contacto'),
        'intro'  => oniria_t('¿Necesitas hacernos una pregunta o pedir información? Escríbenos, con gusto te respondemos.'),
        'imagen' => 'galeria/pexels-bobotaks-4583874.webp',
    ]); ?>

    <section class="section contacto-grid">
        <article>
            <h2><?php echo esc_html(oniria_t('Localización')); ?></h2>
            <p><?php echo esc_html($c['lugar']); ?></p>
        </article>
        <article>
            <h2><?php echo esc_html(oniria_t('Teléfono')); ?></h2>
            <p><a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $c['telefono'])); ?>"><?php echo esc_html($c['telefono']); ?></a></p>
        </article>
        <article>
            <h2><?php echo esc_html(oniria_t('Correo')); ?></h2>
            <p><a href="mailto:<?php echo esc_attr($c['correo']); ?>"><?php echo esc_html($c['correo']); ?></a></p>
        </article>
        <?php if (array_filter($c['redes'])) : ?>
            <article>
                <h2><?php echo esc_html(oniria_t('Nuestras redes')); ?></h2>
                <?php get_template_part('parts/redes'); ?>
            </article>
        <?php endif; ?>
    </section>

    <section class="section contacto-privacidad">
        <p><?php
        // Aviso de privacidad simplificado (LFPDPPP) : responsable, données, finalités, et lien vers l'avis complet.
        printf(
            esc_html(oniria_t('Al escribirnos, %1$s trata tu nombre, tus datos de contacto y tu mensaje únicamente para responderte y, si lo solicitas, para darte seguimiento. No los compartimos con nadie. Consulta nuestro %2$s para conocer tus derechos.')),
            'Oniria Consciencia Creativa A.C.',
            '<a href="' . esc_url(oniria_url('aviso-de-privacidad')) . '">' . esc_html(mb_strtolower(oniria_t('Aviso de privacidad'))) . '</a>'
        );
        ?></p>
    </section>
</main>
<?php get_footer(); ?>
