=== Uplink Content Explorer for Bricks ===
Contributors: stphnwlkr
Donate link: https://buymeacoffee.com/mjdwdceq0j
Tags: content, admin, bricks, search, taxonomy
Requires at least: 7.0
Tested up to: 7.2
Requires PHP: 8.4
Stable tag: 1.0.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Browse, search, edit, and map WordPress content from a workspace for Bricks Builder.

== Description ==

Uplink Content Explorer for Bricks provides searchable content lists, hierarchy, sorting, pagination, quick editing, taxonomy tools, and visual maps of saved links, parent/child hierarchy, and shared resources.

Open Content Explorer in WordPress administration or use the compass and connections icons in the Bricks toolbar. Builder links open another tab to preserve the current document's unsaved work.

The Bricks adapter reads saved element metadata for internal links, literal local URLs, rich text links, assigned WordPress navigation menu items, and Template elements. Assigned singular templates contribute shared usage and inherited saved links. It does not execute dynamic data, loops, shortcodes, or custom code. ACF and Meta Box relationship fields are supported where installed.

Version 0.9.0 adapts Content Explorer for Etch 2.2.2. Bricks components are not included. Singular content, header, and footer template assignments use Bricks condition matching; archive, popup, and password-protection template assignments are not mapped. Bricks Builder is not bundled. This plugin is not affiliated with or endorsed by Bricks.

All assets ship locally. There are no plugin telemetry requests, remote asset services, or external update checks. Production updates are intended for WordPress.org after directory approval.

== Installation ==

1. Upload the ZIP through Plugins > Add Plugin > Upload Plugin.
2. Activate Uplink Content Explorer for Bricks.
3. Open Content Explorer from the WordPress menu.
4. With Bricks active, use the compass and connections icons while editing a document.

== Frequently Asked Questions ==

= Does the plugin require Bricks? =

WordPress administration content tools work without Bricks. Builder shortcuts and saved Bricks element indexing require Bricks Builder.

= Does the map include unsaved or dynamic content? =

No. It reads saved references and literal links without rendering user code. Components stored in Bricks options and archive, popup, password-protection, and visitor-dependent template behavior are outside the current mapping. Singular content, header, and footer assignments use the installed Bricks condition resolver.

= Does it change editor permissions? =

No. Editor preferences control shortcuts only. WordPress and Bricks permissions still apply.

= Where is the source code? =

Source, development history, and issue tracking are available at https://github.com/stphnwlkr/content-explorer-for-bricks. Bundled library versions, licenses, and rebuild instructions are recorded in NOTICE.txt and assets/vendor/webawesome/README.md.

= Is there a warranty? =

The plugin is provided as is, without warranty of any kind. See the included GPL license for the full terms.

== Screenshots ==

1. Search and manage content directly inside the Bricks workspace.
2. Update titles, slugs, status, dates, and parents with Quick edit.
3. Explore the site map with content-type filters, zoom controls, and item details.

== Upgrade Notice ==

= 0.9.9 =
Fix the WordPress admin layout so the toolbar and menu no longer cover Content Explorer.

= 0.9.8 =
Renamed to Uplink Content Explorer for Bricks. When upgrading a pre-directory installation, deactivate the previous plugin before installing this renamed package. Preferences are retained.

= 0.9.7 =
Use blue for the active map item independently of the Bricks button accent.

= 0.9.6 =
Map singular template assignments and their inherited saved links.

= 0.9.5 =
Include hierarchy and assigned navigation menu links in Bricks content connections.

= 0.9.4 =
Fix the nested field appearance in map search.

= 0.9.3 =
Correct button interaction styling to follow the Bricks interface theme.

= 0.9.2 =
Improve dropdown caret spacing throughout Content Explorer.

= 0.9.1 =
Fix Quick edit form field contrast in WordPress administration.

= 0.9.0 =
First WordPress.org submission candidate, including the Bricks workspace, saved-content maps, content management, and native theme integration.

== Changelog ==

= 1.0.0 =
* Restore the Open in Bricks icon in the content list and saved-item actions. Use a launch arrow when the native icon is unavailable.

= 0.9.11 =
* Load up to 200 Site Map entries in one request and assemble a complete graph on larger sites.
* Speed up discovery with incremental connection updates, bulk cache priming, and bounded indexing batches.
* Reuse indexed Bricks assignments and keep revisions and internal records from restarting discovery.

= 0.9.10 =
* Cmd/Ctrl-click a site map group to isolate it. Repeat on the same group to show all groups.
* Selecting a site map entry shows its own connections. Selecting a group shows connections involving its visible members.
* Match the row and column spacing of the site map display toggles to the content-type buttons.

= 0.9.9 =
* Restore the WordPress admin page layout after the directory slug rename. Keep the Explorer navigation, header, and version visible alongside WordPress's menu, toolbar, and desktop footer.

= 0.9.8 =
* Rename the plugin to Uplink Content Explorer for Bricks with the uplink-content-explorer-for-bricks slug and text domain.
* Retain existing preferences and accept settings exports from the previous name.

= 0.9.7 =
* Use Etch blue for the active item map card, with readable full-strength text and a contrast-adjusted blue border.

= 0.9.6 =
* Map assigned Bricks singular content, header, and footer templates using native condition ranking and exclusions.
* Include inherited saved template links in outgoing and incoming connections, with reverse template usage.
* Rebuild assignments after template, visibility, taxonomy, and global settings changes.


= 0.9.5 =
* Show parent and direct child relationships separately from content links in item maps.
* Include page and local custom links from WordPress menus assigned to Bricks Nav Menu elements.
* Refresh menu-derived connections after menu edits and rebuild older connection indexes automatically.

= 0.9.4 =
* Style map search as one native-themed control without a nested input background or focus ring.

= 0.9.3 =
* Match button hover, focus, and active states to the Bricks accent and inverse colors, including WordPress edit links.

= 0.9.2 =
* Inset dropdown carets consistently across lists, settings, Quick edit, and maps, including right-to-left layouts.

= 0.9.1 =
* Keep Quick edit text fields readable when WordPress administration input styles are present.

= 0.9.0 =
* Prepare the first WordPress.org submission candidate.
* Include the tested explorer, map, quick-edit, taxonomy, and settings tools from the development previews.
* Preserve distinct map colors, readable interaction states, native Bricks styling, and active-template mapping.
* Cache bounded map scans with automatic invalidation on post, metadata, and taxonomy changes.

== License and Warranty ==

GPLv3 or later. Provided as is, without warranty of any kind. See LICENSE.txt and NOTICE.txt for retained third-party notices.
