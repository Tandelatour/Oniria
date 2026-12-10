<?php
/** Blog (page des articles) et modèle de secours pour tout autre contenu. */
get_header();
?>
<main id="contenido">
    <?php if (is_home()) : ?>
        <?php get_template_part('parts/page-hero', null, [
        'tono'   => 'sage',
        'frase'  => 'Bitácora',
            'titulo' => 'Blog',
            'intro'  => 'Reflexiones, experiencias y noticias de Oniria.',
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
            <div class="section-heading"><h2>Próximamente</h2><p>Aún no hay artículos publicados.</p></div>
        <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
