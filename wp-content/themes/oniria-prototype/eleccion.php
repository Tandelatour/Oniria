<?php
/** Page de choix temporaire (voir inc/eleccion.php) : page blanche, deux boutons vers deux univers graphiques. */
?><!doctype html>
<html lang="<?php echo esc_attr(oniria_codigo(oniria_lang())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Oniria</title>
    <link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri('assets/fonts.css')); ?>">
    <style>
        *,*::before,*::after { box-sizing:border-box; }
        html,body { height:100%; margin:0; }
        body { display:grid; place-items:center; padding:32px 20px; color:#343438; background:#fff; font:300 17px/1.6 "Jost",Arial,sans-serif; text-align:center; }
        main { display:grid; justify-items:center; gap:28px; }
        img { width:92px; height:auto; }
        h1 { margin:0; font:400 clamp(30px,4vw,42px)/1.15 "Cormorant Garamond",Georgia,serif; letter-spacing:.02em; }
        p { margin:-12px 0 8px; color:#5b5b60; }
        .sitios { display:flex; flex-wrap:wrap; justify-content:center; gap:20px; }
        .sitios a { min-width:200px; padding:18px 36px; border:1px solid #343438; border-radius:999px; color:#343438; font-size:14px; font-weight:400; letter-spacing:.22em; text-decoration:none; text-transform:uppercase; transition:background .25s,color .25s; }
        .sitios a:hover,.sitios a:focus-visible { color:#fff; background:#343438; }
        .componer { color:#343438; text-underline-offset:5px; }
        .sitios a:focus-visible,.componer:focus-visible { outline:2px solid #876373; outline-offset:4px; }
    </style>
</head>
<body>
<main>
    <img src="<?php echo esc_url(oniria_img('logo-trazo.png')); ?>" alt="Oniria" width="360" height="338">
    <h1>Oniria</h1>
    <p><?php echo esc_html(oniria_t('Elige un estilo para descubrir el sitio.')); ?></p>
    <div class="sitios">
        <?php foreach (array_keys(oniria_sitios()) as $sitio) : ?>
            <a href="<?php echo esc_url(oniria_con_sitio(oniria_url(''), (string) $sitio)); ?>"><?php echo esc_html(sprintf(oniria_t('Sitio %s'), $sitio)); ?></a>
        <?php endforeach; ?>
    </div>
    <a class="componer" href="<?php echo esc_url(oniria_componer_url()); ?>"><?php echo esc_html(oniria_t('O compón el tuyo, eligiendo bloque por bloque')); ?></a>
</main>
</body>
</html>
