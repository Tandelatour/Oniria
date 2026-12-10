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
        'estilo' => 'arco',
    ]); ?>

    <section class="section">
        <div class="tarjeta-media">
            <img src="<?php echo esc_url(oniria_img('galeria/pexels-hannah-barata-776560167-27865631.webp')); ?>" alt="" loading="lazy">
            <div class="tarjeta-media-body">
                <p class="frase">Gracias por sumarte</p>
                <h2>Apoya a Oniria</h2>
                <p>Estamos preparando las formas de donar. Mientras tanto, escríbenos y te contamos cómo apoyar nuestros procesos de arte, salud mental y educación.</p>
                <p class="tarjeta-media-acciones">
                    <a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>">Contáctanos</a>
                    <a class="enlace" href="mailto:<?php echo esc_attr(oniria_contacto()['correo']); ?>"><?php echo esc_html(oniria_contacto()['correo']); ?></a>
                </p>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
