<?php
/** Sélecteur de langue : renvoie vers la même page dans chaque langue. */
?>
<nav class="idiomas" aria-label="<?php echo esc_attr(oniria_t('Idioma')); ?>">
    <?php foreach (oniria_idiomas() as $lang => $nombre) : ?>
        <a href="<?php echo esc_url(oniria_url_actual($lang) ?? oniria_url('', $lang)); ?>" hreflang="<?php echo esc_attr(oniria_codigo($lang)); ?>" lang="<?php echo esc_attr(oniria_codigo($lang)); ?>"<?php echo oniria_lang() === $lang ? ' aria-current="true"' : ''; ?>><?php echo esc_html($nombre); ?></a>
    <?php endforeach; ?>
</nav>
