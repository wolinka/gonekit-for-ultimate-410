<?php

namespace Wolinka\GoneKitForUltimate410;

if (!defined('ABSPATH')) {
    exit;
}

// Load the WP_List_Table class.
if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

use TinyWeb\Ultimate410\UrlTable;

class UrlTableAddon extends UrlTable
{
    /**
     * @var \TinyWeb\Ultimate410\CustomTable
     */
    private $custom_table;

    private const MAX_TAG_CANDIDATES = 2000;
    private $tag_filter_too_broad = false;

    /**
     * Constructor
     */
    public function __construct(\TinyWeb\Ultimate410\CustomTable $custom_table, $args = [])
    {
        $this->custom_table = $custom_table;
        parent::__construct($custom_table, $args);
    }

    /**
     * Define the columns (adds the Post ID and Tags columns).
     */
    public function get_columns()
    {
        $columns = parent::get_columns();

        // Insert the Post ID and Tags columns before Actions.
        $new_columns = [];
        foreach ($columns as $key => $value) {
            if ($key === 'actions') {
                $new_columns['post_id'] = esc_html__('Post ID', 'gonekit-for-ultimate-410');
                $new_columns['tags'] = esc_html__('Tags', 'gonekit-for-ultimate-410');
            }
            $new_columns[$key] = $value;
        }

        return $new_columns;
    }

    /**
     * Default column handler
     */
    public function column_default($item, $column_name)
    {
        if ($column_name === 'post_id') {
            return $this->column_post_id($item);
        }

        if ($column_name === 'tags') {
            return $this->column_tags($item);
        }

        return parent::column_default($item, $column_name);
    }

    /**
     * Override display() to add the search box and the tag filter.
     */
    public function display()
    {
        $page = sanitize_key($this->request_text('page'));
        $tab = $this->request_text('tab');
        ?>
        <form method="get" class="gonekit-for-ultimate-410-filters">
            <input type="hidden" name="page" value="<?php echo esc_attr($page); ?>" />
            <?php if ($tab !== '') : ?>
                <input type="hidden" name="tab" value="<?php echo esc_attr($tab); ?>" />
            <?php endif; ?>

            <?php $this->tag_filter(); ?>

            <?php $this->search_box(__('Search', 'gonekit-for-ultimate-410'), 'gonekit-for-ultimate-410'); ?>
        </form>
        <?php
        if ($this->tag_filter_too_broad) {
            echo '<div class="notice notice-warning inline"><p>';
            printf(
                /* translators: %d: Maximum number of rules checked for a single tag filter. */
                esc_html__('More than %d rules need checking for this tag. Narrow the results using the URL search.', 'gonekit-for-ultimate-410'),
                absint(self::MAX_TAG_CANDIDATES)
            );
            echo '</p></div>';
            return;
        }

        parent::display();

        // Bulk tag form.
        $this->bulk_tag_form();
    }

