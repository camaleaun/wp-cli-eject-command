# Changelog

All notable changes to `wp eject` are listed here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[Semantic Versioning](https://semver.org/).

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

[1.1.0]: https://github.com/camaleaun/wp-cli-eject-command/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/camaleaun/wp-cli-eject-command/releases/tag/v1.0.0
