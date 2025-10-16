<?php
/**
 * Plugin Name: Jin Kang Awesomemotive API Challenge
 * Description: Custom plugin for the API Challenge task of Awesome Motive.
 * Version: 1.0.0
 * Author: Jin Kang
 * Text Domain: jinkang-awesomemotive-api-challenge
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Domain Path: /languages
 * Network: true
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Tested up to: 5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // No direct access.
}

// Example hook.
add_action( 'init', function() {
    error_log( 'Jin Kang Awesomemotive API Challenge plugin loaded.' );
});