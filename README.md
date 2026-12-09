# Featured Image Column 
**Contributors:** austyfrosty, DH-Shredder, MartyThornley, chrisjean  
**Donate link:** https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=XQRHECLPQ46TE  
**Tags:** featured image, admin, column  
**Requires at least:** 6.2  
**Tested up to:** 7.2  
**Stable tag:** 1.4.0  
**Requires PHP:** 8.2  

Adds a column to public post types edit screen where the featured image of each post will be shown (if available).
 
<p align="center">
<a href="https://wordpress.org/plugins/featured-image-column/"><img src="./.wordpress-org/banner-1544x500.png" width="1544"></a>
</p>

## Description 

As of version 0.2.2 you can select which post types you'd like to have the image column.
It adds a column before the title (far left) that shows each post's featured image, if the post type supports it and one is set.

Want to change the default image? Filter your own image by using `featured_image_column_default_image`
or filter your own CSS by using the `featured_image_column_css` filter hook.

### Example actions/filters 

**Change thumbnail size**
```php
function my_custom_featured_image_size(mixed $size, int $post_id): mixed {
    if (in_array($post_id, [1, 5, 23], true)) {
        return [65, 65];
    }

	return $size;
}
add_filter('featured_image_post_thumbnail_size', 'my_custom_featured_image_size', 10, 2);
```

**Add support for a custom default image**
```php
function my_custom_featured_image_column_image(string $image, int $post_id): string {
    if (in_array($post_id, [1, 5, 23], true)) {
        return trailingslashit( get_stylesheet_directory_uri() ) . 'images/featured-image.png';
    }

	return $image;
}
add_filter('featured_image_column_default_image', 'my_custom_featured_image_column_image', 10, 2);
```

**Remove support for post types** *Use the `featured_image_column_init` action hook for your filter.*
```php
function frosty_featured_image_column_init_func() {
    add_filter('featured_image_column_post_types', 'frosty_featured_image_column_remove_post_types', 11); // Remove
}
add_action('featured_image_column_init', 'frosty_featured_image_column_init_func');

function frosty_featured_image_column_remove_post_types(array $post_types): array {
    foreach ($post_types as $key => $post_type) {
        if ($post_type === 'post-type') { // Post type you'd like removed. Ex: 'post' or 'page'
            unset($post_types[$key]);
        }
    }
    return $post_types;
}
```

For more questions please visit [https://austin.passy.co](https://austin.passy.co/wordpress-plugins/featured-image-column/)

## Installation 

Follow the steps below to install the plugin.

1. Upload the `featured-image-column` directory to the /wp-content/plugins/ directory. OR click add new plugin in your WordPress admin.
2. Activate the plugin through the 'Plugins' menu in WordPress.

## Screenshots 

### 1. Post edit.php screen.
![Post edit.php screen.](https://ps.w.org/featured-image-column/assets/screenshot-1.png)

## Changelog

### Version 1.4.0

* Requires PHP >= 8.2.
* Fix: the settings page now lists every public post type that supports featured images, so a post type you unchecked can be re-enabled.
* Fix: unchecking every post type is saved instead of being reset to all post types on the next visit to the settings page.
* Fix: the image column is kept after a Quick Edit save.
* Fix: list tables without a `title` column (e.g. WooCommerce products) now get the image column.
* Fix: a featured image whose attachment was deleted shows the default image instead of an empty cell.
* Restored: the `featured_image_column_init`, `featured_image_column_post_types` and `featured_image_column_css` hooks documented here, which stopped firing in 1.0.0.
* Settings are sanitized against the available post types; settings are removed when the plugin is deleted.
* The stylesheet only loads on enabled post type list tables; the settings page markup is escaped and accessible; a Settings link was added to the Plugins screen.

### Version 1.3.0 (2026/08/14)

* New compressed default image: (before) 4.2 K → (after) 235 B
* Add: filter to allow modification of post_thumbnail size `featured_image_post_thumbnail_size` (defaults to [50,50]).
* Add: pass (int) post_id to default image filter as second param.
* Qualifier can be replaced with an import
* Fix: The (readme) Contributors field should only contain WordPress.org usernames.
* Fix: The (readme) License field is missing. A GPLv2 or later compatible license should be specified.

### Version 1.2.0 (2026/07/24)

* Tested upto WordPress 7.1.0.
* Added width/height value to `get_the_post_thumbnail`.

### Version 1.1.0 (2024/11/29)

* Tested up WordPress 6.7.1.
* Added GitHub Release -> WordPress.org Action.
* Resolve 1.0.0 Release call_user_func errors and incorrect file path(s).

### Version 1.0.0 (2023/11/16)

* Update code for PHP >= 8.0.
* Update for WordPress >= 6.2.

### Version 0.3.2 (06/26/17)

* Missed short-array syntax updates for PHP < 5.4 compatibility.

### Version 0.3.1 (06/26/17) 

* Fix for PHP versions < 5.4.
* Please update your PHP versions!

### Version 0.3 (06/25/17) 

* Code cleanup.
* Tested with WordPress 4.8 new minimum version requirement set to 4.4.
* Image columns work correctly when using Quick Edit now (no more collapsing)!
* Removed use of additional wp_cache.s
* Toggling setting controls for post types works again (turn on/off featured image column per post type).

### Version 0.2.3 (04/4/15) 

* Make sure get_the_image() returns the cached image. /ht Djules

### Version 0.2.2 (12/3/14) 

* Wow. Exactly one year to the day since the last update!
* Added settings to turn on/off featured image column per post type.
* Added pre load hook `featured_image_column_init`.
* Better custom post type column manager filter.

### Version 0.2.1 (12/3/13) 

* Fixed custom post type support.

### Version 0.2.0 (12/2/13) 

* Updated version to WordPress 3.8 compatable and PHP 5.3+
* Added new filter `featured_image_column_post_types` for post type support (add/remove).
* Removed closing PHP.

### Version 0.1.10 (9/5/13) 

* Fixed `PHP Deprecated:  Assigning the return value of new by reference is deprecated in /featured-image-column/featured-image-column.php on line 157`.

### Version 0.1.9 (3/11/12) 

* Fixed repeat images per posts.
* Added filter to style sheet, (use your own CSS to make the thumbnail bigger).

### Version 0.1.8 (2/16/12) 

* Updated `wp_cache_set/get`

### Version 0.1.7 (1/18/12) 

* Tried to update some code to fix repeated images.

### Version 0.1.6 (11/21/11) 

* Code edits by Chris Jean of ithemes.com.

### Version 0.1.5 (10/18/11) 

* Fixed latest post image showing up across all posts.
* Reset the query check.

### Version 0.1.4 (10/17/11) 

* Added filter for `post_type`'s, thanks to [Bill Erickson](http://wordpress.org/support/topic/plugin-featured-image-column-filter-for-post-types?replies=1)
* Fixed error when zero posts exists (very rare).

### Version 0.1.3 (10/17/11) 

* Added a light caching script for the images.
* Updated a contributors .org profile name.

### Version 0.1.2 (9/30/11) 

* Removed PHP4 constructor.
* TODO: Fix error when no posts exists.

### Version 0.1.1 (9/20/11) 

* Add support for public `$post_type`'s that support `'post-thumbnails'`.

### Version 0.1 (9/14/11) 

* Initial release.

## Upgrade Notice 

### 1.4.0
Requires PHP 8.2 or higher.

### 0.3 
Code cleanup, compatibility updates for WordPress 4.8, quick edit no longer collapses the columns and the settings actually toggle post_types on/off!
