<?php get_header(); ?>

<main class="single-post-page">
    <div class="container">

        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
        ?>

            <article class="single-post">

                <h1><?php the_title(); ?></h1>

                <p class="post-meta">
                    Published on: <?php echo get_the_date(); ?>  
                    | By: <?php the_author(); ?>
                </p>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="post-content">
                    <?php the_content(); ?>
                </div>

                <hr>

<div class="related-posts">
    <h2>Related Posts</h2>

    <div class="related-grid">
        <?php
        $current_id = get_the_ID();

       $categories = wp_get_post_categories($current_id);

$related = new WP_Query(array(
    'category__in' => $categories,
    'post__not_in' => array($current_id),
    'posts_per_page' => 3,
    'orderby' => 'rand'
));


        if ($related->have_posts()):
            while ($related->have_posts()): $related->the_post();
        ?>
            <div class="related-card">
                <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php endif; ?>
                    <h4><?php the_title(); ?></h4>
                </a>
            </div>
        <?php endwhile; endif; wp_reset_postdata(); ?>
    </div>
</div>


            </article>

        <?php
            endwhile;
        endif;
        ?>

    </div>
</main>

<?php get_sidebar(); ?>

<?php get_footer(); ?>
