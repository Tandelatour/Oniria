<?php
/** Blog (page des articles) et modèle de secours pour tout autre contenu. */
get_header();
?>
<main id="contenido">
    <?php if (is_home()) : ?>
        <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'sage',
        'frase'  => oniria_t('Bitácora'),
            'titulo' => oniria_t('Blog'),
            'intro'  => oniria_t('Reflexiones, experiencias y noticias de Oniria.'),
            'imagen' => 'galeria/pexels-deeanacreates-1646953.webp',
        ]); ?>
    <?php endif; ?>

    <section class="section">
        <?php if (have_posts()) : ?>
            <div class="<?php echo is_singular() ? 'prose entrada' : 'card-grid'; ?>">
                <?php while (have_posts()) : the_post(); ?>
                    <?php if (is_singular()) : ?>
                        <article <?php post_class(); ?>>
                            <?php the_title('<h1>', '</h1>'); ?>
                            <?php the_content(); ?>
                        </article>
                    <?php else : ?>
                        <article <?php post_class('card'); ?>>
                            <?php if (has_post_thumbnail()) : the_post_thumbnail('large'); endif; ?>
                            <div class="card-body">
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <?php the_excerpt(); ?>
                            </div>
                        </article>
                    <?php endif; ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <div class="section-heading"><p class="frase"><?php echo esc_html(oniria_t('Muy pronto')); ?></p><h2><?php echo esc_html(oniria_t('Nuestras primeras reflexiones')); ?></h2><p><?php echo esc_html(oniria_t('Aquí compartiremos experiencias, procesos y noticias de Oniria.')); ?></p></div>
        <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
