<?php
/*
Plugin Name: HM Advanced Tracker
Description: Custom AJAX message sender (no conflicts)
Version: 1.0
Author: Hassan Mohamed
*/

// 1) Register CPT
add_action('init', 'atm_register_testimonials_cpt');
function atm_register_testimonials_cpt() {
    register_post_type('testimonial', array(
        'label' => 'Testimonials',
        'public' => true,
        'menu_icon' => 'dashicons-testimonial',
        'supports' => array('title', 'editor', 'thumbnail'),
    ));
}

// 2) Add Meta Fields
add_action('add_meta_boxes', 'atm_meta_boxes');
function atm_meta_boxes() {
    add_meta_box('atm_details', 'Testimonial Details', 'atm_meta_html', 'testimonial');
}

function atm_meta_html($post) {
    $rating = get_post_meta($post->ID, 'atm_rating', true);
    $job    = get_post_meta($post->ID, 'atm_job', true);
    ?>
    <label>Rating (1–5):</label>
    <input type="number" name="atm_rating" value="<?php echo esc_attr($rating); ?>" min="1" max="5">

    <br><br>

    <label>Job Title:</label>
    <input type="text" name="atm_job" value="<?php echo esc_attr($job); ?>" style="width:100%;">
    <?php
}

add_action('save_post', 'atm_save_meta');
function atm_save_meta($post_id) {
    if (isset($_POST['atm_rating'])) {
        update_post_meta($post_id, 'atm_rating', sanitize_text_field($_POST['atm_rating']));
    }
    if (isset($_POST['atm_job'])) {
        update_post_meta($post_id, 'atm_job', sanitize_text_field($_POST['atm_job']));
    }
}

// 3) Shortcode
add_shortcode('testimonials', 'atm_display_testimonials');
function atm_display_testimonials() {
    $q = new WP_Query(array('post_type' => 'testimonial'));

    ob_start();
    echo "<div class='atm-wrapper'>";
    while ($q->have_posts()) {
        $q->the_post();
        $rating = get_post_meta(get_the_ID(), 'atm_rating', true);
        $job    = get_post_meta(get_the_ID(), 'atm_job', true);

        echo "<div class='atm-item'>
                <h3>" . get_the_title() . "</h3>
                <p><strong>Job:</strong> $job</p>
                <p><strong>Rating:</strong> $rating ⭐</p>
                <p>" . get_the_content() . "</p>
              </div>";
    }
    echo "</div>";

    return ob_get_clean();
}

// 4) AJAX Submission
add_action('wp_enqueue_scripts', 'atm_scripts');
function atm_scripts() {
    wp_enqueue_script('atm-js', plugin_dir_url(__FILE__) . 'assets/js/atm.js', array('jquery'), false, true);
    wp_localize_script('atm-js', 'atm_ajax', array(
        'url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('atm_nonce')
    ));
}

add_action('wp_ajax_atm_submit', 'atm_submit');
add_action('wp_ajax_nopriv_atm_submit', 'atm_submit');

function atm_submit() {

    check_ajax_referer('atm_nonce');

    $title = sanitize_text_field($_POST['name']);
    $content = sanitize_textarea_field($_POST['message']);

    $post_id = wp_insert_post(array(
        'post_type' => 'testimonial',
        'post_status' => 'pending',
        'post_title' => $title,
        'post_content' => $content
    ));

    wp_send_json_success("Thanks! Your testimonial is pending review.");
}

function atm_form_html() {
    ob_start(); ?>
    
    <div class="atm-form">
        <h3>Send a Message</h3>

        <input type="text" id="atm_name" placeholder="Your Name">
        <input type="email" id="atm_email" placeholder="Your Email">
        <textarea id="atm_message" placeholder="Your Message"></textarea>

        <button id="atm_send">Send</button>

        <div class="atm-alert" id="atm_alert"></div>
    </div>

    <?php
    return ob_get_clean();
}
add_shortcode('atm_form', 'atm_form_html');


function atm_register_cpt() {
    register_post_type('atm_message', array(
        'label' => 'ATM Messages',
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-email',
        'supports' => array('title', 'editor')
    ));
}
add_action('init', 'atm_register_cpt');

add_action('wp_ajax_atm_save_message', 'atm_save_message');
add_action('wp_ajax_nopriv_atm_save_message', 'atm_save_message');
function atm_save_message() {

    if (!wp_verify_nonce($_POST['nonce'], 'atm_nonce')) {
        wp_send_json_error('Nonce failed');
    }

    if (!isset($_POST['message']) || empty($_POST['message'])) {
        wp_send_json_error('Message is empty');
    }

    $msg = sanitize_text_field($_POST['message']);

    wp_insert_post(array(
        'post_title'   => 'Message – ' . wp_date('H:i:s'),
        'post_content' => $msg,
        'post_type'    => 'atm_messages',
        'post_status'  => 'publish'
    ));

    wp_send_json_success('Saved');
}
add_action('wp_ajax_atm_save_message', 'atm_save_message');
add_action('wp_ajax_nopriv_atm_save_message', 'atm_save_message');


