# Handoff

State: 0.1.0 (commit 369af25) and 0.1.1 (commit d0e8296) were released on 2026-12-27.
0.2.0 was released on 2026-12-27: header, footer and Home page.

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

## Make the Home page

1. Pages > Add New. Title: "Home".
2. In the page settings choose the template "Tangnest: full width, no title".
3. Open the inserter (+) > Patterns > Tangnest, and insert "Tangnest: Home page". Publish.
4. Settings > Reading > A static page > Homepage: choose this page. Clear the site cache.

The old Elementor page stays as it is. To go back, choose it again in Settings > Reading.

- Every text, price, picture and link is a normal block. To add a program, duplicate a program card.
- All Enroll Now buttons use Appearance > Customize > Header button. Without an address they are hidden.
- WhatsApp links on the page are saved when the pattern is inserted. The Customizer number changes only
  the footer.
- Links in the page hold the full site address. When staging is copied to the live site, replace the
  address in the database, as for every WordPress page.
- Robot challenge: the script reads the distances from the buttons and the answers from the list, in the
  same order. The button block with the class `tn-challenge__goal` is the right distance.

## Pictures

The robot pictures in `assets/images/` were made for Tangnest by ChatGPT. They are illustrations, not
photos of our learners or our lab.

## Contact details

Appearance > Customize > Tangnest. A field that is emptied shows nothing in the footer.

## Theme folder and updates

WordPress stores the logo, menus and Customizer fields under the name of the theme folder. The updater
keeps the folder that is installed. Uploading a zip with another folder name makes a second theme
without those settings.

## Decisions to keep

- `assets/css/sections.css` styles only our own `tn-` classes. A test checks every selector.
- `inc/Blocks.php` adds the phone pictures, the Enroll address and the robot script when a page is shown.
  The saved page holds only normal blocks.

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

1. Staging has 0.1.1 in the folder `tangnest-theme`: install 0.2.0 there with the update button, then
   make the Home page.
2. 0.3.0 and 0.4.0: the other pages, in the same style.
