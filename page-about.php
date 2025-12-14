<?php
/* 
Template Name: About Page
*/
get_header(); 
?>

<div class="about-header">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p class="about-sub">تعرف علينا أكتر</p>
    </div>
</div>

<main class="about-main container">

    <div class="about-content">
        <?php 
        while (have_posts()) : the_post();
            the_content();
        endwhile;
        ?>
    </div>

    <div class="about-features">
        <div class="feature-box">
            <h3>رؤيتنا</h3>
            <p>نقدّم أفضل محتوى وتجربة للمستخدم.</p>
        </div>

        <div class="feature-box">
            <h3>مهمتنا</h3>
            <p>تسخير التكنولوجيا لبناء مواقع سريعة وجذابة.</p>
        </div>

        <div class="feature-box">
            <h3>قيمنا</h3>
            <p>الشفافية – الجودة – الإبداع – الالتزام.</p>
        </div>
    </div>

</main>

<form id="atm-form">
    <input type="text" id="atm-message" name="messages" placeholder="اكتب الرسالة">
    <button type="submit">Send</button>
</form>

<?php get_footer(); ?>



