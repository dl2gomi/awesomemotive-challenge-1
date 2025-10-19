<?php
/**
 * Plugin Name: Jin Kang Awesomemotive API Challenge
 * Description: Retrieves remote data, exposes it via AJAX with hourly cache, provides a Gutenberg block, WP-CLI command, and an admin page.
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

// Autoloader (Composer)
require_once __DIR__ . '/vendor/autoload.php';

use Jinkang\AwesomemotiveApiChallenge\Plugin;

// Bootstrap the plugin
add_action('plugins_loaded', function () {
    load_plugin_textdomain('jinkang-awesomemotive-api-challenge', false, dirname(plugin_basename(__FILE__)) . '/languages');
    Plugin::instance(__FILE__);
});