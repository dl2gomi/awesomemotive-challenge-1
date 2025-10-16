<?php
namespace Jinkang\AwesomemotiveApiChallenge;

use Jinkang\AwesomemotiveApiChallenge\Ajax\Endpoint;
use Jinkang\AwesomemotiveApiChallenge\Admin\Page;
use Jinkang\AwesomemotiveApiChallenge\Cli\Commands;
use WP_CLI;

final class Plugin
{
    private static ?Plugin $instance = null;
    private string $file;

    private function __construct(string $file)
    {
        $this->file = $file;

        (new Endpoint())->register();
        (new Page($this->url('assets/admin.css')))->register();

        add_action('init', [$this, 'register_block']);

        if (defined('WP_CLI') && WP_CLI) {
            WP_CLI::add_command('jk-challenge', Commands::class);
        }
    }

    public static function instance(string $file): self
    {
        if (!self::$instance) {
            self::$instance = new self($file);
        }
        return self::$instance;
    }

    public function path(string $rel = ''): string
    {
        return plugin_dir_path($this->file) . ltrim($rel, '/');
    }

    public function url(string $rel = ''): string
    {
        return plugins_url(ltrim($rel, '/'), $this->file);
    }

    public function register_block(): void
    {
        register_block_type($this->path('assets/block'));

        wp_register_script('jk-block-runtime', '', [], false, true);
        wp_add_inline_script('jk-block-runtime', sprintf(
            'window.JK_API_CHALLENGE = %s;',
            wp_json_encode([
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'action'  => 'jk_api_challenge_fetch',
                'nonce'   => wp_create_nonce('jk_public_ajax'),
            ])
        ));
    }
}
