[🇹🇷 Türkçe (Turkish)](README-tr.md) | [🇬🇧 English](README.md)

# GoneKit: URL Tools for Ultimate 410

A WordPress plugin that extends the URL table of [Ultimate 410](https://wordpress.org/plugins/ultimate-410/) with a Post ID column, post tags, a tag filter, URL search and bulk tagging.

## 🚀 Features

* **Post ID Column:** Shows the ID and post type of the post behind each 410 rule, with a link to the edit screen. Posts in the trash are found too.
* **Tags Column:** Lists the tags of that post; each tag links to the post list filtered by it.
* **Tag Filter:** Shows only the rules whose post has the selected tag.
* **URL Search:** Filters the table by any part of the rule URL.
* **Bulk Tagging:** Select rules, type one or more tag names and add them to all matching posts in one step.
* **No Stored Data:** The addon keeps no options and no database tables.

## ⚙️ Installation

1. Install and activate [Ultimate 410](https://wordpress.org/plugins/ultimate-410/).
2. Upload the folder to `/wp-content/plugins/` as `gonekit-for-ultimate-410`.
3. Activate the plugin through the **Plugins** menu in WordPress.
4. Go to **Settings > Ultimate 410** to see the new columns, the filter and the bulk tag form.

## 🔧 How It Works

The addon compares each rule’s full path with the post permalink, including the original path of a trashed post. A matching slug in a different directory is insufficient. If the path has no unique match, the table shows no post ID and bulk tagging skips the rule. Regex rules are never matched to a post.

Use the search box at the top of the table to filter rules by any part of the URL (e.g., `music/leona`), and the tag dropdown to show only the rules of posts with that tag.

To tag posts in bulk, tick the rules, enter tag names separated by commas in **Add Tags to Selected URLs** and submit. Only posts that support tags and that you may edit are changed.

Ultimate 410 has no hook for replacing its table, so the addon swaps the table class on the settings screen. If a future Ultimate 410 version changes that part, the addon shows a warning on the settings page and leaves the original table in place.

## 📁 File Structure

```
gonekit-for-ultimate-410/
├── gonekit-for-ultimate-410.php    # Main plugin file: bootstrap, AJAX handler
├── includes/
│   ├── post-matching.php           # Rule and post matching
│   └── class-url-table-addon.php   # Extended UrlTable class
├── assets/
│   ├── css/admin.css               # Table and form styles
│   └── js/admin.js                 # Bulk tagging
├── readme.txt                      # WordPress.org readme
└── LICENSE
```

## 🛠️ Requirements

- WordPress 6.5 or higher
- PHP 7.4 or higher
- Ultimate 410 installed and activated (tested with 1.2.0)

## ℹ️ About Ultimate 410

This plugin is an add-on for [Ultimate 410](https://wordpress.org/plugins/ultimate-410/) by tiny web. It is an independent project, not affiliated with or endorsed by its authors.

## 🤝 Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change!

---
Built by [Özlem Çimen](https://www.linkedin.com/in/ozlemcimen/) — 
Enterprise WordPress consulting at [Wolinka](https://wolinka.com.tr)
