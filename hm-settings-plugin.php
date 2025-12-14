<?php
/*
Plugin Name: HM Settings Plugin
Description: A simple plugin with settings page.
Version: 1.0
Author: Hassan Mohamed
*/

// 1. Add menu page
add_action('admin_menu', 'hm_add_settings_page');
function hm_add_settings_page() {
    add_menu_page(
        'HM Settings',        // Page title
        'HM Settings',        // Menu title
        'manage_options',     // Capability
        'hm-settings',        // Slug
        'hm_settings_page_html', // Callback
        'dashicons-admin-generic', // Icon
        80
    );
}

// 2. Register settings
add_action('admin_init', 'hm_register_settings');
function hm_register_settings() {
    register_setting('hm_settings_group', 'hm_custom_text');
    register_setting('hm_settings_group', 'hm_enable_feature');
}

// 3. Settings page HTML
function hm_settings_page_html() { ?>
    <div class="wrap">
        <h1>HM Plugin Settings</h1>

        <form method="post" action="options.php">
            <?php settings_fields('hm_settings_group'); ?>
            <?php do_settings_sections('hm_settings_group'); ?>

            <table class="form-table">

                <tr>
                    <th><label>Custom Text</label></th>
                    <td>
                        <input type="text" name="hm_custom_text" 
                               value="<?php echo esc_attr(get_option('hm_custom_text')); ?>" 
                               class="regular-text">
                    </td>
                </tr>

                <tr>
                    <th><label>Enable Feature</label></th>
                    <td>
                        <input type="checkbox" name="hm_enable_feature" value="1"
                        <?php checked(1, get_option('hm_enable_feature')); ?> >
                        <span>مفعل؟</span>
                    </td>
                </tr>

            </table>

            <?php submit_button(); ?>
        </form>
    </div>
<?php }
