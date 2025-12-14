<?php get_header(); ?>

<main>
    <section class="hero">
    <div class="container">
        <h1>WELCOME TO WATCH SHOP</h1>
        <p>YOUR RICHNESS STARTS HERE.</p>
<a href="<?php echo home_url('/page-shop'); ?>" class="hero-btn">GET STARTED</a>
    </div>
</section>


<section class="latest-posts">
    <div class="container">
        <h2>Latest Posts</h2>

        <div class="posts-grid">
            <?php
                $posts = new WP_Query(array('posts_per_page' => 3));
                if ($posts->have_posts()):
                    while ($posts->have_posts()):
                        $posts->the_post();
            ?>
                <div class="post-card">
                    <?php if (has_post_thumbnail()): ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    <?php endif; ?>

                    <h3><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>

                    <a class="read-more" href="<?php the_permalink(); ?>">Read More</a>
                </div>

            <?php endwhile; endif; wp_reset_postdata(); ?>
        </div>
    </div>
</section>



</main>

<?php get_sidebar(); ?>

<?php get_footer(); ?>