<?php
/**
 * Template Name: Contact Page
 */
get_header();
?>

<section class="contact-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Feel free to reach out using the form below.</p>
    </div>
</section>

<main class="contact-main container">

    <div class="contact-form-wrapper">

        <?php
        if ( isset($_POST['contact_submit']) ) {

            $name    = sanitize_text_field($_POST['name']);
            $email   = sanitize_email($_POST['email']);
            $msg     = sanitize_textarea_field($_POST['message']);

            echo "<div class='contact-success'>تم إرسال رسالتك بنجاح 🎉</div>";
        }
        ?>

        <form class="contact-form" method="post" action="">
            <label>الاسم</label>
            <input type="text" name="name" required>

            <label>البريد الإلكتروني</label>
            <input type="email" name="email" required>

            <label>الرسالة</label>
            <textarea name="message" required></textarea>

            <button type="submit" name="contact_submit">Send</button>
        </form>

    </div>

</main>

<?php get_footer(); ?>
