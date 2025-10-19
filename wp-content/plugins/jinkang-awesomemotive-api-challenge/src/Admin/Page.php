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

		// Register setting for endpoint URL
		add_action('admin_init', function() {
			register_setting('jk_api_challenge_settings', 'jk_api_challenge_endpoint', [
				'type' => 'string',
				'sanitize_callback' => function($value) {
					$value = trim((string) $value);
					return esc_url_raw($value);
				},
				'show_in_rest' => false,
				'default' => \Jinkang\AwesomemotiveApiChallenge\Api\Client::DEFAULT_ENDPOINT,
			]);
		});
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
        $redirect_url = admin_url('admin.php?page=jk-api-challenge&jk_refreshed=1');
        wp_safe_redirect($redirect_url);
        exit;
    }

    public function render(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(__('Unauthorized', 'jinkang-awesomemotive-api-challenge'));
        }

        $data = Cache::get();
        $refreshed = isset($_GET['jk_refreshed']);
        $ajax_url = admin_url('admin-ajax.php?action=jk_api_challenge_fetch');
		$endpoint_value = esc_url(get_option('jk_api_challenge_endpoint', \Jinkang\AwesomemotiveApiChallenge\Api\Client::DEFAULT_ENDPOINT));
		$active_tab = (isset($_GET['tab']) && $_GET['tab'] === 'settings') ? 'settings' : 'preview';

        ?>
        <div class="wrap jk-admin-wrap">
            <!-- Header Section -->
            <div class="jk-header">
                <div class="jk-header-logo">
                    <span class="dashicons dashicons-chart-bar"></span>
                    <h1><?php echo esc_html__('Jin Kang – API Challenge', 'jinkang-awesomemotive-api-challenge'); ?></h1>
                </div>
				<div class="jk-header-actions"></div>
            </div>

			<h2 class="nav-tab-wrapper" style="margin-top: 15px;">
				<?php
				$preview_url  = admin_url('admin.php?page=jk-api-challenge&tab=preview');
				$settings_url = admin_url('admin.php?page=jk-api-challenge&tab=settings');
				?>
				<a href="<?php echo esc_url($preview_url); ?>" class="nav-tab <?php echo $active_tab === 'preview' ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html__('Preview & Status', 'jinkang-awesomemotive-api-challenge'); ?>
				</a>
				<a href="<?php echo esc_url($settings_url); ?>" class="nav-tab <?php echo $active_tab === 'settings' ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html__('Settings', 'jinkang-awesomemotive-api-challenge'); ?>
				</a>
			</h2>

            <?php if ($refreshed) : ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php echo esc_html__('✓ Data refresh requested. The next AJAX call will fetch fresh data.', 'jinkang-awesomemotive-api-challenge'); ?></p>
                </div>
            <?php endif; ?>

            <div class="jk-content">
				<!-- Settings or Status depending on active tab (no card layout) -->
				<?php if ($active_tab === 'settings') : ?>
					<div class="jk-section-header">
						<h2><?php echo esc_html__('API Source Settings', 'jinkang-awesomemotive-api-challenge'); ?></h2>
					</div>
					<form method="post" action="options.php" class="jk-settings-form">
						<?php settings_fields('jk_api_challenge_settings'); ?>
						<div class="jk-info-row">
							<div class="jk-info-label">
								<strong><?php echo esc_html__('Source URL:', 'jinkang-awesomemotive-api-challenge'); ?></strong>
							</div>
							<div class="jk-info-value">
								<input type="url" name="jk_api_challenge_endpoint" value="<?php echo esc_attr($endpoint_value); ?>" class="regular-text code" style="width: 100%; max-width: 520px;" />
								<p class="description" style="margin-top:6px;">
									<?php echo esc_html__('Set the remote API endpoint URL used to fetch data.', 'jinkang-awesomemotive-api-challenge'); ?>
								</p>
							</div>
						</div>
						<?php submit_button(__('Save Changes', 'jinkang-awesomemotive-api-challenge')); ?>
					</form>
					<div class="jk-info-row">
						<div class="jk-info-label">
							<strong><?php echo esc_html__('AJAX Endpoint URL:', 'jinkang-awesomemotive-api-challenge'); ?></strong>
						</div>
						<div class="jk-info-value">
							<code class="jk-code-block"><?php echo esc_html($ajax_url); ?></code>
							<button type="button" class="button button-small jk-copy-btn" data-clipboard="<?php echo esc_attr($ajax_url); ?>">
								<?php echo esc_html__('Copy', 'jinkang-awesomemotive-api-challenge'); ?>
							</button>
						</div>
					</div>
				<?php else : ?>
					<div class="jk-section-header">
						<h2><?php echo esc_html__('Status', 'jinkang-awesomemotive-api-challenge'); ?></h2>
						<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="display: inline-block;">
							<?php wp_nonce_field('jk_refresh_action'); ?>
							<input type="hidden" name="action" value="jk_refresh_data" />
							<button type="submit" class="button button-primary jk-refresh-btn">
								<span class="dashicons dashicons-update"></span>
								<?php echo esc_html__('Clear Cache Data', 'jinkang-awesomemotive-api-challenge'); ?>
							</button>
						</form>
					</div>
					<div class="jk-info-row">
						<div class="jk-info-label">
							<strong><?php echo esc_html__('Cache Status:', 'jinkang-awesomemotive-api-challenge'); ?></strong>
						</div>
						<div class="jk-info-value">
							<?php if ($data) : ?>
								<span class="jk-badge jk-badge-success"><?php echo esc_html__('Active', 'jinkang-awesomemotive-api-challenge'); ?></span>
								<span class="jk-meta"><?php echo esc_html__('Data is cached (1 hour TTL)', 'jinkang-awesomemotive-api-challenge'); ?></span>
							<?php else : ?>
								<span class="jk-badge jk-badge-warning"><?php echo esc_html__('Empty', 'jinkang-awesomemotive-api-challenge'); ?></span>
								<span class="jk-meta"><?php echo esc_html__('No data cached yet', 'jinkang-awesomemotive-api-challenge'); ?></span>
							<?php endif; ?>
						</div>
					</div>
					<div class="jk-info-row">
						<div class="jk-info-label">
							<strong><?php echo esc_html__('WP-CLI Command:', 'jinkang-awesomemotive-api-challenge'); ?></strong>
						</div>
						<div class="jk-info-value">
							<code class="jk-code-block">wp jk-challenge refresh</code>
						</div>
					</div>
				<?php endif; ?>

				<?php if ($active_tab !== 'settings') : ?>
                <div class="jk-section-header">
                    <h2><?php echo esc_html__('Cached Data Preview', 'jinkang-awesomemotive-api-challenge'); ?></h2>
                </div>
                <div>
                    <?php if ($data) : ?>
                    <?php if (!empty($data['title'])) : ?>
                        <h3 class="jk-data-title"><?php echo esc_html($data['title']); ?></h3>
                    <?php endif; ?>
                    
                    <div class="jk-table-wrapper">
                        <table class="widefat fixed striped jk-data-table">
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
                    </div>
                    
                    <div>
                        <p class="jk-meta">
                            <?php 
                            printf(
                                esc_html__('Showing %d records', 'jinkang-awesomemotive-api-challenge'),
                                count($data['rows'] ?? [])
                            ); 
                            ?>
                        </p>
                    </div>
                    <?php else : ?>
                    <div class="jk-empty-state">
                        <span class="dashicons dashicons-database"></span>
                        <h3><?php echo esc_html__('No Data Available', 'jinkang-awesomemotive-api-challenge'); ?></h3>
                        <p><?php echo esc_html__('No cached data yet. Send a request to this plugin\'s AJAX endpoint to fetch and cache the latest data.', 'jinkang-awesomemotive-api-challenge'); ?></p>
                    </div>
                    <?php endif; ?>
				</div>
				<?php endif; ?>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const copyBtn = document.querySelector('.jk-copy-btn');
            if (copyBtn) {
                copyBtn.addEventListener('click', function() {
                    const text = this.dataset.clipboard;
                    navigator.clipboard.writeText(text).then(function() {
                        const btn = document.querySelector('.jk-copy-btn');
                        const original = btn.textContent;
                        btn.textContent = '<?php echo esc_js(__('Copied!', 'jinkang-awesomemotive-api-challenge')); ?>';
                        setTimeout(function() { btn.textContent = original; }, 2000);
                    });
                });
            }
        });
        </script>
        <?php
    }
}
