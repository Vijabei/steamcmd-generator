# Open work

Last reviewed 2026-12-23, when the work for Workshop Manager 1.4 started.

## Workshop Manager 1.4 (release on 2026-12-25)

The app's state is on the `beta` branch of SteamWorkshopManager:
`docs/release-notes/v1.3.1-beta.*.md` for what changed since 1.3,
`docs/TODO.md` for what is still open. No 1.4.0 release notes there yet.

**Order on release day.** The number follows GitHub by itself, the texts do
not. Once 1.4.0 is the latest release, the site says "1.4 is out" within an
hour - with the 1.3 texts under it (reproduced locally). Merging first is
wrong too: a push to `main` goes live at once and would describe 1.4 while the
download is still 1.3. So: have the texts ready, publish the app release, then
merge right away.

The teaser for 1.4 (`teaser` in `release.php`) stands in for the banner and gives
way to it by itself once 1.4 is the latest release. Keep it until then; remove
its block, `css/components/festive.css` and the two images afterwards.

**The texts are drafted, on the session branch only (2026-12-23). Do not merge
before 1.4.0 is released.** Written against the app's `beta` branch at beta.15.

Before the merge:

- [ ] Compare the texts with the final 1.4.0; tests of the app are still
      running. They rely on: the mode switch and what an archive holds, the
      automatic check with adding by one click, the choice above 20 mods, the
      choice of linked collections, the repaired cleanup, and the start in
      archive mode for people who used the 1.3 options (the last one is on the
      app's "not yet tested" list). Pause lengths are left out on purpose.
- [ ] New screenshot, `includes/images/Workshop_Mod_Manager.png`. Needs Windows.

Merge with a merge commit (`--no-ff`): the sitemap dates the pages by the day
they reached `main`, a fast-forward would keep the day they were drafted.

After the merge:

- [ ] `https://softknight.de/sitemap.xml` shows the new dates. It is built by the
      deployment (`.github/scripts/build-sitemap.sh`), no upload by hand.

To clarify - the browser script, same pattern as the bug fixed in the app with
beta.13. Vijabei remembers it setting 30 by itself; the code, live and here, does
not. Check on Steam with "Per page: 10" before changing anything:

- [ ] `downloads/collection-downloader.user.js` counts pages for 30 entries but
      fetches them with the size chosen on Steam. Against a copy of a 183-item
      list it collects 70 at 10 per page, 140 at 20, 183 at 30. Fix: fetch every
      page with `numperpage=30`, as the app does; raise `@version` and the
      number on `pages/download-tools.php`.

## Design, in a session of its own

- **More green.** The accent is used sparingly today. The view here is that a
  strong green carried through consistently is a distinctive choice few sites
  make any more, and that the dark theme already shows it works.
- **The guide's structure.** It is a carousel: five cards side by side, numbered
  buttons, one on screen at a time. The idea on the table is turning it into one
  continuous page with a table of contents and anchors.

  For a guide that is arguably the better shape - findable with Ctrl+F,
  printable, deep-linkable, better for search engines, and more natural on a
  phone. The anchors already exist. The reservation is equally real: endless
  scrolling reads as an attention-grabbing pattern. The difference is whether
  the reader can see how long the thing is, which a table of contents that
  travels with the page provides.

  Not decided. The display bug that prompted the discussion is fixed either way.

## After the SignPath certificate is issued

The wording is fixed by their terms and must appear on the **homepage** and the
**download page**, under a heading "Code signing policy":

> Free code signing provided by SignPath.io, certificate by SignPath Foundation

Put it in `includes/content/release.php` so it renders everywhere from one
place. Not before the certificate exists - saying it earlier would be untrue.

## Smaller things

- **The download page is too wide on a phone.** At 375 pixels the Tampermonkey
  card makes the page 621 wide, so it scrolls sideways. Seen 2026-12-23.
- **Links to `guide.php#tampermonkey` lead nowhere in particular.** The guide has
  no such anchor, so it opens on the first card. Linked from the download page.
- **The README is behind.** It describes deployment from a `staging` branch and
  a `feedback/` directory; the site deploys from `main` and feedback runs
  through GitHub issues.
- **`llms.txt` stays manual.** It is a static text file and cannot include PHP,
  so it does not follow `content/release.php` like the rest. Either leave it, or
  serve it through PHP with a rewrite - which would mean introducing a root
  `.htaccess`, and there is none today.
- **`setup-check.php` is deliberately not deployed.** It reports the PHP
  version, the available extensions and directory permissions, which is useful
  while installing and needless exposure afterwards. It stays in the repository
  for anyone installing from source; upload it by hand if the server ever needs
  diagnosing.

---

# Verified

## The guide showed only its first card (2026-12-23)

Since the height change of 2026-08-20 cards 2 to 5 were blank on the live site,
also behind "Learn More" on the front page: the slider had `overflow: hidden`
and, being moved sideways as a whole, clipped away everything but the first
card. Only the container clips now. Checked by what is painted under the
numbered buttons, at 1200 and 375 pixels, by click and by link: all five cards
show, heights match; the same check finds cards 2 to 5 blank on the old site.
Measuring positions and heights, as in August, does not notice this.

## The 1.4 teaser and docs/ (2026-12-23)

Live since 2026-12-23: all five pages show the teaser, the stylesheet and both
images load. That it gives way to the banner once 1.4 is out was checked
locally with a faked version. `docs/TODO.md` answers 403 on the live site; the
old copy still lies on the server, unreachable, and can be deleted by hand.

## Deployment (2026-08-20)

The site deploys itself: a push to `main` reaches Hetzner over FTPS in about
forty seconds. The second run took 4.5 seconds because only differences move.

Worth knowing about the deploy action:

- **Excluding a file does not delete it from the server.** Excluded files are
  invisible to it. Same for anything that predates the first sync - the first
  publish reported `Server Files: 0` and deleted nothing, so six obsolete files
  had to be removed by hand. They are gone now (checked: all return 404).
- The dry run (`workflow_dispatch`, default on) reports every upload and delete
  without touching the server. Worth running after any change to the exclude
  list.
- Deployment-specific files are protected by exclusion and stay untouched:
  `config.php`, `robots.txt`, the search console file, and the
  contents of `logs/` and `cache/`.

## The version lookup (2026-08-20)

`content/loader.php` reads the current app version from the GitHub releases API
and caches it for an hour, with the value in `content/release.php` as the
fallback. Eight checks cover it: tag parsing including rejecting pre-releases,
the fallback paths when the lookup is disabled or the repository is unknown, the
negative cache that keeps an unreachable API from slowing every page, and a
numeric comparison so 1.10 counts as newer than 1.9.

One thing this got wrong at first and now handles: after releasing 1.3 the site
went on announcing 1.2, because the cached lookup was still inside its hour. A
higher version in `content/release.php` now invalidates the cache regardless of
its age - editing that file is how a release is announced here.

Also worth recording: the first version of this looked like it worked, but only
because the hardcoded fallback happened to hold the same number as the API would
have returned. It was proven properly by setting the fallback to a deliberately
wrong value and watching the real lookup win.

## The guide's card heights (2026-08-20)

The cards sit in a flex row, so the row was always as tall as the tallest of
them: 671 pixels of empty space below the opening card, more than 1900 below the
short support card. The height now follows the card on screen - measured across
all five, it matches exactly, and the page length varies between 1201 and 3631
pixels instead of a constant 3664. Deep links such as `#mod-manager-details`
size correctly too.

Not a bug, though it looked like one: the neighbouring card does **not** show
past the container edge. An earlier measurement suggested 80 pixels of it did,
but that compared against the viewport rather than the clipping edge. Testing
what is actually painted there returns page background, not a card.
