<?php
/**
 * Page légale (Aviso de privacidad, Aviso legal) : texte de inc/legal.php dans la langue affichée.
 * $args : slug (clé du texte dans inc/legal.php).
 */
$texto = oniria_datos('legal')[$args['slug']];
?>
<main id="contenido">
    <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'slate',
        'frase'  => $texto['frase'],
        'titulo' => $texto['titulo'],
        'intro'  => $texto['intro'],
    ]); ?>

    <section class="section legal">
        <div class="prose legal-texto">
            <?php foreach ($texto['secciones'] as [$titulo, $contenidos]) : ?>
                <h2><?php echo esc_html($titulo); ?></h2>
                <?php foreach ($contenidos as $contenido) : ?>
                    <?php if (is_array($contenido)) : ?>
                        <ul><?php foreach ($contenido as $item) : ?><li><?php echo oniria_legal_texto($item); ?></li><?php endforeach; ?></ul>
                    <?php else : ?>
                        <p><?php echo oniria_legal_texto($contenido); ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <p class="legal-fecha"><?php echo esc_html($texto['actualizado']); ?></p>
        </div>
    </section>
</main>
