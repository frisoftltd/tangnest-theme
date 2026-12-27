# Handoff

State: 0.1.0 was released on 2026-12-27, commit 369af25. 0.1.1 follows it and is the first real update test.

## Who controls what

- **This theme**: public pages, header, footer, and later the outside look of Tutor's course list
  and course pages (`assets/css/tutor.css`).
- **Thinking Quest**: learner dashboard and lessons. Never add a `tutor/` folder here, and never style
  pages whose body has `tq-chapter-lesson` or `tq-ws`. The header and footer styles do load there,
  because Tutor can print our header on those pages.

## Elementor Pro replaces the header and footer (not a theme fault)

While Elementor Pro is active on staging, its Theme Builder can show its own header and footer
instead of ours. If the header or footer looks wrong, first check Templates > Theme Builder.
We do not add Elementor support or a workaround, because Elementor will be removed.

## Decisions to keep

- `<header class="site-header">` is the element Tutor looks for.
- The header is not sticky. Thinking Quest fixes its lesson menu just under the admin bar, so a
  sticky header could end up behind it.
- The open phone menu stays in the page flow. Tutor counts a fixed or absolute row in the header as sticky.
- Colours and the font are only in `theme.json` and `tokens.css`. A test checks that they agree.
- Never name a palette slug `text`, `background`, `link` or `border`: WordPress uses the same class names
  itself. In `theme.json` those two colours are `ink` and `mist`; the variables stay `--tn-text` and
  `--tn-background`.
- Inter is in `assets/fonts/` (Latin letters only, SIL Open Font License, `OFL.txt`). WordPress loads it from
  `theme.json`. Nothing comes from Google through this theme.
- `theme.json` has no `styles`, because those would also change plugin pages.
- Tutor returns the current page's address when it has no dashboard page. `inc/Links.php` checks first.
- No comments: there is no `comments.php`.

## Filters for the Robotics plugin

Both get the user ID as second argument.

- `tangnest_theme_dashboard_url`: a full http(s) address. An empty string hides the button. Anything
  else is ignored and the default is used.
- `tangnest_theme_dashboard_label`: plain text.

They run only for signed-in users.

## Next

1. Update staging from 0.1.0 to 0.1.1 with Check for Updates.
2. 0.2.0: header, footer and Home page.
