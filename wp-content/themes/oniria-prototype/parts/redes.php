<?php
/** Réseaux sociaux : seuls ceux qui ont une URL dans oniria_contacto() deviennent des liens. */
$redes = oniria_contacto()['redes'];
?>
<ul class="redes" aria-label="Redes sociales">
    <?php foreach ($redes as $nombre => $url) : ?>
        <li><?php if ($url) : ?><a href="<?php echo esc_url($url); ?>" rel="noopener" target="_blank"><?php echo esc_html($nombre); ?></a><?php else : ?><span><?php echo esc_html($nombre); ?></span><?php endif; ?></li>
    <?php endforeach; ?>
</ul>
