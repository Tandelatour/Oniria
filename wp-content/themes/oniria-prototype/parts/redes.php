<?php
/** Réseaux sociaux en icônes : seuls ceux qui ont une URL dans oniria_contacto() deviennent des liens. */
$redes = oniria_contacto()['redes'];
$iconos = [
    'Instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.3" cy="6.7" r="1.3" fill="currentColor"/>',
    'Facebook'  => '<path fill="currentColor" d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H7.8v3h2.6V21z"/>',
    'LinkedIn'  => '<rect x="4" y="9" width="3.4" height="11" fill="currentColor"/><circle cx="5.7" cy="5.6" r="2" fill="currentColor"/><path fill="currentColor" d="M10 9h3.3v1.6c.5-.9 1.7-1.9 3.5-1.9 3.5 0 4.2 2.3 4.2 5.3v6h-3.4v-5.3c0-1.3 0-2.9-1.8-2.9s-2.1 1.4-2.1 2.8V20H10z"/>',
];
?>
<ul class="redes" aria-label="Redes sociales">
    <?php foreach ($redes as $nombre => $url) : ?>
        <?php $svg = '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">' . ($iconos[$nombre] ?? '') . '</svg>'; ?>
        <li>
            <?php if ($url) : ?>
                <a class="red" href="<?php echo esc_url($url); ?>" rel="noopener" target="_blank" aria-label="<?php echo esc_attr($nombre); ?>" title="<?php echo esc_attr($nombre); ?>"><?php echo $svg; // SVG fixe défini ci-dessus. ?></a>
            <?php else : ?>
                <span class="red" title="<?php echo esc_attr($nombre); ?> (enlace pendiente)"><?php echo $svg; // SVG fixe défini ci-dessus. ?><span class="screen-reader-text"><?php echo esc_html($nombre); ?></span></span>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>
