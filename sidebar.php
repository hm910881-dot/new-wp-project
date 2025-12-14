<aside class="sidebar">

    <!-- البحث -->
    <div class="widget widget-search">
        <h3 class="widget-title">بحث</h3>
        <?php get_search_form(); ?>
    </div>

    <!-- الأقسام -->
    <div class="widget widget-categories">
        <h3 class="widget-title">الأقسام</h3>
        <ul>
            <?php
            wp_list_categories(array(
                'title_li' => '',
                'orderby' => 'name'
            ));
            ?>
        </ul>
    </div>

    <!-- أحدث المقالات -->
    <div class="widget widget-latest-posts">
        <h3 class="widget-title">أحدث المقالات</h3>
        <ul>
            <?php
            $latest = new WP_Query(array(
                'posts_per_page' => 5
            ));
            while ($latest->have_posts()): $latest->the_post();
            ?>
                <li>
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </li>
            <?php endwhile; wp_reset_postdata(); ?>
        </ul>
    </div>

</aside>
