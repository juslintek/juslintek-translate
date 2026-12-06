<?php declare(strict_types=1);

namespace Juslintek\Translate;

defined('ABSPATH') || exit;

/**
 * Language taxonomy, translation linking, switcher shortcode and hreflang tags.
 */
final class Multilingual {

    public const TAXONOMY            = 'juslintek_language';
    public const META_TRANSLATION_OF = '_juslintek_translation_of';

    /** Default languages seeded on first run: slug => label. */
    private const DEFAULT_LANGS = [
        'en' => 'English',
        'lt' => 'Lithuanian',
        'es' => 'Spanish',
        'fr' => 'French',
        'de' => 'German',
    ];

    /** Register the language taxonomy, meta, shortcode and hreflang output. */
    public static function register(): void {
        register_taxonomy(self::TAXONOMY, ['post', 'page'], [
            'labels'       => [
                'name'          => __('Languages', 'juslintek-translate'),
                'singular_name' => __('Language', 'juslintek-translate'),
            ],
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => true,
            'hierarchical' => false,
        ]);

        $auth_callback = static function ($allowed = false, $meta_key = '', $object_id = 0): bool {
            unset($allowed, $meta_key);
            $post_id = is_numeric($object_id) ? (int) $object_id : 0;
            return $post_id > 0 ? current_user_can('edit_post', $post_id) : current_user_can('edit_posts');
        };

        foreach (['post', 'page'] as $type) {
            register_post_meta($type, self::META_TRANSLATION_OF, [
                'type'              => 'integer',
                'single'            => true,
                'show_in_rest'      => true,
                'sanitize_callback' => 'absint',
                'auth_callback'     => $auth_callback,
            ]);
        }

        add_shortcode('juslintek-language-switcher', [__CLASS__, 'switcher']);
        add_shortcode('gratis-language-switcher', [__CLASS__, 'switcher']);
        add_action('wp_head', [__CLASS__, 'hreflang']);

        self::seedDefaults();
    }

    /** Seed the default language terms once (option-guarded). */
    private static function seedDefaults(): void {
        if (get_option('juslintek_translate_seeded')) {
            return;
        }
        foreach (self::DEFAULT_LANGS as $slug => $label) {
            if (!term_exists($slug, self::TAXONOMY)) {
                wp_insert_term($label, self::TAXONOMY, ['slug' => $slug]);
            }
        }
        update_option('juslintek_translate_seeded', 1, false);
    }

    /** `[juslintek-language-switcher]` renders links to a post's translations. */
    public static function switcher(): string {
        if (!is_singular()) {
            return '';
        }
        $current      = (int) get_the_ID();
        $translations = $current > 0 ? self::getTranslations($current) : [];
        if (empty($translations)) {
            return '';
        }

        $html = '<nav class="juslintek-lang-switcher" aria-label="' . esc_attr__('Language', 'juslintek-translate') . '">';
        foreach ($translations as $lang => $trans_id) {
            $url    = get_permalink($trans_id);
            $label  = esc_html(strtoupper($lang));
            $active = (int) $trans_id === $current;
            if (!$url) {
                continue;
            }
            $html .= '<a href="' . esc_url($url) . '" hreflang="' . esc_attr($lang) . '"'
                . ($active ? ' aria-current="page"' : '') . '>' . $label . '</a> ';
        }
        $html .= '</nav>';
        return $html;
    }

    /** Emit `<link rel="alternate" hreflang>` tags for singular content. */
    public static function hreflang(): void {
        if (!is_singular() || !Settings::hreflangEnabled()) {
            return;
        }
        $post_id = (int) get_the_ID();
        if ($post_id <= 0) {
            return;
        }
        $translations = self::getTranslations($post_id);
        foreach ($translations as $lang => $trans_id) {
            $url = get_permalink($trans_id);
            if (!$url) {
                continue;
            }
            echo '<link rel="alternate" hreflang="' . esc_attr($lang) . '" href="' . esc_url($url) . '">' . "\n";
        }
    }

    /**
     * Resolve the set of translations for a post, keyed by language slug.
     *
     * @return array<string,int>
     */
    public static function getTranslations(int $postId): array {
        $original = (int) get_post_meta($postId, self::META_TRANSLATION_OF, true);
        $original = $original > 0 ? $original : $postId;

        // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- translation grouping is the intended query.
        $args = [
            'post_type'      => get_post_type($postId) ?: 'post',
            'posts_per_page' => 50, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- bounded set of translations.
            'post_status'    => 'publish',
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- bounded translation-group lookup.
            'meta_query'     => [['key' => self::META_TRANSLATION_OF, 'value' => $original]],
        ];
        $all = get_posts($args);

        $translations = [];
        foreach ($all as $p) {
            $langs = wp_get_object_terms($p->ID, self::TAXONOMY, ['fields' => 'slugs']);
            if (!is_wp_error($langs) && !empty($langs)) {
                $translations[$langs[0]] = (int) $p->ID;
            }
        }

        $origLangs = wp_get_object_terms($original, self::TAXONOMY, ['fields' => 'slugs']);
        if (!is_wp_error($origLangs) && !empty($origLangs)) {
            $translations[$origLangs[0]] = $original;
        }

        return $translations;
    }

    /**
     * All registered languages, keyed by slug.
     *
     * @return array<string,string>
     */
    public static function languages(): array {
        $terms = get_terms(['taxonomy' => self::TAXONOMY, 'hide_empty' => false]);
        if (is_wp_error($terms) || empty($terms)) {
            return [];
        }
        $out = [];
        foreach ($terms as $term) {
            $out[$term->slug] = $term->name;
        }
        return $out;
    }
}
