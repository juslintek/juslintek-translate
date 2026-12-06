=== Juslintek Translate ===
Contributors: juslintek
Tags: multilingual, translation, hreflang, language, localization
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Multilingual content with a language taxonomy, switcher shortcode, and hreflang tags.

== Description ==

Juslintek Translate links translated posts and pages in WordPress using a lightweight language taxonomy, an accessible switcher shortcode, and automatic `hreflang` link tags.

**Features:**

* `juslintek_language` taxonomy for posts and pages (with REST support)
* Translation meta box to assign a language and link each post or page to its original post ID
* Accessible `[juslintek-language-switcher]` shortcode with `hreflang` and `aria-current="page"`
* Toggleable `<link rel="alternate" hreflang="...">` output in `<head>`
* WP-CLI commands (`wp juslintek-translate languages` and `wp juslintek-translate link`)

== Installation ==

1. Upload the `juslintek-translate` folder to `/wp-content/plugins/`, or upload the plugin ZIP through **Plugins -> Add New**.
2. Activate **Juslintek Translate** from the **Plugins** menu in WordPress.
3. Configure default language and `hreflang` settings under **Settings -> Translate**.

== Frequently Asked Questions ==

= How do I display a language switcher? =

Place `[juslintek-language-switcher]` in a post, page, or template. On singular content linked with translations, it outputs a `<nav>` with links to each available language.

= Does this plugin make external HTTP requests? =

No. Juslintek Translate runs entirely locally and does not phone home or send telemetry.

= Where do I get support? =

Open an issue on the plugin's GitHub repository: https://github.com/juslintek/juslintek-translate.

== Changelog ==

= 1.0.0 =
* Initial public release.

== Upgrade Notice ==

= 1.0.0 =
Initial public release.
