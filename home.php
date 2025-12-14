<?php get_header(); ?>

<div class="archive-header">
    <div class="container">
        <h1 class="archive-title">
            <?php the_archive_title(); ?>
        </h1>
        <p class="archive-desc">
            تصفح كل المقالات المرتبطة بهذا القسم أو الوسم أو التاريخ.
        </p>
    </div>
</div>

<main class="archive-main container">

    <div class="archive-grid">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <article class="archive-card">
                <a href="<?php the_permalink(); ?>">
                    <div class="archive-thumbnail">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php endif; ?>
                    </div>

                    <h3 class="archive-card-title"><?php the_title(); ?></h3>

                    <div class="archive-meta">
                        <span><?php echo get_the_date(); ?></span>
                        <span>—</span>
                        <span><?php the_author(); ?></span>
                    </div>
                </a>
            </article>

        <?php endwhile; ?>

    </div>

    <div class="pagination">
        <?php the_posts_pagination(array(
            'mid_size' => 1,
            'prev_text' => 'السابق',
            'next_text' => 'التالي',
        )); ?>
    </div>

    <?php else : ?>
        <p class="no-posts">لا توجد مقالات متاحة.</p>
    <?php endif; ?>

</main>

<?php get_footer(); ?>
