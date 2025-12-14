<?php get_header(); ?>

<div class="search-header">
    <div class="container">
        <h1 class="search-title">
            نتائج البحث عن: <span>"<?php echo get_search_query(); ?>"</span>
        </h1>
    </div>
</div>

<main class="search-main container">

    <?php if (have_posts()) : ?>

        <div class="search-grid">

            <?php while (have_posts()) : the_post(); ?>

                <article class="search-card">
                    <a href="<?php the_permalink(); ?>">

                        <div class="search-thumb">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium'); ?>
                            <?php endif; ?>
                        </div>

                        <h3 class="search-card-title"><?php the_title(); ?></h3>

                        <p class="search-excerpt">
                            <?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?>
                        </p>

                    </a>
                </article>

            <?php endwhile; ?>

        </div>

        <div class="pagination">
            <?php
            the_posts_pagination(array(
                'mid_size' => 1,
                'prev_text' => 'السابق',
                'next_text' => 'التالي',
            ));
            ?>
        </div>

    <?php else : ?>

        <p class="no-results">
            لا يوجد نتائج لبحثك. حاول بكلمة أخرى.
        </p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
