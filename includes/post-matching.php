<?php

use TinyWeb\Ultimate410\Plugin;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Returns the slug the post uses while published. When a post is trashed,
 * WordPress appends `__trashed` to the slug and keeps the original in post meta.
 *
 * @return string
 */
function gonekit_for_ultimate_410_post_slug($post)
{
    if ($post->post_status !== 'trash') {
        return $post->post_name;
    }

    $desired = get_post_meta($post->ID, '_wp_desired_post_slug', true);

    return is_string($desired) && $desired !== ''
        ? $desired : preg_replace('/__trashed$/', '', $post->post_name);
}

/**
 * Builds the encoded, site-root-relative path the way Ultimate 410 stores it.
 * Plain links, which differ only by query string, cannot identify a rule.
 *
 * @return string|false
 */
function gonekit_for_ultimate_410_post_path($post)
{
    $type = $post ? get_post_type_object($post->post_type) : null;
    if (!$type || !$type->public || $type->name === 'attachment'
        || !in_array($post->post_status, ['publish', 'private', 'draft', 'pending', 'trash'], true)) {
        return false;
    }

    $name = gonekit_for_ultimate_410_post_slug($post);
    if ($name === '') {
        return false;
    }

    if ($type->hierarchical) {
        // Trashed ancestors also enter the path with their original slugs.
        foreach (get_post_ancestors($post) as $ancestor_id) {
            $ancestor = get_post($ancestor_id);
            $ancestor_name = $ancestor ? gonekit_for_ultimate_410_post_slug($ancestor) : '';
            if ($ancestor_name === '') {
                return false;
            }
            $name = $ancestor_name . '/' . $name;
        }
    }

    // Page and custom post type links re-read the post from the database, so
    // a slug set on the copy never reaches them. Like get_sample_permalink(),
    // take the link with its placeholder and fill in the name ourselves.
    $sample = clone $post;
    $sample->post_status = 'publish';
    $sample->filter = 'sample';

    $link = get_permalink($sample, true);
    if (!$link) {
        return false;
    }
    $link = str_replace(['%pagename%', '%postname%', '%' . $post->post_type . '%'], $name, $link);

    if (strpos($link, home_url('/')) !== 0 || wp_parse_url($link, PHP_URL_QUERY) !== null) {
        return false;
    }

    // Plugin::sanitize() also strips the subdirectory in home_url().
    return Plugin::sanitize($link);
}

/**
 * Returns the ID of the post if exactly one matches the stored rule path.
 *
 * @return int|false
 */
function gonekit_for_ultimate_410_get_post_id($url)
{
    global $wpdb;
    static $cache = [];

    if (!class_exists(Plugin::class)) {
        return false;
    }

    $path = ltrim($url, '/');
    $key = get_current_blog_id() . ':' . $path;
    if (isset($cache[$key])) {
        return $cache[$key];
    }

    if ($path === '') {
        $front = get_option('show_on_front') === 'page' ? (int) get_option('page_on_front') : 0;
        return $cache[$key] = $front && get_post_type($front) === 'page' ? $front : false;
    }

    $url = rawurldecode($path);
    $direct = url_to_postid(home_url('/' . $url));
    $slug = sanitize_title(wp_basename($url));
    $types = array_values(array_diff(get_post_types(['public' => true]), ['attachment']));
    if (!$types) {
        return $cache[$key] = false;
    }

    // A trashed post and a new one can share a path. Verify the ID WordPress
    // returns together with the other candidates.
    $placeholders = implode(', ', array_fill(0, count($types), '%s'));
    // No core function looks posts up by slug across types and statuses, the
    // trash included. The result is cached for the request in $cache.
    // $placeholders only holds one %s per post type.
    // phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts}
         WHERE post_type IN ($placeholders)
           AND post_status IN ('publish', 'private', 'draft', 'pending', 'trash')
           AND post_name IN (%s, %s)
         UNION
         SELECT p.ID FROM {$wpdb->posts} p
         INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID
         WHERE p.post_type IN ($placeholders) AND p.post_status = 'trash'
           AND m.meta_key = '_wp_desired_post_slug' AND m.meta_value = %s",
        array_merge($types, [$slug, $slug . '__trashed'], $types, [$slug])
    ));
    // phpcs:enable

    if ($wpdb->last_error) {
        return false;
    }
    if ($direct) {
        $ids[] = $direct;
    }

    $match = false;
    foreach (array_unique($ids) as $id) {
        if (gonekit_for_ultimate_410_post_path(get_post($id)) !== $path) {
            continue;
        }
        if ($match) {
            return $cache[$key] = false;
        }
        $match = (int) $id;
    }

    return $cache[$key] = $match;
}
