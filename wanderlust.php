<?php
/*
 * Plugin Name:       Cab Calculator     
 * Plugin URI:        bestbrandify.com  
 * Description:       This is a custom plugin developed for the practice purpose
 * Version:           1.0.0 
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Mohit Kumar
 * Author URI:        bestbrandify.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wanderlust
 * Domain Path:       /languages
 */


if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

if (! defined('BB_PLUGIN_VERSION')) {
    define('BB_PLUGIN_VERSION', '1.0.0');
}

if (! defined('BB_PLUGIN_DIR_PATH')) {
    define('BB_PLUGIN_DIR_PATH', plugin_dir_path(__FILE__));
}

if (! defined('BB_PLUGIN_DIR_URL')) {
    define('BB_PLUGIN_DIR_URL', plugin_dir_url(__FILE__));
}


require_once BB_PLUGIN_DIR_PATH . 'inc/scripts.php';

require_once BB_PLUGIN_DIR_PATH . 'inc/main.php';
// require_once BB_PLUGIN_DIR_PATH . 'inc/hooks.php';
// require_once BB_PLUGIN_DIR_PATH . 'inc/cpt.php';
// require_once BB_PLUGIN_DIR_PATH . 'inc/metaboxes.php';
// require_once BB_PLUGIN_DIR_PATH . 'inc/taxonomies.php';


// // Shortcodes
// require_once BB_PLUGIN_DIR_PATH . 'inc/shortcodes.php';


// Shortcodes
require_once BB_PLUGIN_DIR_PATH . 'inc/admin-menus.php';
require_once BB_PLUGIN_DIR_PATH . 'inc/admin-page.php';