<?php
/**
 * Plugin Name: Availability Calendar
 * Description: Einfacher Verfügbarkeitskalender für Restaurants mit Regel- & Einzelterminen.
 * Version: 1.0
 * Author: Deine Name
 */

defined('ABSPATH') or die('Kein direkter Zugriff erlaubt.');

define('ACAL_PATH', plugin_dir_path(__FILE__));

// Includes
include_once ACAL_PATH . 'includes/functions.php';
include_once ACAL_PATH . 'public/calendar-display.php';
include_once ACAL_PATH . 'admin/admin-page.php';

// Assets
function acal_enqueue_assets() {
    wp_enqueue_style('acal-style', plugins_url('assets/style.css', __FILE__));
    wp_enqueue_script('acal-script', plugins_url('assets/script.js', __FILE__), ['jquery'], false, true);

    // AJAX-Variablen für JS bereitstellen
    wp_localize_script('acal-script', 'acal_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('acal_nonce')
    ]);
}

add_action('wp_enqueue_scripts', 'acal_enqueue_assets');

// Admin-Menü
function acal_add_admin_menu() {
    add_menu_page('Verfügbarkeitskalender', 'Kalender', 'manage_options', 'availability-calendar', 'acal_render_admin_page', 'dashicons-calendar-alt', 30);
}
add_action('admin_menu', 'acal_add_admin_menu');



add_action('admin_enqueue_scripts', 'acal_enqueue_admin_scripts');

function acal_enqueue_admin_scripts($hook) {
    if ($hook !== 'toplevel_page_availability-calendar') return;

    wp_enqueue_style(
        'acal-style',
        plugin_dir_url(__FILE__) . 'assets/style.css'
    );

    wp_enqueue_script(
        'acal-script',
        plugin_dir_url(__FILE__) . 'assets/script.js',
        ['jquery'],
        '1.0',
        true
    );

    wp_localize_script('acal-script', 'acal_ajax', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('acal_nonce'),
    ]);
}


