<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="main-header">
   <h2 class="site-title">
    <a href="<?php echo home_url(); ?>">
        <?php bloginfo('name'); ?>
    </a>
</h2>


    <nav>
        <?php
            wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container' => false
            ));
        ?>
    </nav>
     <?php get_search_form(); ?>

     <?php 
// عرض النص المكتوب في صفحة الإعدادات
$custom_text = get_option('hm_custom_text');

if ($custom_text) : ?>
    <div class="hm-custom-message">
        <?php echo esc_html($custom_text); ?>
    </div>
<?php endif; ?>

<?php 
// لو المستخدم فعّل الاختيار في الإعدادات
if (get_option('hm_enable_feature')) : ?>
    <div class="hm-feature-box">
        🚀 The feature is ENABLED and working!
    </div>
<?php endif; ?>


</header>

