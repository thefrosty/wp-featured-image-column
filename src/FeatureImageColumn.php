<?php

declare(strict_types=1);

namespace TheFrosty;

use WP_Post_Type;
use function add_action;
use function add_filter;
use function add_options_page;
use function admin_url;
use function apply_filters;
use function array_combine;
use function array_filter;
use function array_intersect;
use function array_keys;
use function array_map;
use function array_values;
use function do_action;
use function dirname;
use function esc_attr;
use function esc_html__;
use function esc_url;
use function get_current_screen;
use function get_option;
use function get_post_types;
use function get_the_post_thumbnail;
use function has_post_thumbnail;
use function in_array;
use function is_array;
use function is_string;
use function plugin_basename;
use function plugins_url;
use function post_type_supports;
use function register_setting;
use function sprintf;
use function wp_doing_ajax;
use function wp_enqueue_style;

/**
 * Class FeatureImageColumn
 * @package TheFrosty
 */
final readonly class FeatureImageColumn
{

    public const VERSION = '1.4.0';
    public const COLUMN_ID = 'featured-image';
    public const OPTION_NAME = 'featured_image_column';
    public const OPTION_GROUP = 'featured_image_column_post_types';
    public const MENU_SLUG = 'featured-image-column';
    public const STYLE_HANDLE = 'featured-image-column';
    public const CAPABILITY = 'manage_options';
    public const LIST_SCREEN = 'edit.php';
    public const THUMBNAIL_SUPPORT = 'thumbnail';
    public const THUMBNAIL_SIZE = [50, 50];
    public const DEFAULT_IMAGE = 'images/default.png';
    public const DEFAULT_IMAGE_SIZE = 32;
    public const STYLESHEET = 'css/column.css';
    public const SETTINGS_VIEW = '/views/settings.php';

    // Public hooks (documented in readme.txt).
    public const HOOK_INIT = 'featured_image_column_init';
    public const HOOK_POST_TYPES = 'featured_image_column_post_types';
    public const HOOK_CSS = 'featured_image_column_css';
    public const HOOK_DEFAULT_IMAGE = 'featured_image_column_default_image';
    public const HOOK_THUMBNAIL_SIZE = 'featured_image_post_thumbnail_size';

    /**
     * FeatureImageColumn constructor.
     * @param string $file Absolute path to the main plugin file.
     */
    public function __construct(private string $file)
    {
    }

    /**
     * Register the admin hooks.
     * @since 0.3
     */
    public function addHooks(): void
    {
        add_action('admin_menu', [$this, 'adminMenu']);
        add_action('admin_init', [$this, 'adminInit']);
        add_action('admin_enqueue_scripts', [$this, 'style']);
        add_filter('plugin_action_links_' . plugin_basename($this->file), [$this, 'actionLinks']);
    }

    /**
     * Register our settings page.
     */
    public function adminMenu(): void
    {
        add_options_page(
            esc_html__('Featured Image Column', 'featured-image-column'),
            esc_html__('Featured Image Column', 'featured-image-column'),
            self::CAPABILITY,
            self::MENU_SLUG,
            function (): void {
                $this->settingsPage();
            }
        );
    }

    /**
     * Register settings everywhere in the admin; register the column only on the list table screen,
     * and during admin-ajax so Quick Edit's re-rendered row keeps the image column.
     */
    public function adminInit(): void
    {
        $this->registerSettings();

        if (!$this->isListTableRequest()) {
            return;
        }

        /**
         * Fires before the column is registered, so themes can hook `featured_image_column_post_types`.
         */
        do_action(self::HOOK_INIT);

        foreach ($this->getEnabledPostTypes() as $post_type) {
            add_filter("manage_{$post_type}_posts_columns", [$this, 'columns']);
            add_action("manage_{$post_type}_posts_custom_column", [$this, 'columnData'], 10, 2);
        }
    }

    /**
     * Enqueue our stylesheet on enabled post type list tables only.
     * @param string $hook_suffix The current admin page.
     */
    public function style(string $hook_suffix): void
    {
        if ($hook_suffix !== self::LIST_SCREEN) {
            return;
        }

        $screen = get_current_screen();
        if ($screen === null || !in_array($screen->post_type, $this->getEnabledPostTypes(), true)) {
            return;
        }

        $src = apply_filters(self::HOOK_CSS, plugins_url(self::STYLESHEET, $this->file));
        wp_enqueue_style(self::STYLE_HANDLE, esc_url((string)$src), [], self::VERSION);
    }

    /**
     * Add a "Settings" link to the plugin's row on the Plugins screen.
     * @param array $links
     * @return array
     */
    public function actionLinks(array $links): array
    {
        $links[] = sprintf(
            '<a href="%1$s">%2$s</a>',
            esc_url(admin_url('options-general.php?page=' . self::MENU_SLUG)),
            esc_html__('Settings', 'featured-image-column')
        );

        return $links;
    }

    /**
     * Insert the image column before the 'title' column (or after the checkbox column when
     * a list table has no 'title' column).
     * @param array $columns
     * @return array
     */
    public function columns(array $columns): array
    {
        $column = [self::COLUMN_ID => esc_html__('Image', 'featured-image-column')];

        if (!isset($columns['title'])) {
            $checkbox = isset($columns['cb']) ? ['cb' => $columns['cb']] : [];

            return $checkbox + $column + $columns;
        }

        $new_columns = [];
        foreach ($columns as $key => $title) {
            if ($key === 'title') {
                $new_columns += $column;
            }
            $new_columns[$key] = $title;
        }

        return $new_columns;
    }

    /**
     * Output the image.
     * @param string $column_name
     * @param int $post_id
     */
    public function columnData(string $column_name, int $post_id): void
    {
        if ($column_name !== self::COLUMN_ID) {
            return;
        }

        // Escaped by core (get_the_post_thumbnail()) or in getDefaultImage().
        echo $this->getTheImage($post_id); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    /**
     * Sanitize the saved post types: keep only public post types that support thumbnails.
     * @param mixed $input
     * @return array<string, string> Post type names keyed by name.
     */
    public function sanitize(mixed $input): array
    {
        if (!is_array($input)) {
            return [];
        }

        $selected = array_map('sanitize_key', array_filter($input, 'is_string'));
        $valid = array_values(array_intersect(array_keys($this->getAvailablePostTypes()), $selected));

        return array_combine($valid, $valid);
    }

    /**
     * Output our settings.
     * @since 0.2.2
     */
    private function settingsPage(): void
    {
        $available_post_types = $this->getAvailablePostTypes();
        $enabled_post_types = $this->getSavedPostTypes();

        include dirname($this->file) . self::SETTINGS_VIEW;
    }

    /**
     * Register the plugins settings.
     */
    private function registerSettings(): void
    {
        register_setting(
            self::OPTION_GROUP,
            self::OPTION_NAME,
            [
                'type' => 'array',
                'sanitize_callback' => [$this, 'sanitize'],
                'show_in_rest' => false,
            ]
        );
    }

    /**
     * Whether the current request renders (or re-renders via Quick Edit) a posts list table.
     * @return bool
     */
    private function isListTableRequest(): bool
    {
        global $pagenow;

        return $pagenow === self::LIST_SCREEN || wp_doing_ajax();
    }

    /**
     * Get the image HTML for a post, falling back to the default image when there is no featured image
     * (or the attachment no longer exists).
     * @param int $post_id
     * @return string
     */
    private function getTheImage(int $post_id): string
    {
        if (has_post_thumbnail($post_id)) {
            $size = apply_filters(self::HOOK_THUMBNAIL_SIZE, self::THUMBNAIL_SIZE, $post_id);
            $image = get_the_post_thumbnail($post_id, $size);
            if ($image !== '') {
                return $image;
            }
        }

        return $this->getDefaultImage($post_id);
    }

    /**
     * The placeholder image. It is decorative (the title is in the next column), so the alt text is empty.
     * @param int $post_id
     * @return string
     */
    private function getDefaultImage(int $post_id): string
    {
        $src = apply_filters(self::HOOK_DEFAULT_IMAGE, plugins_url(self::DEFAULT_IMAGE, $this->file), $post_id);

        return sprintf(
            '<img src="%1$s" alt="" width="%2$d" height="%2$d" loading="lazy" decoding="async">',
            esc_url((string)$src),
            self::DEFAULT_IMAGE_SIZE
        );
    }

    /**
     * Public post types that support featured images, keyed by name.
     * @return array<string, WP_Post_Type>
     */
    private function getAvailablePostTypes(): array
    {
        return array_filter(
            get_post_types(['public' => true], 'objects'),
            static fn(WP_Post_Type $post_type): bool => post_type_supports($post_type->name, self::THUMBNAIL_SUPPORT)
        );
    }

    /**
     * The post types chosen on the settings page. Until the settings are saved, every available post type
     * is enabled; once saved, an empty selection is respected.
     * @return string[]
     */
    private function getSavedPostTypes(): array
    {
        $saved = get_option(self::OPTION_NAME, null);
        if (!is_array($saved)) {
            return array_keys($this->getAvailablePostTypes());
        }

        return array_values(array_filter($saved, 'is_string'));
    }

    /**
     * The saved post types, passed through the `featured_image_column_post_types` filter.
     * @return string[]
     */
    private function getEnabledPostTypes(): array
    {
        $post_types = (array)apply_filters(self::HOOK_POST_TYPES, $this->getSavedPostTypes());

        return array_values(
            array_filter(
                $post_types,
                static fn(mixed $post_type): bool => is_string($post_type) &&
                    post_type_supports($post_type, self::THUMBNAIL_SUPPORT)
            )
        );
    }
}
