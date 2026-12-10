<?php
/** Page Donar : soutenir Oniria (modalités à définir). */
get_header();
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'terracotta',
        'frase'  => 'Súmate',
        'titulo' => 'Donar',
        'intro'  => 'Tu apoyo nos permite seguir abriendo espacios donde las artes acompañan, educan y transforman.',
        'imagen' => 'galeria/pexels-diva-plavalaguna-6146693.webp',
    ]); ?>

    <section class="section">
        <div class="section-heading"><h2>Próximamente</h2><p>Muy pronto compartiremos aquí las formas de donar. Mientras tanto, escríbenos si quieres apoyar a Oniria.</p></div>
        <p class="centrado"><a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>">Contáctanos</a></p>
    </section>
</main>
<?php get_footer(); ?>
