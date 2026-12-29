<?php
/** Pied de page commun : paysage aquarelle en entier, réseaux, localisation et coordonnées. */
$c = oniria_contacto();
?>
<footer class="site-footer">
    <div class="footer-paisaje">
        <?php if (oniria_es_museo()) : get_template_part('parts/museo-pie'); else : ?>
        <img src="<?php echo esc_url(oniria_img('watercolor-landscape.webp')); ?>" alt="" width="2170" height="725">
        <?php endif; ?>
        <div class="footer-info">
            <?php get_template_part('parts/redes'); ?>
            <div class="footer-dato">
                <strong><?php echo esc_html(oniria_t('Localización')); ?></strong>
                <span><?php echo esc_html($c['lugar']); ?></span>
            </div>
            <div class="footer-dato">
                <strong><?php echo esc_html(oniria_t('Contacto')); ?></strong>
                <a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $c['telefono'])); ?>"><?php echo esc_html($c['telefono']); ?></a>
                <a href="mailto:<?php echo esc_attr($c['correo']); ?>"><?php echo esc_html($c['correo']); ?></a>
            </div>
            <div class="footer-dato footer-idioma">
                <strong><?php echo esc_html(oniria_t('Idioma')); ?></strong>
                <?php get_template_part('parts/idiomas'); ?>
            </div>
        </div>
    </div>
    <p class="footer-copy">
        <span>© <?php echo esc_html(wp_date('Y')); ?> Oniria · Consciencia Creativa A.C.</span>
        <?php foreach (oniria_paginas_legales() as $slug) : ?>
            <a href="<?php echo esc_url(oniria_url($slug)); ?>"><?php echo esc_html(oniria_pages()[$slug]); ?></a>
        <?php endforeach; ?>
        <button type="button" class="calma-toggle" aria-pressed="false"><span class="calma-interruptor" aria-hidden="true"></span><?php echo esc_html(oniria_t('Reducir animaciones')); ?></button>
    </p>
</footer>
<?php oniria_sitio_insignia(); ?>
<?php oniria_materia_script(); ?>
<?php wp_footer(); ?>
</body>
</html>
