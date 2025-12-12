<?php
/**
 * Plugin Name: OneNotary Integration
 * Description: Integrate OneNotary services with WordPress
 * Version: 1.0.0
 * Author: Abdur Rahim
 * Author URI: https://codevibestudio.com/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: onenotary-integration
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

define('ONENOTARY_VERSION', '1.0.0');
define('ONENOTARY_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ONENOTARY_PLUGIN_URL', plugin_dir_url(__FILE__));

class OneNotaryIntegration {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('plugins_loaded', array($this, 'init_plugin'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }

    public function init_plugin() {
        load_plugin_textdomain('onenotary-integration', false, dirname(plugin_basename(__FILE__)) . '/languages');

        require_once ONENOTARY_PLUGIN_DIR . 'includes/class-onenotary-api.php';
        require_once ONENOTARY_PLUGIN_DIR . 'includes/class-onenotary-admin.php';
        require_once ONENOTARY_PLUGIN_DIR . 'includes/class-onenotary-shortcodes.php';
        require_once ONENOTARY_PLUGIN_DIR . 'includes/class-onenotary-webhook.php';

        new OneNotaryAPI();
        new OneNotaryAdmin();
        new OneNotaryShortcodes();
        new OneNotaryWebhook();

        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    public function activate() {
        add_option('onenotary_api_key', '');
        add_option('onenotary_webhook_secret', '');
        add_option('onenotary_webhook_url', home_url('/wp-json/onenotary/v1/webhook'));
        flush_rewrite_rules();
    }

    public function deactivate() {
        flush_rewrite_rules();
    }

    public function enqueue_scripts() {
        wp_enqueue_style(
            'onenotary-frontend',
            ONENOTARY_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            ONENOTARY_VERSION
        );

        wp_enqueue_script(
            'onenotary-frontend',
            ONENOTARY_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            ONENOTARY_VERSION,
            true
        );

        wp_localize_script('onenotary-frontend', 'onenotary_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('onenotary_nonce')
        ));
    }
}

OneNotaryIntegration::get_instance();