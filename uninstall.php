<?php

/**
 * Remove the plugin's settings when it is deleted from the Plugins screen.
 *
 * @package TheFrosty\FeatureImageColumn
 */

declare(strict_types=1);

defined('WP_UNINSTALL_PLUGIN') || exit;

require_once __DIR__ . '/src/FeatureImageColumn.php';

if (!is_multisite()) {
    delete_option(TheFrosty\FeatureImageColumn::OPTION_NAME);
    return;
}

foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $featured_image_column_site_id) {
    switch_to_blog((int)$featured_image_column_site_id);
    delete_option(TheFrosty\FeatureImageColumn::OPTION_NAME);
    restore_current_blog();
}
