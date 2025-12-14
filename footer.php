[hm_message]
<footer class="main-footer">
    <div class="container">
        <p>© <?php echo date('Y'); ?> project. All rights reserved.</p>
    </div>
</footer>


<?php wp_footer(); ?>
</body>
</html>


<?php 
$custom_text = get_option('hm_custom_text');

if ($custom_text) {
    echo '<p class="hm-custom-message">' . esc_html($custom_text) . '</p>';
}
?>

