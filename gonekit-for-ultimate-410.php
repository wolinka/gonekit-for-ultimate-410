<?php
/**
 * Plugin Name:       GoneKit: URL Tools for Ultimate 410
 * Plugin URI:        https://github.com/wolinka/gonekit-for-ultimate-410
 * Description:       Adds a Post ID column, tag management and search to the Ultimate 410 URL table.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  ultimate-410
 * Author:            Wolinka
 * Author URI:        https://wolinka.com.tr
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       gonekit-for-ultimate-410
 */

if (!defined('ABSPATH')) {
    exit;
}

const GONEKIT_FOR_ULTIMATE_410_VERSION = '1.0.0';
const GONEKIT_FOR_ULTIMATE_410_PAGE_SIZE = 100;

/**
 * The addon only works in the admin area and only next to Ultimate 410.
 * WordPress loads this file before Ultimate 410, so wait until every plugin
 * is loaded before checking for it.
 */
add_action('plugins_loaded', 'gonekit_for_ultimate_410_init', 100);

function gonekit_for_ultimate_410_init()
{
    // UrlTable is left out on purpose: loading it this early is fatal, because
    // WP_List_Table, its parent class, is not available yet.
    if (!is_admin()
        || !class_exists(\TinyWeb\Ultimate410\Plugin::class)
        || !class_exists(\TinyWeb\Ultimate410\CustomTable::class)
        || !class_exists(\TinyWeb\Ultimate410\OptionsPage::class)) {
        return;
    }

    require_once __DIR__ . '/includes/post-matching.php';

    add_action('wp_ajax_gonekit_for_ultimate_410_add_tags', 'gonekit_for_ultimate_410_ajax_add_tags');

    if (!gonekit_for_ultimate_410_replace_table()) {
        add_action('admin_notices', 'gonekit_for_ultimate_410_integration_notice');
    }
}

/**
 * Replace Ultimate 410's UrlTable with our UrlTableAddon.
 *
 * Ultimate 410 offers no hook for this. It creates its table in a closure on
 * `current_screen`; find that closure by the objects it captured and register
 * ours in its place.
 *
 * @return bool False when the closure was not found.
 */
function gonekit_for_ultimate_410_replace_table()
{
    global $wp_filter;

    if (!isset($wp_filter['current_screen'])) {
        return false;
    }

    foreach ($wp_filter['current_screen']->callbacks as $priority => $callbacks) {
        foreach ($callbacks as $callback) {
            if (!isset($callback['function']) || !$callback['function'] instanceof \Closure) {
                continue;
            }

            $captured = (new \ReflectionFunction($callback['function']))->getStaticVariables();
            if (!isset($captured['page'], $captured['customTable'])
                || !$captured['page'] instanceof \TinyWeb\Ultimate410\OptionsPage
                || !$captured['customTable'] instanceof \TinyWeb\Ultimate410\CustomTable) {
                continue;
            }

            $page = $captured['page'];
            $custom_table = $captured['customTable'];

            remove_action('current_screen', $callback['function'], $priority);
            add_action('current_screen', function ($screen) use ($page, $custom_table) {
                if ($screen->base !== 'settings_page_' . $page->getId()) {
                    return;
                }

                require_once __DIR__ . '/includes/class-url-table-addon.php';

                $page->setTable(new \Wolinka\GoneKitForUltimate410\UrlTableAddon($custom_table));
                add_action('admin_enqueue_scripts', 'gonekit_for_ultimate_410_enqueue_assets');
            }, $priority);

            return true;
        }
    }

    return false;
}

/**
 * Load the script and styles of the table. Hooked only on the Ultimate 410
 * settings page.
 */
function gonekit_for_ultimate_410_enqueue_assets()
{
    wp_enqueue_style(
        'gonekit-for-ultimate-410',
        plugins_url('assets/css/admin.css', __FILE__),
        [],
        GONEKIT_FOR_ULTIMATE_410_VERSION
    );
    wp_enqueue_script(
        'gonekit-for-ultimate-410',
        plugins_url('assets/js/admin.js', __FILE__),
        ['jquery'],
        GONEKIT_FOR_ULTIMATE_410_VERSION,
        true
    );
    wp_localize_script('gonekit-for-ultimate-410', 'gonekitForUltimate410', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'action' => 'gonekit_for_ultimate_410_add_tags',
        'nonce' => wp_create_nonce('gonekit_for_ultimate_410_add_tags'),
        'i18n' => [
            'selectUrl' => __('Please select at least one URL', 'gonekit-for-ultimate-410'),
            'processing' => __('Processing...', 'gonekit-for-ultimate-410'),
            'error' => __('Error occurred', 'gonekit-for-ultimate-410'),
        ],
    ]);
}

