<?php
/* 
Template Name: Shop Page 
*/
get_header(); 
?>

<div class="shop-header">
    <div class="container">
        <h1>Our Blog Posts</h1>
        <p>تصفح كل المقالات المعروضة في الموقع.</p>
    </div>
</div>

<main class="shop-main container">

    <div class="shop-grid">

        <?php
        // Query لكل البوستات
        $shop_posts = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 12,
            'paged' => get_query_var('paged') ? get_query_var('paged') : 1
        ));

        if ($shop_posts->have_posts()) :
            while ($shop_posts->have_posts()) : $shop_posts->the_post();
        ?>

            <article class="shop-card">
                <a href="<?php the_permalink(); ?>">

                    <div class="shop-thumb">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php endif; ?>
                    </div>

                    <h3 class="shop-title"><?php the_title(); ?></h3>

                    <p class="shop-excerpt">
                        <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                    </p>
                </a>
            </article>

        <?php endwhile; ?>

    </div>

    <div class="pagination">
        <?php
        echo paginate_links(array(
            'total' => $shop_posts->max_num_pages,
            'prev_text' => 'السابق',
            'next_text' => 'التالي'
        ));
        ?>
    </div>

    <?php endif; wp_reset_postdata(); ?>

</main>

<?php get_footer(); ?>
