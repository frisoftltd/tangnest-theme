# Releasing the Tangnest theme

Sites read the latest **full** release of `frisoftltd/tangnest-theme` and use only the
`tangnest-theme.zip` attached to it.

## Steps

1. Raise the version in **both** places: `Version:` in `style.css` and `TNT_VERSION` in `functions.php`.
2. Run `php tests/run.php`, then commit and push to `main`.
3. Publish a full GitHub release tagged `vX.Y.Z`. Not a draft and not a pre-release:

   ```
   gh release create vX.Y.Z --title "vX.Y.Z" --notes "What changed." --latest
   ```

   The notes are shown in WordPress.
4. Wait for the workflow (`gh run watch`) and check that the zip is attached (`gh release view vX.Y.Z`).
5. On the site: Appearance > Tangnest Theme > Check for Updates, then update from Dashboard > Updates.

## Good to know

- The updater runs **only while this theme is active**. Update an inactive copy by uploading the zip.
- A good answer is kept for 6 hours. After a problem, including a missing zip, GitHub is not asked
  again for 15 minutes. **Check for Updates** always skips both.
- An update replaces the whole theme folder. Never edit theme files on the server.

## Common failures

| Problem | Cause | Fix |
|---|---|---|
| No update offered | The release is a draft or pre-release, has no `tangnest-theme.zip`, or its version is not higher. | Publish a full release, wait for the workflow, then Check for Updates. "Last problem" on the theme page gives the reason. |
| No update offered, no error | The theme is not active, or it is 0.1.x in a folder not named `tangnest-theme`. | Activate it. For 0.1.x in another folder, install 0.2.0 or later once by zip. |
| Workflow fails on the version check | The tag, `style.css` and `TNT_VERSION` differ. | Correct the files, push, then delete the release and its tag and publish again. |
| Same update offered again | The new zip still has the old `Version:` in `style.css`, or the files could not be replaced. | Compare the version on the server with the release. Release a corrected, higher version, or check file permissions. |
| Theme appears twice | GitHub's "Source code" zip was uploaded, so there is a second folder such as `tangnest-theme-main`. | Activate the copy in `tangnest-theme`, then delete the other one. |
| GitHub 404 | There is no full release yet, or the repository was renamed or made private. | Publish a full release, or check `TNT_GITHUB_REPO` and that the repository is public. |

Problems are written to the PHP error log, starting with `[Tangnest Theme]`.

## History

| Version | Date | Notes |
|---|---|---|
| 0.2.0 | 2026-12-27 | Navy header and footer, contact and social fields, Home page patterns, full-width template. The updater works from any theme folder. |
| 0.1.1 | 2026-12-27 | Inter font included, two colour slugs renamed, space around Tutor pages, footer fixes. First update test. |
| 0.1.0 | 2026-12-27 | Structure, header, footer, colours and updater. Commit 369af25. |
