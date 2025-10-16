<?php
namespace Jinkang\AwesomemotiveApiChallenge\Cli;

use Jinkang\AwesomemotiveApiChallenge\Data\Cache;
use WP_CLI;

class Commands
{
    /**
     * Force refresh on next AJAX call.
     *
     * ## EXAMPLES
     *     wp jk-challenge refresh
     */
    public function refresh(array $args, array $assocArgs): void
    {
        Cache::clear();
        Cache::forceNextRefresh();
        WP_CLI::success(
            __('Next AJAX request will fetch fresh data.', 'jinkang-awesomemotive-api-challenge')
        );
    }
}
