<?php
/**
 * Page TEMPORAIRE « Componer mi sitio » (/?componer=1, aussi /fr/ et /en/) : pour chaque page, on passe
 * d'une version à l'autre de chaque bloc (Sitios 1 à 5), on voit la page assemblée, on la télécharge en image
 * et on envoie ses choix par un lien (les choix sont dans l'adresse, rien n'est enregistré sur le serveur).
 *
 * Les blocs sont des images de assets/comparador/, produites par herramientas/comparador/capturar.js
 * (à relancer quand un des sites change). Disparaît avec ONIRIA_ELECCION (inc/eleccion.php).
 */
function oniria_componer_url(): string
{
    return oniria_url('') . '?componer=1';
}

/** Pages et blocs, dans l'ordre d'affichage, avec leurs noms et les dimensions des images. */
function oniria_componer_datos(): array
{
    $nombres = [
        'portada'    => oniria_t('Encabezado y portada'),
        'resumen'    => oniria_t('Presentación'),
        'pilares'    => oniria_t('Pilares'),
        'voces'      => oniria_t('Citas'),
        'franja'     => oniria_t('Banda de imágenes'),
        'historia'   => oniria_t('Historia y misión'),
        'preguntas'  => oniria_t('Preguntas frecuentes'),
        'paginas'    => oniria_t('Accesos a las páginas'),
        'servicios'  => oniria_t('Lista de servicios'),
        'areas'      => oniria_t('Áreas temáticas'),
        'puente'     => oniria_t('Invitación'),
        'diplomados' => oniria_t('Lista de diplomados'),
        'mision'     => oniria_t('Misión, visión y valores'),
        'equipo'     => oniria_t('Avance del equipo'),
        'personas'   => oniria_t('Fichas del equipo'),
        'formas'     => oniria_t('Formas de participar'),
        'datos'      => oniria_t('Datos de contacto'),
        'cta'        => oniria_t('Banda de contacto'),
        'pie'        => oniria_t('Pie de página'),
    ];
    $medidas = json_decode((string) file_get_contents(dirname(__DIR__) . '/assets/comparador/bloques.json'), true) ?: [];
    $paginas = [];
    foreach (['inicio' => oniria_t('Inicio')] + oniria_pages() + ['comun' => ''] as $slug => $titulo) {
        if (!isset($medidas[$slug])) {
            continue;
        }
        $bloques = [];
        foreach ($medidas[$slug] as $id => $versiones) {
            $bloques[] = ['id' => $id, 'nombre' => $nombres[$id] ?? $id, 'v' => (object) $versiones];
        }
        $paginas[] = ['id' => $slug, 'nombre' => $titulo, 'bloques' => $bloques];
    }
    return $paginas;
}

if (ONIRIA_ELECCION) {
    // Avant la page de choix (priorité 20).
    add_action('template_redirect', function () {
        if (is_front_page() && isset($_GET['componer'])) {
            require dirname(__DIR__) . '/componer.php';
            exit;
        }
    }, 15);
}
