<?php

/**
 * Plugin Name: Featured Image Column
 * Plugin URI: https://wordpress.org/plugins/featured-image-column/
 * Description: Adds a column to the edit screen with the featured image if it exists.
 * Version: 1.4.0
 * Author: Austin Passy
 * Author URI: https://austin.passy.co
 * Requires at least: 6.2
 * Tested up to: 7.1
 * Requires PHP: 8.2
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: featured-image-column
 *
 * @copyright 2009 - 2026
 * @author Austin Passy
 * @link https://frosty.media/
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @package TheFrosty\FeatureImageColumn
 */

declare(strict_types=1);

use TheFrosty\FeatureImageColumn;

defined('ABSPATH') || exit;

// The column, its stylesheet and the settings page only exist in the admin (admin-ajax included, for Quick Edit).
if (!is_admin()) {
    return;
}

require_once __DIR__ . '/src/FeatureImageColumn.php';

(new FeatureImageColumn(__FILE__))->addHooks();
