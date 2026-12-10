<?php
/** Bord ondulé peint entre deux sections. $args['color'] : variable CSS de la section suivante. */
$color = $args['color'] ?? 'var(--cream)';
$flip  = !empty($args['flip']);
?>
<svg class="onda<?php echo $flip ? ' onda-flip' : ''; ?>" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true" style="color:<?php echo esc_attr($color); ?>">
    <path fill="currentColor" d="M0 52c120-28 230-40 360-22s250 46 390 34 260-58 400-56 210 30 290 40V90H0z"/>
    <path fill="currentColor" opacity=".45" d="M0 34c160 30 300 44 450 26s280-50 430-44 250 46 360 46 150-12 200-20V90H0z"/>
</svg>
