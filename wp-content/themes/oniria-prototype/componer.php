<?php
/** Page temporaire « Componer mi sitio » (voir inc/componer.php). */
$datos = [
    'base'    => get_theme_file_uri('assets/comparador/'),
    'version' => ONIRIA_VERSION,
    'url'     => oniria_componer_url(),
    'paginas' => oniria_componer_datos(),
    't'       => [
        'sitio'      => oniria_t('Sitio %s'),
        'ninguno'    => oniria_t('Sin este bloque'),
        'todas'      => oniria_t('Igual en todas las páginas'),
        'preparando' => oniria_t('Preparando la imagen…'),
        'lista'      => oniria_t('Imagen lista.'),
        'error'      => oniria_t('No se pudo crear la imagen. Inténtalo de nuevo.'),
        'copiado'    => oniria_t('Enlace copiado.'),
        'mensaje'    => oniria_t('Esta es mi composición para el sitio de Oniria:'),
        'ver'        => oniria_t('Ver el resultado'),
        'editar'     => oniria_t('Volver a los bloques'),
        'comun'      => oniria_t('En todas las páginas'),
    ],
];
?><!doctype html>
<html lang="<?php echo esc_attr(oniria_codigo(oniria_lang())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo esc_html(oniria_t('Componer mi sitio')); ?> – Oniria</title>
    <link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri('assets/fonts.css')); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri('assets/css/componer.css') . '?v=' . ONIRIA_VERSION); ?>">
</head>
<body>
<header class="barra">
    <div class="barra-fila">
        <a class="volver" href="<?php echo esc_url(oniria_sitio_url('elegir')); ?>"><span aria-hidden="true">←</span> <?php echo esc_html(oniria_t('Ver los sitios')); ?></a>
        <div class="vista" role="group" aria-label="<?php echo esc_attr(oniria_t('Pantalla')); ?>">
            <button type="button" data-vista="d"><?php echo esc_html(oniria_t('Computadora')); ?></button>
            <button type="button" data-vista="m"><?php echo esc_html(oniria_t('Teléfono')); ?></button>
        </div>
        <div class="acciones">
            <button type="button" class="boton" id="descargar"><?php echo esc_html(oniria_t('Descargar esta página')); ?></button>
            <button type="button" class="boton boton-lleno" id="enviar"><?php echo esc_html(oniria_t('Enviar mis elecciones')); ?></button>
        </div>
    </div>
    <nav class="pestanas" id="pestanas" aria-label="<?php echo esc_attr(oniria_t('Páginas')); ?>"></nav>
</header>
<main>
    <div class="ayuda">
        <p><?php echo esc_html(oniria_t('Elige un número para cambiar la versión de cada bloque. Tus elecciones se guardan solas.')); ?></p>
        <div class="toda" id="toda" role="group" aria-labelledby="toda-texto"><span id="toda-texto"><?php echo esc_html(oniria_t('Toda la página en')); ?></span></div>
        <button type="button" class="enlace" id="resultado" aria-pressed="false"><?php echo esc_html(oniria_t('Ver el resultado')); ?></button>
    </div>
    <div class="lienzo" id="lienzo"></div>
</main>

<dialog id="inicio-dialogo" aria-labelledby="inicio-titulo">
    <h1 id="inicio-titulo" tabindex="-1" autofocus><?php echo esc_html(oniria_t('Compón tu sitio')); ?></h1>
    <p><?php echo esc_html(oniria_t('¿De qué sitio quieres partir? Después podrás cambiar cada bloque.')); ?></p>
    <div class="partidas" id="partidas"></div>
</dialog>

<dialog id="enviar-dialogo" aria-labelledby="enviar-titulo">
    <h2 id="enviar-titulo"><?php echo esc_html(oniria_t('Mis elecciones')); ?></h2>
    <dl id="recuento"></dl>
    <div class="enviar-botones">
        <a class="boton boton-lleno" id="whatsapp" target="_blank" rel="noopener"><?php echo esc_html(oniria_t('Enviar por WhatsApp')); ?></a>
        <button type="button" class="boton" id="copiar"><?php echo esc_html(oniria_t('Copiar el enlace')); ?></button>
        <button type="button" class="enlace" id="cerrar"><?php echo esc_html(oniria_t('Cerrar')); ?></button>
    </div>
</dialog>
<p class="aviso" id="aviso" role="status"></p>
<script>window.oniriaComponer=<?php echo wp_json_encode($datos, JSON_HEX_TAG | JSON_HEX_AMP); ?>;</script>
<script src="<?php echo esc_url(get_theme_file_uri('assets/js/componer.js') . '?v=' . ONIRIA_VERSION); ?>"></script>
</body>
</html>
