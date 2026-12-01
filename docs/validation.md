# 1.0.0 release

Promoted the verified Bricks icon fix to 1.0.0. The production package retains WordPress.org changelog entries from 0.9.0 onward. Plugin Check reported zero findings. All 113 integration assertions passed on isolated WordPress 7.1.5, and PHP and JavaScript syntax, color, archive integrity, and directory description synchronization passed. Installed the exact ZIP on localhost:8889 and verified the native Bricks mark in the editor.

The stable ZIP SHA-256 is `c4d763f700156b9e1d0e2ed080c6a0aafbcc8c41d7f335b6dfe1fa0645af9cbb`. The WordPress.org SVN trunk and 1.0.0 tag are staged and match the package. Publication remains pending because the SVN client could not resolve the repository host (E670008).

# 0.9.12 Bricks action icon

Verified the native Bricks mark on the Open in Builder button in WordPress admin and in the Bricks panel on localhost:8889. The mask is set on the action control because the builder can replace the document root's inline styles. A focused execution check covered successful logo loading and the packaged launch-arrow fallback when the logo is unavailable.

Full Plugin Check passed on the final extracted ZIP. PHP and JavaScript syntax, color and readme checks, and all 113 isolated backend assertions passed. The ZIP was installed locally for the browser check.

# 0.9.11 stable release

Promoted the approved beta.2 to 0.9.11. The runtime files differ only in version labels. The production ZIP passed the full Plugin Check 2.2.0 suite with zero findings, 113 isolated backend assertions on WordPress 7.1.5, PHP and JavaScript syntax, color, description parity, and archive checks. Installed the stable ZIP on localhost:8889 and verified the complete Bricks map with 52 nodes and 85 edges.

Published to WordPress.org as SVN revision 3832329. Steve confirmed the public release. The clean SVN working copy's trunk and tags/0.9.11 match the stable ZIP (SHA-256 `3d7f178f6046635107aa2c6838c443d942e89c27df62b3c3f7860b3e3638efe3`).

# 0.9.11-beta.2 complete Site Map loading

The Site Map loads up to 200 candidate records per content request, still fetches terms concurrently, and assembles one complete graph. An extra ID in the inventory query detects whether another request is needed, including at the exact 200-record boundary. Permission checks still run per request.

Fresh PHP processes against the isolated, already indexed WordPress 7.1.5 snapshot confirmed that beta.2 reduced the 144-record subset from two content requests to one and the full 453-record scan from five to three. Node IDs, connection edges, and term memberships matched beta.1. The fixture is separate from the Legion site, where beta.2 has not been tested.

Plugin Check 2.2.0 reported zero findings on the extracted ZIP. All 113 backend assertions passed on each isolated WordPress version (7.0.1, 7.1.5, and 7.2-RC3). These include a cross-chunk link, full inventory assembly, and the exact boundary without an empty follow-up. PHP and JS syntax, color, description parity, whitespace, and ZIP integrity checks passed. The local Bricks smoke test recovered all 52 graph nodes and 85 edges and verified group isolation and search. The preview has not been published.

# 0.9.11-beta.1 discovery performance

Compared Bricks 0.9.10 with the preview and read Etch commit `c6ddc3e2b880170ad9bfd4b115fbc235531e4eb3` from the local checkout. Bricks continues to resolve singular assignments through its own condition matcher. The site and item maps read the indexed assignments, and the indexer reuses the same candidate list and shared-resource extraction within each request.

Plugin Check 2.2.0 completed all default categories, including runtime checks via its CLI bootstrap, against the final extracted ZIP with zero findings (WordPress 7.1.5, PHP 8.4.27). PHP and JavaScript syntax, GitHub and WordPress.org description parity, ZIP integrity, whitespace, and 128 color-pair checks passed. All 110 backend assertions passed on each isolated database (WordPress 7.0.1, 7.1.5, and 7.2-RC3).

Discovery checks covered zero write operations and an unchanged WordPress post-cache timestamp on a full unchanged rebuild, immediate outgoing and reverse edits, inherited template links, menu edits and status changes, and indexing invalidation for real changes while ignoring revisions, autosaves, and internal styles. The tests also covered the batch limit, time budget, stalled cursor, invalidation during indexing, and permission checks across users on warm caches. In a separate two-process test, a paused lease owner scanned one batch while the overlapping request performed zero scans and writes.

