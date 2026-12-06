<?php
/**
 * Plugin Name: Juslintek Translate
 * Plugin URI: https://github.com/juslintek/juslintek-translate
 * Description: Multilingual content management with language taxonomy, switcher and hreflang.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * Author: Linas Jusys
 * Author URI: https://github.com/juslintek
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: juslintek-translate
 *
 * @package Juslintek\Translate
 */

defined('ABSPATH') || exit;

define('JUSLINTEK_TRANSLATE_VERSION', '1.0.0');
define('JUSLINTEK_TRANSLATE_FILE', __FILE__);
define('JUSLINTEK_TRANSLATE_DIR', plugin_dir_path(__FILE__));
define('JUSLINTEK_TRANSLATE_URL', plugin_dir_url(__FILE__));

require_once __DIR__ . '/autoload.php';

add_action('init', [\Juslintek\Translate\Multilingual::class, 'register']);

add_action('add_meta_boxes', [\Juslintek\Translate\MetaBox::class, 'register']);
add_action('save_post', [\Juslintek\Translate\MetaBox::class, 'save'], 10, 2);

add_action('admin_menu', [\Juslintek\Translate\Settings::class, 'register_menu']);
add_action('admin_init', [\Juslintek\Translate\Settings::class, 'register_settings']);

add_action('plugins_loaded', function () {
    if (defined('WP_CLI') && WP_CLI) {
        \WP_CLI::add_command('juslintek-translate', \Juslintek\Translate\CLI\TranslateCommand::class);
    }
});
