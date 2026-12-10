<?php /** Bandeau d'appel au contact, en bas des pages. */ ?>
<section class="cta">
    <div class="cta-inner">
        <div>
            <p class="frase"><?php echo esc_html(oniria_t('Construyamos juntas')); ?></p>
            <h2><?php echo esc_html(oniria_t('Las artes abren posibilidades para sentir, pensar y transformar.')); ?></h2>
        </div>
        <div class="cta-card">
            <p><?php echo esc_html(oniria_t('¿Te interesa colaborar con Oniria, inscribirte a un diplomado o agendar una sesión?')); ?></p>
            <a class="button" href="<?php echo esc_url(oniria_url('contacto')); ?>"><?php echo esc_html(oniria_t('Contáctanos')); ?></a>
        </div>
    </div>
</section>
