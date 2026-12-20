=== Addon for Ultimate 410 ===
Contributors:      wolinka
Tags:              410, gone, deleted content, post tags, ultimate-410
Requires at least: 6.5
Tested up to:      7.2
Requires PHP:      7.4
Stable tag:        1.0.0
License:           GPLv2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

Adds a Post ID column, post tags, a tag filter, URL search and bulk tagging to the URL table of the Ultimate 410 plugin.

== Description ==

Addon for Ultimate 410 extends the URL table on the settings page of the
[Ultimate 410](https://wordpress.org/plugins/ultimate-410/) plugin. For every 410
rule it shows which post the URL belonged to, so you can see what was removed,
open it, and group the removed posts with tags.

* **Post ID column.** Shows the ID and post type of the post behind each rule,
  with a link to the edit screen. Posts in the trash are found too.
* **Tags column.** Lists the tags of that post. Each tag links to the post list
  filtered by it.
* **Tag filter.** Shows only the rules whose post has the tag you pick.
* **URL search.** Filters the table by any part of the rule URL.
* **Bulk tagging.** Select rules with the checkboxes, type one or more tag names
  and add them to all matching posts in one step.

= How a rule is matched to a post =

The addon compares the full path of the rule with the path of the post's
permalink. A post with the same slug under a different parent or permalink
structure does not count. Posts, pages and public custom post types are checked,
whether they are published, private, pending, draft or in the trash. If no post,
or more than one post, has that exact path, the table shows no ID and bulk tagging
skips the rule. Regex rules are never matched to a post.

= Requirements =

This plugin is an add-on. It needs the free
[Ultimate 410](https://wordpress.org/plugins/ultimate-410/) plugin by tiny web to
be installed and active, and does nothing without it. It was tested with
Ultimate 410 version 1.2.0.

Addon for Ultimate 410 is an independent plugin. It is not affiliated with,
endorsed by or sponsored by the authors of Ultimate 410.

== Installation ==

1. Install and activate Ultimate 410.
2. Install the plugin: Plugins > Add New, search for "Addon for Ultimate 410",
   then activate it.
3. Go to Settings > Ultimate 410. The URL table now has the new columns, the tag
   filter, the search box and the "Add Tags to Selected URLs" form.

There are no settings.

== Frequently Asked Questions ==

= Does it work without Ultimate 410? =

No. It only extends the URL table of Ultimate 410. WordPress asks you to install
and activate Ultimate 410 first, and without it the addon loads nothing.

= Why does a rule show "Not Found"? =

No single post has exactly that path. Common reasons: the post was deleted
permanently, the URL never belonged to a post (a category, an attachment or a
file), two posts share the path (for example one in the trash and a newer one), or
the rule differs from the permalink in letter case or in its trailing slash.

= Why do regex rules show a dash? =

A regex rule can match many URLs, so it has no single post.

= Which posts does bulk tagging change? =

Only posts that are matched to a selected rule, whose post type supports tags, and
that you are allowed to edit. The tags are added to the tags the post already has.
Separate several tags with commas. The result message says how many posts were
tagged and how many rules were skipped.

= Who can use it? =

Users who can open the Ultimate 410 settings page, that is users with the
manage_options capability (Administrators).

= The table looks like the original one and I see a warning. Why? =

The addon could not extend the table of the installed Ultimate 410 version. This
can happen after an Ultimate 410 update. Ultimate 410 itself keeps working; please
report it in the support forum with your Ultimate 410 version.

= The tag filter asks me to narrow the results. Why? =

When more than 2000 rules have to be checked for one tag, the addon stops instead
of showing a partial list. Type part of the URL in the search box to narrow it.

= What does it store, and what happens when I delete it? =

Nothing of its own: no options and no database tables. The tags you add are normal
WordPress tags on your posts and stay after the plugin is deleted.

== Screenshots ==

1. The Post ID and Tags columns show which posts match each 410 rule and how they are tagged.
2. Filter by the Events tag and search for "workshop" to find two matching URLs.
3. Select both URLs and enter two comma-separated tags to add them to both posts.

== Changelog ==

= 1.0.0 =
* Initial release: Post ID and Tags columns, tag filter, URL search and bulk
  tagging for the Ultimate 410 URL table.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
