<?php
namespace Jinkang\AwesomemotiveApiChallenge\Ajax;

use Jinkang\AwesomemotiveApiChallenge\Api\Client;
use Jinkang\AwesomemotiveApiChallenge\Data\Cache;

class Endpoint
{
    public function register(): void
    {
        add_action('wp_ajax_jk_api_challenge_fetch', [$this, 'handle']);
        add_action('wp_ajax_nopriv_jk_api_challenge_fetch', [$this, 'handle']);
    }

    public function handle(): void
    {
        // Optional nonce verification - verify only if provided for added security
        // but don't block if missing (per requirement: no authentication required)
        if (isset($_REQUEST['_ajax_nonce'])) {
            if (!wp_verify_nonce($_REQUEST['_ajax_nonce'], 'jk_public_ajax')) {
                wp_send_json_error(['message' => __('Invalid security token.', 'jinkang-awesomemotive-api-challenge')], 403);
            }
        }

        $cached = Cache::get();

        if ($cached && !Cache::shouldForceRefresh()) {
            wp_send_json_success($cached);
        }

        $client = new Client();
        $data = $client->fetch();

        if (isset($data['error'])) {
            if ($cached) {
                wp_send_json_success($cached);
            }
            wp_send_json_error(['message' => $data['error']], 502);
        }

        Cache::set($data);
        wp_send_json_success($data);
    }
}