Installed the final ZIP on local Bricks at localhost:8889. The full map loaded 52 nodes and 85 lines. Cmd-click isolated Pages and fitted all 21 visible nodes, and repeating it restored all groups. Search selected Sample Page with 11 lines, selecting Pages showed 30, and neither selection showed unrelated lines. Both button groups used 8 px row and column gaps. The Current Item map also loaded. Windows Ctrl-click was not manually tested.

## Isolated benchmark

Both versions used copies of the same WordPress 7.1.5 SQLite snapshot with Bricks active and an already populated connection index. The dataset added 420 content records, Bricks header and body templates, a nested template, hierarchy, and native menu destinations. The cursor was reset before each rebuild while existing edge metadata was retained. Each REST dispatch ran in a fresh PHP process. Server time and SQL counts cover the REST dispatch after bootstrap, with no HTTP transport or browser rendering time. No live site was benchmarked.

Median of three runs per version. Each cell shows 0.9.10 → 0.9.11-beta.1.

| Operation | Server time | SQL queries | SQL writes | Connection metadata writes | REST requests |
| --- | ---: | ---: | ---: | ---: | ---: |
| Unchanged rebuild and Site Map | 2,104.00 → 308.04 ms | 6,894 → 237 | 2,583 → 18 | 2,553 → 0 | 14 → 7 |
| Warm Site Map | 117.56 → 111.38 ms | 111 → 111 | 0 → 0 | 0 → 0 | 5 → 5 |
| Warm item map | 20.58 → 13.11 ms | 39 → 24 | 6 → 0 | 6 → 0 | 1 → 1 |
| Term inventory | 6.40 → 6.18 ms | 12 → 12 | 0 → 0 | 0 → 0 | 1 → 1 |

The 18 remaining rebuild writes were index version, lock, and cursor bookkeeping. Site results matched by ID and edge endpoints across all repetitions, with 453 nodes, 1,652 connection edges, 109 term memberships, and 2 term nodes. Warm item relationship IDs also matched.

SHA-256 of the installable preview is `8e0bdedbfed9b47a5e00a08b53977a95e0a91afdaaecaae78f95fbd922c27b88`. The preview has not been published.

# 0.9.10 Site Map selection and isolation

Verified on localhost:8889 in Bricks (WordPress 7.2-RC3). Cmd-clicking the Pages filter reduced the map from 52 visible nodes to 21, and repeating the shortcut restored all groups. Modified keyboard selection on the Pages hub also isolated the group. With all groups visible, selecting the Pages hub reduced visible edges from 85 to 30 and selecting Sample Page reduced them to 11. Every remaining edge touched the selection or, for the hub, one of its entries. Windows Ctrl-click still needs a manual browser check.

Confirmed both map control groups use 8 px row and column gaps at a viewport where both groups wrap.

On Nov. 28, 2026, the final production ZIP, including the help note, passed Plugin Check on WordPress 7.1.5. All 84 backend assertions passed, along with PHP and JavaScript syntax, 128 color regression checks, description synchronization, and whitespace checks. Installed the exact ZIP on localhost:8889 and verified the note was visible in Bricks and Cmd-click changed the visible group count from 10 to 1 and back to 10. Inspected the existing Military Send Off item map on the live Legion site in Edge.

The SVN working copy's trunk and tags/0.9.10 match the ZIP contents. Updating the working copy failed with SVN E670008 because the command environment could not resolve plugins.svn.wordpress.org. The public directory still reported 0.9.9. The commit remains pending. Final ZIP SHA-256 is `acdb4a3830a378022a681777287957ba8432f1da5adb2a4b41e2dbab679c7eb1`.

# 0.9.9 WordPress admin workspace layout

The admin stylesheet still targeted the pre-rename body class, leaving the admin panel in the shared fixed-position builder layout. The patch matches the registered admin page, returns the panel to WordPress's content layout, reserves space for the desktop footer, and hides only the plugin's loading placeholder after the panel opens.

Installed the production ZIP in WordPress Studio at localhost:8894. On WordPress 7.1.5, visually verified the Explorer header, sidebar, v0.9.9 badge, admin toolbar and menu, and WordPress version footer. On localhost:8889 (WordPress 7.2-RC3), confirmed the Explorer aligns with both expanded and collapsed admin menus, sits below the toolbar and above the footer, and opens both List and Current item connections inside Bricks. No builder content was saved.

