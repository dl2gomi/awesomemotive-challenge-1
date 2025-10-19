<?php
namespace Jinkang\AwesomemotiveApiChallenge\Api;

class Client
{
	public const DEFAULT_ENDPOINT = 'https://miusage.com/v1/challenge/1/';

    public function fetch(): array
    {
		$endpoint = esc_url_raw(get_option('jk_api_challenge_endpoint', self::DEFAULT_ENDPOINT));
		if (!$endpoint || !filter_var($endpoint, FILTER_VALIDATE_URL)) {
			$endpoint = self::DEFAULT_ENDPOINT;
		}

		$response = wp_remote_get($endpoint, [
            'timeout' => 10,
            'headers' => ['Accept' => 'application/json'],
        ]);

        if (is_wp_error($response)) {
            return ['error' => $response->get_error_message()];
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code !== 200) {
            return ['error' => "Unexpected HTTP {$code}"];
        }

        $body = wp_remote_retrieve_body($response);
        $json = json_decode($body, true);

        if (!is_array($json) || !isset($json['data'])) {
            return ['error' => 'Invalid JSON format'];
        }

        // Sanitize and structure output
        $title   = sanitize_text_field($json['title'] ?? '');
        $headers = array_map('sanitize_text_field', $json['data']['headers'] ?? []);
        $rowsRaw = $json['data']['rows'] ?? [];

        $rows = [];
        foreach ($rowsRaw as $key => $item) {
            $rows[] = [
                'id'    => (int) ($item['id'] ?? 0),
                'fname' => sanitize_text_field($item['fname'] ?? ''),
                'lname' => sanitize_text_field($item['lname'] ?? ''),
                'email' => sanitize_email($item['email'] ?? ''),
                'date'  => date_i18n('Y-m-d H:i:s', (int) ($item['date'] ?? 0)),
            ];
        }

        return compact('title', 'headers', 'rows');
    }
}
