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
