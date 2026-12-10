<?php
/** Fallback template for content outside the homepage. */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
</header>
<main class="section">
    <?php while (have_posts()) : the_post(); ?>
        <article <?php post_class(); ?>>
            <?php if (is_singular()) : ?>
                <?php the_title('<h1>', '</h1>'); ?>
                <?php the_content(); ?>
            <?php else : ?>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <?php the_excerpt(); ?>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
    <?php the_posts_pagination(); ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
