<?php
if (!defined('ABSPATH')) {
    exit;
}

class OneNotaryAPI {
    private $api_key;
    private $api_url;
    private $webhook_secret;

    public function __construct() {
        $this->api_key = get_option('onenotary_api_key', '');
        $this->api_url = 'https://api.onenotary.us/v1';
        $this->webhook_secret = get_option('onenotary_webhook_secret', '');
    }

    public function create_session($session_data) {
        $endpoint = '/sessions';
        return $this->make_request('POST', $endpoint, $session_data);
    }

    public function get_session($session_id) {
        $endpoint = '/sessions/' . $session_id;
        return $this->make_request('GET', $endpoint);
    }

    public function cancel_session($session_id) {
        $endpoint = '/sessions/' . $session_id . '/cancel';
        return $this->make_request('POST', $endpoint);
    }

    private function make_request($method, $endpoint, $data = array()) {
        $url = $this->api_url . $endpoint;

        $headers = array(
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $this->api_key
        );

        $args = array(
            'method' => $method,
            'headers' => $headers,
            'timeout' => 30
        );

        if (!empty($data)) {
            $args['body'] = json_encode($data);
        }

        $response = wp_remote_request($url, $args);

        if (is_wp_error($response)) {
            return $response;
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        $data = json_decode($response_body, true);

        if ($response_code >= 400) {
            return new WP_Error(
                'api_error',
                isset($data['message']) ? $data['message'] : 'Unknown API error',
                array('status' => $response_code)
            );
        }

        return $data;
    }

    public function verify_webhook($payload, $signature) {
        if (empty($this->webhook_secret)) {
            return false;
        }

        $expected_signature = hash_hmac('sha256', $payload, $this->webhook_secret);
        return hash_equals($expected_signature, $signature);
    }
}