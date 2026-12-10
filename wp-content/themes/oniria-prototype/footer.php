<?php
/** Pied de page commun : coordonnées et réseaux. */
$c = oniria_contacto();
?>
<footer class="site-footer">
    <div class="footer-brand">
        <strong>Oniria · Consciencia Creativa A.C.</strong>
        <span><?php echo esc_html($c['lugar']); ?></span>
    </div>
    <div class="footer-contact">
        <a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $c['telefono'])); ?>"><?php echo esc_html($c['telefono']); ?></a>
        <a href="mailto:<?php echo esc_attr($c['correo']); ?>"><?php echo esc_html($c['correo']); ?></a>
    </div>
    <?php get_template_part('parts/redes'); ?>
    <span class="footer-copy">© <?php echo esc_html(wp_date('Y')); ?> Oniria</span>
</footer>
<?php wp_footer(); ?>
</body>
</html>
