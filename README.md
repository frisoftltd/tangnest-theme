# Tangnest theme

WordPress theme for the Tangnest STEM Academy site: public pages, header and footer.
A classic PHP theme with `theme.json` and block patterns. No page builder and no build step.

Requires WordPress 6.6 and PHP 7.4.

## Install

1. Download `tangnest-theme.zip` from a release. Do not use GitHub's "Source code" zip.
2. WordPress: Appearance > Themes > Add New > Upload Theme.
3. Activate the theme.

## Set after activation

Menus and the logo belong to each theme, so they are not carried over. Set:

- [ ] **Logo**: Appearance > Customize > Site Identity
- [ ] **Main menu** and **Footer menu**: Appearance > Menus > Manage Locations
- [ ] **Enroll button address**: Appearance > Customize > Header button. The button stays hidden until this is set.
- [ ] **Contact and social pages**: Appearance > Customize > Tangnest
- [ ] **Home page**: see "Make the Home page" in `HANDOFF.md`

Without a logo the site name is shown. Without a menu nothing is shown in its place.

## Updates

Appearance > Tangnest Theme > Check for Updates. See `RELEASE.md`.

## Tests

`php tests/run.php` needs only PHP. The tests use stand-ins, not a real WordPress.

## Public repository

Never put passwords, API keys, payment keys, learner data or exam answers here.
