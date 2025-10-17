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
        // Register runtime configuration script
        wp_register_script('jk-block-runtime', false, [], false, false);
        wp_add_inline_script('jk-block-runtime', sprintf(
            'window.JK_API_CHALLENGE = %s;',
            wp_json_encode([
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'action'  => 'jk_api_challenge_fetch',
                'nonce'   => wp_create_nonce('jk_public_ajax'),
            ])
        ), 'before');

        // Register block with runtime script as dependency
        $asset_file = $this->path('build/index.asset.php');
        $asset = file_exists($asset_file) ? include $asset_file : ['dependencies' => [], 'version' => '1.0.0'];
        
        wp_register_script(
            'jk-block-editor-script',
            $this->url('build/index.js'),
            array_merge($asset['dependencies'], ['jk-block-runtime']),
            $asset['version'],
            false
        );
        
        // Enqueue runtime script in editor
        add_action('enqueue_block_editor_assets', function() {
            wp_enqueue_script('jk-block-runtime');
        });

        $view_asset_file = $this->path('build/view.asset.php');
        $view_asset = file_exists($view_asset_file) ? include $view_asset_file : ['dependencies' => [], 'version' => '1.0.0'];
        
        wp_register_script(
            'jk-block-view-script',
            $this->url('build/view.js'),
            array_merge($view_asset['dependencies'], ['jk-block-runtime']),
            $view_asset['version'],
            true
        );

        wp_register_style(
            'jk-block-style',
            $this->url('build/style-index.css'),
            [],
            '1.0.0'
        );

        register_block_type($this->path('block.json'), [
            'render_callback' => [$this, 'render_block'],
            'editor_script' => 'jk-block-editor-script',
            'view_script' => 'jk-block-view-script',
            'style' => 'jk-block-style',
        ]);
    }

    public function render_block(array $attributes, string $content): string
    {
        // Ensure runtime script is enqueued on frontend
        wp_enqueue_script('jk-block-runtime');
        
        $class = 'wp-block-jinkang-api-challenge-table';
        $attributes_json = wp_json_encode($attributes);

        return sprintf(
            '<div class="%s" data-attributes="%s">%s</div>',
            esc_attr($class),
            esc_attr($attributes_json),
            esc_html__('Loading data...', 'jinkang-awesomemotive-api-challenge')
        );
    }
}
