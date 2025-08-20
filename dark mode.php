<?php 

/*
 * Plugin Name:       Dark Mode
 * Plugin URI:        https://example.com/plugins/dark-mode/
 * Description:       Enable dark mode for the wordpress dashboard.
 * Version:           1.0.0
 * Author:            Sajid Ashraf
 */


function dark_mode_options_page_tab() {
    ?>
    <div class="wrap">
        <h1>Dark Mode Settings</h1>
        <button id="dark-mode-btn">Enable Dark Mode</button>
    </div>
    <?php
}

// Enqueue CSS & JS
function dark_mode_enqueue_assets($hook) {
    // Only load on our plugin page
    if ($hook !== 'toplevel_page_dark_mode') {
        return;
    }

    wp_enqueue_style(
        'dark-mode-css',
        plugin_dir_url(__FILE__) . 'style/dark_mode.css',
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'dark-mode-js',
        plugin_dir_url(__FILE__) . 'javascript/dark_mode.js',
        array('jquery'),
        '1.0',
        true
    );
}
add_action('admin_enqueue_scripts', 'dark_mode_enqueue_assets');

function dark_mode_options_page() {
    add_menu_page(
        'Dark Mode',
        'Dark Mode',
        'edit_posts',
        'dark_mode',
        'dark_mode_options_page_tab',
        'dashicons-visibility',
        60
    );
}
add_action( 'admin_menu', 'dark_mode_options_page' );
?>