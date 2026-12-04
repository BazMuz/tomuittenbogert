<?php
/** Template Name: Diensten Template */
?>
<?php get_header(); ?>
<?php while (have_posts()): ?>
    <?php the_post(); ?>

    <?php get_template_part('template-parts/partials/hero-section'); ?>

    <?php get_template_part('template-parts/partials/content-section'); ?>

    <?php get_template_part('template-parts/components/grid'); ?>
<?php endwhile; ?>
<?php get_footer(); ?>
