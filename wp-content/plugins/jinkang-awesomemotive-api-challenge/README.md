# Jin Kang Awesomemotive API Challenge Plugin

**Version:** 1.0.0  
**Author:** Jin Kang  
**Requires at least:** WordPress 5.0  
**Tested up to:** WordPress 6.8  
**Requires PHP:** 7.0

Fetch and display remote API data with caching, AJAX endpoint, Gutenberg block, and admin UI.

## Description

This plugin fetches data from a configurable remote API endpoint, caches it for one hour, and makes it available via:

- **Public AJAX endpoint** (no login required)
- **Gutenberg block** with customizable columns and header colors
- **Admin page** with data preview and settings
- **WP-CLI command** for manual cache refresh

### Features

- Hourly transient cache (automatically refreshes)
- Sortable, paginated data table using `react-data-table-component`
- Toggle column visibility (ID, First Name, Last Name, Email, Date)
- Customize table header background and text colors
- Admin page with two tabs: Preview & Status / Settings
- Set your own data source URL from the admin
- Copy AJAX endpoint URL with one click
- WP-CLI: `wp jk-challenge refresh` to force cache clear

### Use Cases

Show external data on your site without writing custom code. Great for:

- Displaying remote CSV/JSON data feeds
- Building dashboards with third-party APIs
- Prototyping data-driven layouts


## Installation

1. Upload the plugin folder to `/wp-content/plugins/` or install via **Plugins > Add New**
2. Activate the plugin
3. Go to **API Challenge** in the admin menu
4. (Optional) Update the source URL in the **Settings** tab
5. Insert the **"API Challenge Table (Jinkang)"** block in any post or page


## Usage

### Admin Page

Navigate to **API Challenge** in your WordPress admin:

- **Preview & Status tab**: View cached data, cache status, and WP-CLI command
- **Settings tab**: Configure the API source URL and view the AJAX endpoint

### Gutenberg Block

1. Add a new block in the editor
2. Search for **"API Challenge Table (Jinkang)"**
3. Use the sidebar panel to:
   - Toggle which columns to display
   - Customize header background and text colors

### AJAX Endpoint

The plugin exposes a public AJAX endpoint:

```
https://yoursite.com/wp-admin/admin-ajax.php?action=jk_api_challenge_fetch
```

Copy the full URL from the **Settings** tab.

### WP-CLI

Clear the cache manually:

```bash
wp jk-challenge refresh
```

## Development

### Build Assets

The plugin uses `@wordpress/scripts` for building block assets.

```bash
npm install
npm run build
```

For development with watch mode:

```bash
npm run start
```

### File Structure

```
jinkang-awesomemotive-api-challenge/
├── assets/
│   ├── admin.css              # Admin page styles
│   └── block/
│       ├── edit.js            # Block editor component
│       └── index.js           # Block registration
├── build/                     # Compiled assets
├── src/
│   ├── Admin/Page.php         # Admin page UI
│   ├── Ajax/Endpoint.php      # AJAX handler
│   ├── Api/Client.php         # Remote API client
│   ├── Cli/Commands.php       # WP-CLI commands
│   ├── Data/Cache.php         # Cache helper
│   └── Plugin.php             # Main plugin class
├── block.json                 # Block metadata
├── composer.json              # PHP dependencies
├── package.json               # Node dependencies
└── jinkang-awesomemotive-api-challenge.php  # Main plugin file
```

## Changelog

### 1.0.0

- Initial release
- AJAX endpoint with hourly cache
- Gutenberg block with customizable columns and colors
- Admin page with data preview and settings tabs
- WP-CLI command for cache management
- Configurable data source URL


