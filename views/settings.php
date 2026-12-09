<?php

/**
 * Settings page view, included from FeatureImageColumn::settingsPage().
 *
 * @var WP_Post_Type[] $available_post_types Public post types that support featured images, keyed by name.
 * @var string[] $enabled_post_types Post type names currently enabled.
 */

use TheFrosty\FeatureImageColumn;

defined('ABSPATH') || exit;

?>
<div class="wrap">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    <p>
        <?php
        printf(
            /* translators: %s: plugin author link. */
            esc_html__('By %s', 'featured-image-column'),
            '<a href="https://austin.passy.co">Austin Passy</a>'
        );
        ?>
    </p>

    <form method="post" action="<?php echo esc_url(admin_url('options.php')); ?>">
        <?php settings_fields(FeatureImageColumn::OPTION_GROUP); ?>

        <table class="form-table" role="presentation">
            <tbody>
            <tr>
                <th scope="row"><?php esc_html_e('Allowed Post Types', 'featured-image-column'); ?></th>
                <td>
                    <?php if (empty($available_post_types)) : ?>
                        <p><?php esc_html_e('No public post types support featured images.', 'featured-image-column'); ?></p>
                    <?php else : ?>
                        <fieldset>
                            <legend class="screen-reader-text">
                                <?php esc_html_e('Allowed Post Types', 'featured-image-column'); ?>
                            </legend>
                            <?php foreach ($available_post_types as $post_type) : ?>
                                <?php $featured_image_column_field_id = FeatureImageColumn::MENU_SLUG . '-' . $post_type->name; ?>
                                <label for="<?php echo esc_attr($featured_image_column_field_id); ?>">
                                    <input
                                        type="checkbox"
                                        id="<?php echo esc_attr($featured_image_column_field_id); ?>"
                                        name="<?php echo esc_attr(FeatureImageColumn::OPTION_NAME); ?>[]"
                                        value="<?php echo esc_attr($post_type->name); ?>"
                                        <?php checked(in_array($post_type->name, $enabled_post_types, true)); ?>
                                    >
                                    <?php echo esc_html($post_type->labels->name); ?>
                                    <code><?php echo esc_html($post_type->name); ?></code>
                                </label><br>
                            <?php endforeach; ?>
                        </fieldset>
                        <p class="description">
                            <?php
                            esc_html_e(
                                'By default all public post types that support featured images are selected.',
                                'featured-image-column'
                            );
                            ?>
                        </p>
                    <?php endif; ?>
                </td>
            </tr>
            </tbody>
        </table>
        <?php submit_button(); ?>
    </form>
</div>