/**
 * Tell the administrator on the Ultimate 410 settings page that the table
 * could not be extended, for example after an Ultimate 410 update.
 */
function gonekit_for_ultimate_410_integration_notice()
{
    $screen = get_current_screen();
    if (!$screen || $screen->base !== 'settings_page_' . \TinyWeb\Ultimate410\OptionsPage::SLUG
        || !current_user_can('manage_options')) {
        return;
    }

    echo '<div class="notice notice-warning is-dismissible"><p>';
    esc_html_e('GoneKit could not extend the URL table. This version of Ultimate 410 may not be supported; the table below is the original one.', 'gonekit-for-ultimate-410');
    echo '</p></div>';
}

/**
 * AJAX handler: add tags to the posts of the selected URLs.
 */
function gonekit_for_ultimate_410_ajax_add_tags()
{
    check_ajax_referer('gonekit_for_ultimate_410_add_tags', 'nonce');

    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => __('Permission denied', 'gonekit-for-ultimate-410')], 403);
    }

    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each ID is validated as a positive integer below.
    $ids = isset($_POST['rule_ids']) ? wp_unslash($_POST['rule_ids']) : [];
    $tag_name = isset($_POST['tag_name']) && is_string($_POST['tag_name'])
        ? sanitize_text_field(wp_unslash($_POST['tag_name'])) : '';

    if (!is_array($ids) || !$ids || count($ids) > GONEKIT_FOR_ULTIMATE_410_PAGE_SIZE || trim($tag_name, " ,") === '') {
        wp_send_json_error(['message' => __('Invalid data', 'gonekit-for-ultimate-410')], 400);
    }

    $rule_ids = [];
    foreach ($ids as $value) {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            wp_send_json_error(['message' => __('Invalid rule ID.', 'gonekit-for-ultimate-410')], 400);
        }
        $rule_ids[$id] = $id;
    }

    global $wpdb;
    $table_name = (new \TinyWeb\Ultimate410\CustomTable())->getTableName();
    $placeholders = implode(', ', array_fill(0, count($rule_ids), '%d'));
    // The rules live in Ultimate 410's own table and change without any hook
    // that could clear a cache, so they are read directly. $placeholders only
    // holds one %d per ID.
    // phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders
    $rules = $wpdb->get_results($wpdb->prepare(
        "SELECT request FROM %i WHERE regex = 0 AND id IN ($placeholders)",
        array_merge([$table_name], array_values($rule_ids))
    ));
    // phpcs:enable

    $tagged = 0;
    $denied = 0;
    foreach ($rules as $rule) {
        $post_id = gonekit_for_ultimate_410_get_post_id($rule->request);
        if (!$post_id || !is_object_in_taxonomy(get_post_type($post_id), 'post_tag')) {
            continue;
        }
        if (!current_user_can('edit_post', $post_id)) {
            $denied++;
            continue;
        }

        $result = wp_set_post_tags($post_id, $tag_name, true);
        if (!is_wp_error($result) && !empty($result)) {
            $tagged++;
        }
    }

    if (!$tagged && $denied) {
        wp_send_json_error(['message' => __('Permission denied', 'gonekit-for-ultimate-410')], 403);
    }

    $message = sprintf(
        /* translators: %d: Number of posts tagged. */
        __('%d post(s) tagged successfully.', 'gonekit-for-ultimate-410'),
        $tagged
    );

    $skipped = count($rule_ids) - $tagged;
    if ($skipped) {
        $message .= ' ' . sprintf(
            /* translators: %d: Number of selected rules that could not be tagged. */
            __('%d URL(s) could not be tagged.', 'gonekit-for-ultimate-410'),
            $skipped
        );
    }

    wp_send_json_success(['message' => $message, 'tagged' => $tagged, 'skipped' => $skipped]);
}
