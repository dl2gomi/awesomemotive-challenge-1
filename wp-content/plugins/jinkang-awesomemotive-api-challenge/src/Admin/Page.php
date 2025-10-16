<?php
namespace Jinkang\AwesomemotiveApiChallenge\Admin;

use Jinkang\AwesomemotiveApiChallenge\Data\Cache;

class Page
{
    private string $adminCssUrl;

    public function __construct(string $adminCssUrl)
    {
        $this->adminCssUrl = $adminCssUrl;
    }

    public function register(): void
    {
        add_action('admin_menu', [$this, 'addMenu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
        add_action('admin_post_jk_refresh_data', [$this, 'handleRefresh']);
    }

    public function enqueue($hook): void
    {
        if ($hook === 'toplevel_page_jk-api-challenge') {
            wp_enqueue_style('jk-admin-style', $this->adminCssUrl, [], '1.0.0');
        }
    }

    public function addMenu(): void
    {
        add_menu_page(
            __('API Challenge', 'jinkang-awesomemotive-api-challenge'),
            __('API Challenge', 'jinkang-awesomemotive-api-challenge'),
            'manage_options',
            'jk-api-challenge',
            [$this, 'render'],
            'dashicons-chart-bar',
            65
        );
    }

    public function handleRefresh(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(__('Unauthorized', 'jinkang-awesomemotive-api-challenge'));
        }
        check_admin_referer('jk_refresh_action');
        Cache::clear();
        Cache::forceNextRefresh();
        wp_safe_redirect(add_query_arg('jk_refreshed', '1', menu_page_url('jk-api-challenge', false)));
        exit;
    }

    public function render(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(__('Unauthorized', 'jinkang-awesomemotive-api-challenge'));
        }

        $data = Cache::get();
        $refreshed = isset($_GET['jk_refreshed']);

        ?>
        <div class="wrap">
            <h1><?php echo esc_html__('Jin Kang – Awesomemotive API Challenge', 'jinkang-awesomemotive-api-challenge'); ?></h1>

            <?php if ($refreshed) : ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php echo esc_html__('Data refresh requested.', 'jinkang-awesomemotive-api-challenge'); ?></p>
                </div>
            <?php endif; ?>

            <div class="jk-card">
                <div class="jk-card-header">
                    <h2><?php echo esc_html__('Cached Data', 'jinkang-awesomemotive-api-challenge'); ?></h2>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <?php wp_nonce_field('jk_refresh_action'); ?>
                        <input type="hidden" name="action" value="jk_refresh_data" />
                        <button class="button button-primary">
                            <?php echo esc_html__('Refresh Now', 'jinkang-awesomemotive-api-challenge'); ?>
                        </button>
                    </form>
                </div>

                <?php if ($data) : ?>
                    <h3><?php echo esc_html($data['title'] ?? ''); ?></h3>
                    <table class="widefat fixed striped">
                        <thead>
                        <tr>
                            <?php foreach (($data['headers'] ?? []) as $header) : ?>
                                <th><?php echo esc_html($header); ?></th>
                            <?php endforeach; ?>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach (($data['rows'] ?? []) as $row) : ?>
                            <tr>
                                <td><?php echo esc_html((string) $row['id']); ?></td>
                                <td><?php echo esc_html($row['fname']); ?></td>
                                <td><?php echo esc_html($row['lname']); ?></td>
                                <td><?php echo esc_html($row['email']); ?></td>
                                <td><?php echo esc_html($row['date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else : ?>
                    <p><?php echo esc_html__('No cached data yet. Use the Refresh button to fetch.', 'jinkang-awesomemotive-api-challenge'); ?></p>
                <?php endif; ?>
            </div>

            <p class="description">
                <?php echo esc_html__('AJAX endpoint: ', 'jinkang-awesomemotive-api-challenge'); ?>
                <code><?php echo esc_html(admin_url('admin-ajax.php?action=jk_api_challenge_fetch')); ?></code>
            </p>
        </div>
        <?php
    }
}
