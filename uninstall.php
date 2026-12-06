<?php
/**
 * Uninstall Juslintek Translate.
 *
 * Removes all plugin options, language taxonomy terms, and translation link post meta cleanly on SQLite and MySQL.
 */

defined('ABSPATH') || exit;
defined('WP_UNINSTALL_PLUGIN') || exit;

global $wpdb;

// Remove plugin options (current and legacy prefixes).
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
    $wpdb->prepare(
        "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s ESCAPE '!' OR option_name LIKE %s ESCAPE '!'",
        'juslintek!_translate!_%',
        'gratis!_translate!_%'
    )
);

// Remove language taxonomy terms (current and legacy taxonomies) using SQLite-safe WordPress APIs.
foreach (['juslintek_language', 'gratis_language', 'language'] as $juslintek_translate_tax) {
    if (! taxonomy_exists($juslintek_translate_tax)) {
        register_taxonomy($juslintek_translate_tax, ['post', 'page'], ['public' => false]);
    }
    $juslintek_translate_term_ids = get_terms([
        'taxonomy'   => $juslintek_translate_tax,
        'hide_empty' => false,
        'fields'     => 'ids',
    ]);
    if (! is_wp_error($juslintek_translate_term_ids) && is_array($juslintek_translate_term_ids)) {
        foreach ($juslintek_translate_term_ids as $juslintek_translate_term_id) {
            wp_delete_term((int) $juslintek_translate_term_id, $juslintek_translate_tax);
        }
    }
}

// Remove translation link post meta (current and legacy keys).
delete_post_meta_by_key('_juslintek_translation_of');
delete_post_meta_by_key('_translation_of');
