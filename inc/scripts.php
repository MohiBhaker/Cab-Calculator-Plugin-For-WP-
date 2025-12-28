<?php


// function bb_admin_enqueue_assets()
// {
//     wp_enqueue_style('bb-admin-css', BB_PLUGIN_DIR_URL . 'admin/css/admin.css', '', BB_PLUGIN_VERSION);
//     wp_enqueue_script('bb-admin-js', BB_PLUGIN_DIR_URL . 'admin/js/admin.js', '', BB_PLUGIN_VERSION, true);
// }
// add_action('admin_enqueue_scripts', 'bb_admin_enqueue_assets');


function bb_public_enqueue_assets()
{
    wp_enqueue_style('bb-public-css', BB_PLUGIN_DIR_URL . 'public/css/public.css', '', BB_PLUGIN_VERSION);
    wp_enqueue_script('bb-public-js', BB_PLUGIN_DIR_URL . 'public/js/public.js', '', BB_PLUGIN_VERSION, true);
}
add_action('wp_enqueue_scripts', 'bb_public_enqueue_assets');