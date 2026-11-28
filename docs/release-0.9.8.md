# Uplink naming correction — 0.9.8

Prepared Nov. 27, 2026, on release/0.9.8 in response to the WordPress.org naming review. User approved Uplink Content Explorer for Bricks and requested slug uplink-content-explorer-for-bricks.

Updated plugin/readme display names, PHP/JS text domains, primary filename, package folder, enqueue handles, admin page slug, export identity, and CI packaging paths. Public GitHub repository URL remains unchanged. Existing option keys, REST namespace, and browser preferences remain. Both server and client import validators accept old/new settings export identifiers; exports read the version from the renamed main file.

Validation: all default production-package Plugin Check 2.2.0 categories passed with no findings. PHP and application JS syntax, color regressions, Description synchronization, and whitespace checks passed. WordPress 7.0.1, 7.1.5, and 7.2-RC3 / PHP 8.4 / SQLite each passed 37 REST/permission, 15 hierarchy/menu, 16 template-mapping, 10 graph/cache, and 6 new rename/settings assertions: 84 per version.

Installed exact ZIP on localhost:8889 after deactivating old-name 0.9.5. Activation succeeded; renamed admin URL loaded content list. Native Bricks toolbar opened the Sample Page map with correct ID 2 and existing connections. No builder save/publish. GitHub Validate also passed both syntax and plugin-check jobs on commit 0d88166. MySQL, multisite, and broader Bricks versions remain additional coverage.

Existing pre-directory installs must deactivate the old copy before installing/activating the renamed package. Preferences are retained. Do not activate both copies.

ZIP: uplink-content-explorer-for-bricks-0.9.8.zip.
SHA-256: 8f03312099197bb988140966354ca30ce6f93d62e0db831f7ed17b32c8c41d57.

Uploaded through authenticated Edge on Nov. 27, 2026. WordPress.org confirmed “New version of Uplink Content Explorer for Bricks uploaded for review” and listed the renamed ZIP / Version 0.9.8 as the latest upload. Status: Being Reviewed, waiting on action from the submitter. Assigned slug remains content-explorer-for-bricks. The user must reply to the existing review email explicitly requesting uplink-content-explorer-for-bricks; that email has not been sent.

[GitHub Validate run 45999639478](https://github.com/stphnwlkr/content-explorer-for-bricks/actions/runs/45999639478) passed syntax (job 140507691240) and plugin-check (job 140507691513) for commit 0d88166. No SVN commit or public stable release.

## Directory approval — Nov. 28, 2026

The user supplied the WordPress.org approval email confirming Uplink Content Explorer for Bricks and the uplink-content-explorer-for-bricks SVN/public URLs. The email says commit access may take one hour. This supersedes the prior pending-name/slug status.

Prepared the unchanged, validated 0.9.8 ZIP as trunk and tags/0.9.8, with the three existing directory screenshots in assets, under ../work/wporg-first-release-0.9.8. SHA-256 manifest is adjacent. Homebrew SVN is installed at /opt/homebrew/bin/svn, but its repository listing failed before authentication with E670008 (hostname resolution), so commit access has not been verified and no SVN commit/public release has occurred. Web retrieval also could not access either approved URL. Do not describe the plugin as publicly downloadable until the initial SVN commit and directory download are verified.