Production-package Plugin Check passed with no findings on WordPress 7.1.5. PHP and JavaScript syntax, color regression, description synchronization, and whitespace checks passed. All 84 integration assertions passed on each local WordPress installation (7.0.1, 7.1.5, and 7.2-RC3).

Published on Nov. 28, 2026, as SVN revision 3832130. The public directory listed version 0.9.9 and linked to the corresponding ZIP. The user completed the SVN commit in macOS Terminal after the command environment failed to resolve the WordPress.org SVN host.

# 0.9.8 Uplink naming correction

See [release-0.9.8.md](release-0.9.8.md). Production-package Plugin Check, syntax, colors, and 84 backend assertions per tested WordPress version passed. Renamed package installed and smoke-tested in admin/Bricks on localhost:8889. [GitHub Validate run 45999639478](https://github.com/stphnwlkr/content-explorer-for-bricks/actions/runs/45999639478) passed syntax and plugin-check on commit 0d88166. WordPress.org accepted the renamed 0.9.8 review upload on Nov. 27, 2026; the reviewer email reply and new slug allocation remain pending.

# GitHub Actions environment correction — Nov. 26, 2026

[Validate run 45852714914](https://github.com/stphnwlkr/content-explorer-for-bricks/actions/runs/45852714914), commit 1335dcb, succeeded in both syntax and plugin-check jobs. The plugin-check log confirms PHP 8.4.28, Plugin Check 2.2.0, successful activation, and no reported findings.

Earlier runs failed before scanning because the action's wp-env container used PHP 8.3.37 while the plugin requires 8.4. The job now sets the documented WP_ENV_PHP_VERSION=8.4 environment variable. setup-php in the separate syntax job cannot select the container's PHP version. All default checks remain enabled. checkout v6 and upload-artifact v7 use Node 24. Plugin runtime files and the submitted 0.9.7 ZIP are unchanged.

# 0.9.7 Blue active map card

See [release-0.9.7.md](release-0.9.7.md) for checks and limits. Installed and user-approved on NCHV. Production-package Plugin Check, syntax, REST permissions, and color regressions passed.

# 0.9.6 Assigned singular template mapping

See [release-0.9.6.md](release-0.9.6.md). 78 backend assertions per WordPress 7.0.1, 7.1.5, and 7.2-RC3 (PHP 8.4 / SQLite), all default Plugin Check categories, PHP/JavaScript syntax, and color regressions passed. Installed exact ZIP on NCHV; verified seven outgoing links, seven children, three assigned templates on About Us, reverse usage on its template, and native Bricks toolbar mapping. WordPress.org accepted the replacement 0.9.6 upload on Nov. 25, 2026; status remains Awaiting Review.

# 0.9.5 Hierarchy and menu connections

See [release-0.9.5.md](release-0.9.5.md). Parent/direct-child groups and assigned navigation menu links passed 62 backend assertions per tested WordPress version, all default production-package Plugin Check categories with no findings, syntax and color regression checks. Exact ZIP installed on localhost:8889; parent/child navigation and reparent restoration verified in WP admin, and map loading verified inside Bricks. No live NCHV update or new WordPress.org upload for this candidate.

# 0.9.4 Map search styling

See [release-0.9.4.md](release-0.9.4.md) for the installed-package checks. PHP/JavaScript syntax, 128 color-pair regressions, 37 REST/permission assertions, and full production-package Plugin Check passed.

# 0.9.3 Native button states

See [release-0.9.3.md](release-0.9.3.md) for native comparison, focus verification, and test results.

# 0.9.2 Dropdown caret spacing

See [release-0.9.2.md](release-0.9.2.md) for installed-package spacing checks and coverage limits.

# 0.9.1 Quick edit correction

See [release-0.9.1.md](release-0.9.1.md) for the reproduced WordPress form-style conflict and installed-package checks.

# Submission verification — 0.9.0

Verified Nov. 25, 2026 without Pressship. See [release-0.9.0.md](release-0.9.0.md) for final metadata, package hash, exact warning dispositions, runtime matrix, smoke tests, and publishing status.

Official readme validation completed in Edge with two optional notes. The production package completed all default Plugin Check categories with no reported findings after caching improvements and narrowly justified annotations. PHP/JavaScript syntax, color regressions, and 47 backend assertions per tested WordPress version (7.0.1, 7.1.5, 7.2-RC3; PHP 8.4 / SQLite) passed. The ZIP was installed and smoke-tested in Bricks on localhost:8889.

The earlier failed Pressship workflow is retained in [pressship-0.9.0.md](pressship-0.9.0.md) as history. No WordPress.org upload, SVN release, or public release tag has occurred. The older preview notes and gates below describe their original point in development; the current status and remaining coverage are in release-0.9.0.md.

# Previous preview — 0.1.0-beta.6

Verified Nov. 25, 2026 on localhost:8889, WordPress 7.2-RC3 and Bricks 2.5-beta. Detailed measurements and limits: [contrast-audit.md](contrast-audit.md).

- Restored the original distinct graph hues after review. Descriptions now use full-strength text; controls have slightly lighter backgrounds and distinct hover/active backgrounds.
- Verified normal, selected, keyboard-focus, primary-action hover, and toggled-off filter states in native dark/light modes and a warm custom palette. The reported selected card and primary hover were reproduced and corrected.
- Light-mode form labels and dialog Save styling were corrected. All six settings sections measured above 4.5:1 for enabled text in dark and light modes.
- Checked graph marker/control contrast in the color tests; revealed graph lines remain opaque and focused graph nodes have a shape outline plus underlined label.
- Restored the native Bricks b preview, explicit pagination/saved-action preview masks, and centered the collapse caret. Confirmed visually.
- Restored and saved original dark mode and empty custom CSS after testing.
- Color regression tests passed, PHP/application JavaScript syntax passed, isolated integration: **37 assertions passed**.
- Full Plugin Check, all five categories, errors/warnings enabled, no exclusions: **0 errors, 16 inherited database warnings**. Remaining release gates below still apply.

# Previous preview — 0.1.0-beta.5

Verified Nov. 25, 2026 on localhost:8889, WordPress 7.2-RC3 and Bricks 2.5-beta.

- Reproduced instant navigation from Sample Page (2) to Main Header (19) leaving the map centered on Sample Page under beta.4.
- Current document resolution now uses Bricks' live loadData.postId before initial configuration. It deliberately ignores template preview content IDs.
- Installed beta.5; repeated the native template Edit action without a page reload. Toolbar map showed Main Header / Current item ID 19, and site graph's current marker was Main Header.
- Navigated back using native Pages; sidebar Current item mapped Sample Page / ID 2. Both navigation directions follow the active document.
- PHP/application JavaScript syntax checks passed; isolated REST integration: **37 assertions passed**.
- Full Plugin Check, all five categories, errors/warnings enabled, no exclusions: **0 errors, 16 inherited database warnings**. Remaining release gates below still apply.

# Previous preview — 0.1.0-beta.4

Verified Nov. 25, 2026 on localhost:8889, WordPress 7.2-RC3 and Bricks 2.5-beta.

- Enlarged zoom symbols to 24px and centered both axes within 36px square buttons. Fit and Reset view keep their existing text size.
- Installed preview ZIP; browser computed styles and screenshot confirmed sizing/alignment. Zoom in changed map scale from 0.688 to 0.860; zoom out remained functional.
- PHP/application JavaScript syntax passed; isolated integration suite: **37 assertions passed**.
- All five Plugin Check categories, errors/warnings enabled, no exclusions: **0 errors, 16 inherited warnings**. Remaining release gates below still apply.

# Previous preview — 0.1.0-beta.3

Verified Nov. 25, 2026 on localhost:8889, WordPress 7.2-RC3 and Bricks 2.5-beta.

- Reproduced native Manage menu opening behind Explorer. Capture listeners now close Explorer before native toolbar actions, without cancelling their events or stealing focus.
- Verified Manage > Page settings and Pages open with Explorer hidden. Enter activation of Manage also closes the site map and exposes its menu.
- Site graph filters now use 8px column and row gaps (previously 16px columns, zero rows). Browser measurement confirmed 34px buttons at row offsets 3, 45, 87, and 129, with 8px separation; screenshot confirmed wrapping.
- Installed the updated preview ZIP on the test site.
- All PHP/application JavaScript syntax checks passed; isolated integration suite: **37 assertions passed**.
- Full Plugin Check, all five categories and both result types, no exclusions: **0 errors, 16 inherited database warnings**. Previous release gates below still apply.

# Previous preview — 0.1.0-beta.2

Verified Nov. 25, 2026 on the requested localhost:8889 site, WordPress 7.2-RC3 and Bricks 2.5-beta.

- Native dark, light, and custom modes tested through Bricks Settings > Builder. Verified matching surface and text colors, accent colors, borders, corner radius, and light/dark select popup scheme.
- Custom test palette used a light warm background, dark green text and accent, and 9px corners. The explorer list and item map followed the native palette.
- Restored the original dark mode and original empty custom CSS after testing; verified both persisted.
- Dropdown caret visibility checked in the content-type, type-order, page-size, and quick-edit Status selectors. Native select appearance is restored; all explorer selectors use that rule, including settings and connection sorting.
- Confirmed list builder-action icons load Bricks' native b.svg from the installed theme; the icon is not copied into this repository. The button's navigation is unchanged.
- Re-ran all five Plugin Check categories, errors and warnings enabled, no custom exclusions: **0 errors, 16 inherited database warnings**.
- PHP and JavaScript syntax checks passed; isolated WordPress integration suite: **37 assertions passed**.
- Theme colors use live CSS variables; no palette snapshots are saved. Explicit explorer button, heading, hierarchy, and status customizations retain precedence. Native select popup scheme uses the resolved native surface, with CSS color support including OKLCH and P3.

# Previous preview — 0.1.0-beta.1

Verified Nov. 25, 2026. No stable release or WordPress.org submission has been made.

## Completed

- Installed and activated on the requested localhost:8889 test site with Bricks 2.5-beta. The site updated from WordPress 7.2-RC2 to 7.2-RC3 during this session; final browser checks used RC3.
- PHP 8.4.27 isolated integration run: **37 assertions passed**. Covers Bricks links, explicit Template element usage, index refresh/removal on metadata changes, formatted titles, page/template lists, creation, quick edit, taxonomy creation, item map data, and denial of reads/writes for anonymous users and subscribers.
- Isolated tests used a separate writable copy of the database, not the running site's data.
- All PHP files and application JavaScript passed syntax checks.
- Full Plugin Check 2.2.0 run with all five categories selected, both errors and warnings enabled, and no custom exclusions: **0 errors, 16 warnings**.
- Browser checks inside Bricks: compass and connections toolbar buttons; opening/closing the workspace; search returning two matching pages; title sorting; quick edit dialog and cancel; current item map for Sample Page; site graph with 31 entries and 11 terms; returning to List with search state retained.
- Visual check: original SVG iconography and workspace styles; 14px interface typography from the baseline's 16px design base; top and right Bricks toolbars remain accessible; CSS Studio canvas handles stay hidden while the workspace is open.
- Installable archive contains one plugin directory, production files and local third-party notices. Git metadata, tests, scripts, and development documentation are excluded.

## Plugin Check warnings requiring review

| Group | Count | Location / reason |
| --- | --- | --- |
| Prepared SQL interpolation | 4 | Connections and relationship keyset scans construct placeholder lists; values are passed through wpdb::prepare |
| Direct database access / no caching | 8 | Fresh keyset index and graph scans in connections.php and relationships.php |
| Meta query performance | 4 | Incoming usage and relationship queries on post metadata |

These warnings were retained rather than hidden with blanket exclusions. Review the need for each query, cache behavior and invalidation, and large-site measurements before directory submission. The GitHub validation workflow runs all Plugin Check categories and can fail on these warnings until they are resolved or narrowly justified.

## Remaining release gates

- Bricks components inventory and usage adapter.
- Condition-based template resolution, with context and exclusions.
- Broader toolbar orientation/version coverage, keyboard focus and screen-reader checks.
- WordPress 7.0 and 7.1 runtime coverage; MySQL and multisite coverage.
- Malformed Bricks data and large-site index stress tests.
- Translation/source-availability and license review for submission.
- Plugin Check warning disposition and final security/accessibility review.

The requested compatibility metadata is WordPress 7.0 minimum, PHP 8.4 minimum, tested up to WordPress 7.2. Metadata does not imply that every version in that range has been tested.