    /**
     * Tag filter dropdown
     */
    private function tag_filter()
    {
        $tags = get_tags(array('hide_empty' => false));
        $selected_tag = $this->selected_tag();

        if (empty($tags)) {
            return;
        }

        ?>
        <div class="gonekit-for-ultimate-410-tag-filter">
            <label class="screen-reader-text" for="gonekit-for-ultimate-410-filter-tag"><?php esc_html_e('Filter by tag', 'gonekit-for-ultimate-410'); ?></label>
            <select name="filter_tag" id="gonekit-for-ultimate-410-filter-tag">
                <option value=""><?php esc_html_e('All Tags', 'gonekit-for-ultimate-410'); ?></option>
                <?php foreach ($tags as $tag) : ?>
                    <option value="<?php echo esc_attr($tag->slug); ?>" <?php selected($selected_tag, $tag->slug); ?>>
                        <?php echo esc_html($tag->name); ?> (<?php echo absint($tag->count); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button"><?php esc_html_e('Filter', 'gonekit-for-ultimate-410'); ?></button>
        </div>
        <?php
    }

    /**
     * Bulk tag form.
     */
    private function bulk_tag_form()
    {
        if (!$this->has_items()) {
            return;
        }

        ?>
        <div class="gonekit-for-ultimate-410-bulk-tags">
            <h3><?php esc_html_e('Add Tags to Selected URLs', 'gonekit-for-ultimate-410'); ?></h3>
            <p><?php esc_html_e('Select URLs above. Separate multiple tags with commas. Only posts with a unique matching path will be tagged.', 'gonekit-for-ultimate-410'); ?></p>
            <form method="post" id="gonekit-for-ultimate-410-bulk-tag-form">
                <label class="screen-reader-text" for="gonekit-for-ultimate-410-tag-name"><?php esc_html_e('Tag name', 'gonekit-for-ultimate-410'); ?></label>
                <input type="text" name="tag_name" id="gonekit-for-ultimate-410-tag-name" placeholder="<?php esc_attr_e('Enter tag name...', 'gonekit-for-ultimate-410'); ?>" required />
                <button type="submit" class="button button-primary"><?php esc_html_e('Add Tags', 'gonekit-for-ultimate-410'); ?></button>
                <span id="gonekit-for-ultimate-410-tag-result" role="status"></span>
            </form>
        </div>
        <?php
    }

    /**
     * Render the search box.
     */
    public function search_box($text = '', $input_id = 'search')
    {
        $search = $this->request_text('s');
        if ($search === '' && !$this->has_items() && !$this->tag_filter_too_broad) {
            return;
        }

        $input_id = $input_id . '-search-input';
        $orderby = sanitize_key($this->request_text('orderby'));
        $order = sanitize_key($this->request_text('order'));

        if ($orderby !== '') {
            echo '<input type="hidden" name="orderby" value="' . esc_attr($orderby) . '" />';
        }
        if ($order !== '') {
            echo '<input type="hidden" name="order" value="' . esc_attr($order) . '" />';
        }
        ?>
        <div class="search-box">
            <label class="screen-reader-text" for="<?php echo esc_attr($input_id); ?>"><?php echo esc_html($text); ?>:</label>
            <input type="search" id="<?php echo esc_attr($input_id); ?>" name="s" value="<?php echo esc_attr($search); ?>" placeholder="<?php esc_attr_e('Search URL...', 'gonekit-for-ultimate-410'); ?>" />
            <?php submit_button($text, '', '', false, array('id' => 'search-submit')); ?>
        </div>
        <?php
    }

    /**
     * Read a text request parameter; anything that is not a string counts as empty.
     * These parameters only filter the list, as in core list tables, so they
     * are read without a nonce.
     */
    private function request_text($key)
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only list filtering.
        if (!isset($_REQUEST[$key]) || !is_string($_REQUEST[$key])) {
            return '';
        }

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only list filtering.
        return sanitize_text_field(wp_unslash($_REQUEST[$key]));
    }

    private function selected_tag()
    {
        return sanitize_title($this->request_text('filter_tag'));
    }

    public function prepare_items()
    {
        global $wpdb;
        $this->_column_headers = [$this->get_columns(), [], []];

        $this->tag_filter_too_broad = false;
        $limit = GONEKIT_FOR_ULTIMATE_410_PAGE_SIZE;
        $offset = ($this->get_pagenum() - 1) * $limit;
        $search = $this->request_text('s');
        $tag = $this->selected_tag();
        $table = $this->custom_table->getTableName();
        // An empty search gives '%%', which matches every rule.
        $like = '%' . $wpdb->esc_like($search) . '%';

        if ($tag !== '') {
            $matches = $this->filter_by_tag($tag, $like);
            $total = count($matches);
            $this->items = array_slice($matches, $offset, $limit);
        } else {
            // The rules live in Ultimate 410's own table and change without
            // any hook that could clear a cache, so they are read directly.
            // phpcs:disable WordPress.DB.DirectDatabaseQuery
            $total = (int) $wpdb->get_var($wpdb->prepare(
                'SELECT COUNT(*) FROM %i WHERE request LIKE %s',
                $table,
                $like
            ));
            $this->items = $wpdb->get_results($wpdb->prepare(
                'SELECT * FROM %i WHERE request LIKE %s ORDER BY id ASC LIMIT %d, %d',
                $table,
                $like,
                $offset,
                $limit
            ));
            // phpcs:enable
        }

        $this->set_pagination_args(['total_items' => $total, 'per_page' => $limit]);
    }

