<?php
if (!defined('ABSPATH')) {
    exit;
}

class OneNotaryShortcodes {
    public function __construct() {
        add_shortcode('onenotary_session', array($this, 'session_shortcode'));
        add_action('wp_ajax_create_notary_session', array($this, 'ajax_create_session'));
        add_action('wp_ajax_nopriv_create_notary_session', array($this, 'ajax_create_session'));
    }

    public function session_shortcode($atts) {
        $atts = shortcode_atts(array(
            'title' => __('Document Notarization', 'onenotary-integration'),
            'description' => __('Notarize your documents online', 'onenotary-integration'),
            'redirect_url' => home_url('/notary-complete')
        ), $atts);

        ob_start();
        include ONENOTARY_PLUGIN_DIR . 'templates/notary-session.php';
        return ob_get_clean();
    }

    public function ajax_create_session() {
        check_ajax_referer('onenotary_nonce', 'nonce');

        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $title = sanitize_text_field($_POST['title']);
        $description = sanitize_textarea_field($_POST['description']);
        $redirect_url = esc_url_raw($_POST['redirect_url']);

        $api = new OneNotaryAPI();

        $session_data = array(
            'title' => $title,
            'description' => $description,
            'participants' => array(
                array(
                    'name' => $name,
                    'email' => $email,
                    'role' => 'signer'
                )
            ),
            'redirect_url' => $redirect_url,
            'webhook_url' => get_option('onenotary_webhook_url')
        );

        $response = $api->create_session($session_data);

        if (is_wp_error($response)) {
            wp_send_json_error(array('message' => $response->get_error_message()));
        } else {
            wp_send_json_success(array(
                'session_id' => $response['id'],
                'session_url' => $response['url']
            ));
        }
    }
}