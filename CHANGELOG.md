# Changelog

All notable changes to `wp eject` are listed here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[Semantic Versioning](https://semver.org/).

## [1.2.1] - 2026-12-02

### Added

- `--mu-plugin-folders=<loader>:<folder>[|<folder>…],…` says which loader in
  `wp-content/mu-plugins` loads each folder (the loader with or without
  `.php`). A loader with a version and its folders are one external package:
  the zip and the tag hold the file and the folders at the root. A loader
  kept with `--keep-mu-plugins` keeps its folders, and so does a loader
  without a version.
- `vendor publish` takes a loader with its folders:
  `wp-content/mu-plugins/acme.php:acme|acme-lib`.

### Changed

- Every folder in `wp-content/mu-plugins` (except Studio's) must be given to
  its loader with `--mu-plugin-folders`: otherwise eject stops before writing
  anything, listing the folders and suggesting the option. A loader is no
  longer packed without its folders.
- `--keep-mu-plugins` takes loaders only, with or without `.php`; naming a
  folder is an error that points to `--mu-plugin-folders`.

### Fixed

- `restore` (and `build --build-dir=.`) also removes `vendor/` and its
  `plugins`, `themes` and `mu-plugins` folders when they are empty but were
  already there (e.g. left by an earlier restore).

## [1.2.0] - 2026-12-02

### Added

- Single-file mu-plugins with a `Plugin Name` and a `Version` header are
  external packages, like the plugins not in the wordpress.org directory: zipped
  as `vendor/mu-plugins/<slug>-<version>.zip` (the file alone at the zip root),
  published on the branch `vendor/mu-plugin/<slug>` with a tag per version, and
  unzipped into `wp-content/mu-plugins` by the blueprint. `--keep-mu-plugins`
  keeps them in the repository. mu-plugin folders, files without a version and
  Studio's files stay in the repository as before (1.2.1 relates folders to
  their loader). Only a new eject classifies
  them: `--update-deploy` does not verify anything.
- `vendor publish` also takes a mu-plugin file, and `vendor fetch`/`list`
  handle `mu-plugins/`.
- `restore` keeps a zip made from a tag in WP-CLI's cache
  (`~/.wp-cli/cache/eject-vendor/`, per remote) and reuses it.

### Changed

- When `restore` (or `build --build-dir=.`) ends, also on failure, it removes
  what it fetched for the build: the zips it wrote in `vendor/`, the folders it
  created there when left empty, and the `vendor/*` tags it fetched. Zips, tags
  and branches that were already there stay.

### Fixed

- `build`, `restore` and the deploy no longer bring the default plugins and
  themes of the WordPress zip (akismet, hello-dolly, twenty*): only what
  `blueprint.json` installs or writes stays, plus the repository's own code.

Existing repositories get the new `restore` and `build` by running
`wp eject --update-deploy --git-provider=<provider>` with this version.

## [1.1.1] - 2026-12-02

### Changed

- Package metadata: author in `composer.json`.

## [1.1.0] - 2026-12-02

### Fixed

- A site language without a WordPress translation (e.g. `WPLANG` set to `en`)
  no longer goes into the blueprint as a `setSiteLanguage` step, which made
  `build`, `restore` and the CI fail with "Failed to get en translation package".
  The language is checked against the wordpress.org translations API (cached);
  one without a translation is treated as `en_US`, with a warning. Without
  network, exactly `en` becomes `en_US` and any other language is kept.
- `wp eject --update-deploy` removes such a `setSiteLanguage` step from the
  `blueprint.json` of a repository ejected before.
- A bundle written into an existing repository no longer overwrites the
  project's deploy ignore file.
- A plugin version released on wordpress.org without its SVN tag (built from
  trunk: it has checksums, but `<slug>.<version>.zip` returns 404) no longer
  goes into the blueprint as a download that fails the build with
  "Could not download". The versioned zip is checked first (HEAD); when it is
  not downloadable the plugin is packed as external (vendor zip, orphan
  branch with a tag per version), its files still compared with the
  wordpress.org checksums. A network failure on that check leaves the plugin
  unverified instead of misclassifying it.

### Changed

- Compatible with WP-CLI 3.0 (tested with 3.0.0 and 3.0.1) and still with
  2.11+. With WP-CLI 3, a network request is retried once on a transient
  error, not twice, so an offline run fails sooner.

- The files wp eject writes (`blueprint.json`, repository and pipeline files,
  zips of external packages) are listed in their own **Created** table, apart
  from the **Not ejected** table. In `--format=json` they move from
  `not_ejected` to a new `created` key: scripts reading them from
  `not_ejected` must read `created`.
- `deploy/deployignore` is now `deploy/.deployignore`.
  `wp eject --update-deploy` renames it and keeps its content; the new
  `deploy/deploy.php` still reads the old name until then.

## [1.0.0] - 2026-11-12

First release.

- Verify core, plugins and themes against wordpress.org checksums.
- Write a Playground blueprint that rebuilds the site's code.
- Keep external packages on orphan branches, one tag per version.
- Generate build, deploy and restore commands, plus a CI file for GitHub,
  GitLab or Bitbucket.
- Deploy over SSH with rsync or a tarball, maintenance mode and backups.
- Ship an AI skill (`skills/wp-eject`) and Behat tests.

[1.2.1]: https://github.com/camaleaun/wp-cli-eject-command/compare/v1.2.0...v1.2.1
[1.2.0]: https://github.com/camaleaun/wp-cli-eject-command/compare/v1.1.1...v1.2.0
[1.1.1]: https://github.com/camaleaun/wp-cli-eject-command/compare/v1.1.0...v1.1.1
[1.1.0]: https://github.com/camaleaun/wp-cli-eject-command/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/camaleaun/wp-cli-eject-command/releases/tag/v1.0.0