    /**
     * Look up the paths of the posts assigned to the tag through the index.
     * Trashed posts are included. Ambiguous matches are dropped the same way
     * the table and the AJAX handler drop them.
     */
    private function filter_by_tag($slug, $like)
    {
        global $wpdb;
        $tag = get_term_by('slug', $slug, 'post_tag');
        if (!$tag) {
            return [];
        }

        $ids = get_objects_in_term($tag->term_id, 'post_tag');
        if (is_wp_error($ids) || !$ids) {
            return [];
        }

        $tagged = array_fill_keys($ids, true);
        $table = $this->custom_table->getTableName();
        $matches = [];

        foreach (array_chunk($ids, 200) as $batch) {
            _prime_post_caches($batch, false, true);
            $paths = [];
            foreach ($batch as $id) {
                $path = gonekit_for_ultimate_410_post_path(get_post($id));
                if ($path !== false) {
                    $paths[] = $path;
                }
            }
            if (!$paths) {
                continue;
            }

            $placeholders = implode(', ', array_fill(0, count($paths), '%s'));
            // Read directly for the same reason as in prepare_items().
            // $placeholders only holds one %s per path.
            // phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders
            $rules = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM %i WHERE request LIKE %s AND regex = 0 AND request IN ($placeholders)",
                array_merge([$table, $like], $paths)
            ));
            // phpcs:enable
            foreach ($rules as $rule) {
                $matches[$rule->id] = $rule;
            }
            if (count($matches) > self::MAX_TAG_CANDIDATES) {
                $this->tag_filter_too_broad = true;
                return [];
            }
        }

        foreach ($matches as $id => $rule) {
            $post_id = gonekit_for_ultimate_410_get_post_id($rule->request);
            if (!$post_id || !isset($tagged[$post_id])) {
                unset($matches[$id]);
            }
        }
        ksort($matches, SORT_NUMERIC);
        return $matches;
    }

    /**
     * Build the content of the Post ID column.
     */
    public function column_post_id($rule)
    {
        // A regex rule has no single post.
        if ($rule->regex) {
            return '<span class="gonekit-for-ultimate-410-muted">-</span>';
        }

        // Resolve the post ID from the rule path.
        $post_id = gonekit_for_ultimate_410_get_post_id($rule->request);

        if ($post_id) {
            $edit_link = get_edit_post_link($post_id);
            $post_type = '<div class="gonekit-for-ultimate-410-post-type">' . esc_html(get_post_type($post_id)) . '</div>';

            if (!$edit_link) {
                // The current user cannot edit this post: show the ID without a link.
                return sprintf('<strong>#%d</strong>%s', $post_id, $post_type);
            }

            return sprintf(
                '<a href="%s" title="%s" target="_blank" class="gonekit-for-ultimate-410-post-link">
                    <strong>#%d</strong>
                    <span class="dashicons dashicons-edit"></span>
                </a>%s',
                esc_url($edit_link),
                /* translators: %s: Post title. */
                esc_attr(sprintf(__('Edit: %s', 'gonekit-for-ultimate-410'), get_the_title($post_id))),
                $post_id,
                $post_type
            );
        }

        return '<span class="gonekit-for-ultimate-410-muted">' . esc_html__('Not Found', 'gonekit-for-ultimate-410') . '</span>';
    }

    /**
     * Build the content of the Tags column.
     */
    public function column_tags($rule)
    {
        // A regex rule has no single post.
        if ($rule->regex) {
            return '<span class="gonekit-for-ultimate-410-muted">-</span>';
        }

        // Resolve the post ID from the rule path.
        $post_id = gonekit_for_ultimate_410_get_post_id($rule->request);

        if (!$post_id) {
            return '<span class="gonekit-for-ultimate-410-muted">-</span>';
        }

        // Get the post's tags.
        $tags = get_the_tags($post_id);

        if (empty($tags) || is_wp_error($tags)) {
            return '<span class="gonekit-for-ultimate-410-muted">' . esc_html__('No tags', 'gonekit-for-ultimate-410') . '</span>';
        }

        // Render the tags.
        $tag_links = array_map(function($tag) {
            return sprintf(
                '<a href="%s" class="gonekit-for-ultimate-410-tag">%s</a>',
                esc_url(add_query_arg('tag', $tag->slug, admin_url('edit.php'))),
                esc_html($tag->name)
            );
        }, $tags);

        return implode(' ', $tag_links);
    }
}
