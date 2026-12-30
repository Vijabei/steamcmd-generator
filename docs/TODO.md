# Open work

Last reviewed 2026-12-30.

## Releasing

The number follows GitHub by itself, the texts do not. Have them ready on a
branch, publish the app release, then merge at once with `--no-ff`: the sitemap
dates the pages by the day they reached `main`. A teaser beforehand is built in
(`teaser` in `release.php`). The Christmas dress goes by date (`festive_until`,
now 2027-01-06) and ends by itself.

## Browser script

**1.6.0 live since 2026-12-26** (merged from `fix/profile-lists`; deploy
checked: the live script says 1.6.0, the download page names author lists, and
the live `generate.php` resolved a list of two mods from two games with no app
id sent). The
script follows the same rules as the Workshop Manager now - written down in
[steam-list-pages.md](steam-list-pages.md):

- Author pages and favourites work (it found nothing there and said nothing -
  reported for the author in the app's issue #13); every page is fetched with
  `numperpage=30` (it collected 90 of 287 on an author page, 9 per page, and
  70 of 183 subscriptions at 10 per page); a refused page and "nothing found"
  show a message beside the button; from 500 mods it asks first; a second
  click cancels.
- `generate.php` asks Steam for each listed mod's game, as for collections, so
  an author's list across several games gives correct commands; the script
  needs no game filter any more. Older scripts keep working (their app id
  only fills in).
- Checked 2026-12-25 in Chromium on the live pages, against `generate.php` run
  locally: 287 of 287 (four games), 283 of 283 with `appid=4000`, the empty
  game with a message, the favourites question declined and a cancel.
  Confirmed by Vijabei on 2026-12-26 in his own browser with Tampermonkey:
  the author list from #13 gives its commands. Still open: a real
  subscription list signed in.
- The app's daily check (`workshop-canary.yml`, job "lists") reads the author
  list with this script from `main`: run by hand on the app's `beta` after the
  deploy, 283 of 283 for both collectors. It runs daily once the app's 1.4.1
  is on its `main` (planned for the new year).

## Generator: several links and the Steam account (2026-12-30)

On `develop` since 2026-12-30, not on `main`, not live: Vijabei tests it at home
first. `develop` had stood still since January 2025 and was brought up to
`main`; its one CSS change of its own was outdated and is not in the files any
more. What was checked is under "Verified". Still open:

- [ ] A real download with an account that owns the game: the script asks for
      the password, then the Steam Guard code, then loads an Arma 3 or DayZ mod.
      Only possible with a real account, so by Vijabei.
- `force_install_dir ./` is refused when the script runs in SteamCMD's own
  folder ("Please set the game install path to something other than the Steam
  install folder"), but the downloads work. On Linux the mod lands in
  `~/Steam/steamapps/workshop/content` (tried 2026-12-30), on Windows in
  SteamCMD's folder, where the Workshop Manager picks it up with the same line.
  The FAQ says so now. The line stays: the app writes the same one.
- **Browser script 1.6.1** goes out with it: on a collection it now names mods
  that were skipped, as it did for lists, and shows errors beside the button -
  before, a collection that failed gave no message at all.

## Ideas for the generator, not decided

Noted 2026-12-30 after a look at a similar public tool. Only the ideas: write
code, texts and game facts ourselves, from our own code and the official
documentation, and take nothing over from there.

- **A script that starts by itself** (`.bat` for Windows, `.sh` for Linux):
  fetches SteamCMD from Valve if it is missing, downloads, tries failed mods
  again and names the ones still missing. Most useful on Linux, where the
  Workshop Manager does not run. The plain command list stays, the Workshop
  Manager imports it. To settle first: Windows warns about downloaded scripts,
  and the aim is that people can work safely without downloading anything.
- **Notes per game:** where the mods go and what belongs in the server's
  configuration, shown for the games found in the list. Start with three to
  five games, each with its official source and the date it was checked. Costs
  upkeep.
  **Not on its own:** the app's `beta` collects ideas per game in
  `docs/ideas/per-game-features.md` (layouts as shared data, B5; lines for a
  server's configuration, D3; games that need the account, A4). One set of game
  facts for both, so settle its format there first.

## From the access log of 18 to 25 December

- [ ] Four requests ended in a 500 (2026-12-18 19:35, 12-19 21:29, 12-20 11:23
      twice, the last two from the browser script). Not the maintenance at
      Hetzner: that ran between 0:00 and 0:45. The cause is only in the error log.

Decided by Vijabei on 2026-12-25: no imprint, the site is a private offer. The FAQ
text on data stays as it is; the host's access log is deleted step by step.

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

The application was declined for now, the project is not well enough known yet
(2026-12-24). Until then the download page and the FAQ explain the Windows
message, and the download page asks for a star on GitHub - there only, once.
Take both out when the app is signed.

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

## Generator: several links and the Steam account (2026-12-30)

Run locally against the live Steam API, not deployed yet.

- Five single links (nested collections of 265, 390 and 1330 mods, a small one,
  a single mod) give the same commands in the same order as before.
- Links, plain ids and collections mixed; duplicates and overlapping collections
  once; wrong entries skipped and named; foreign hosts, more than 100 entries,
  arrays and broken text refused with a message. `modIds` still works.
- In Chromium: the account name appears in the script and in the downloaded
  file, can be changed or removed afterwards, an e-mail address is refused, and
  the name was in none of the requests to the site. No sideways scrolling at
  375 pixels.
- The real browser script 1.6.0 (unchanged) on live Steam pages, its requests
  sent to the old and the new `generate.php`: an author list of 283 mods and a
  collection give the same script. A collection address with more than the id
  (`&searchtext=...`, as after a search on Steam) was refused before and works now.
- Browser script 1.6.1 in Chromium on a live collection page, with the answers of
  `generate.php` replaced: the warning is in the window, an error and an
  unreachable site are named beside the button, a normal answer shows neither.
- Workshop Manager, read against its `beta` of 2026-12-26 (0a12b54): it does not
  call this site. Its import reads only the `workshop_download_item` lines, so
  scripts with an account name import as before and the app uses its own
  account setting. The rule for account names is the same in both.
- SteamCMD on Linux, with an invented account name: with
  `@NoPromptForPassword 0` a script run by `+runscript` does ask for the password.

## The guide's old address (2026-12-25)

`/pages/setup-guide.php` redirects to `guide.php` and is left out of the sitemap.
Published 2026-12-25.

## HTTPS redirect and input checks (2026-12-25)

Live and checked there, before that on a local Apache with a certificate. Pages and the browser
script redirect from HTTP to HTTPS, path and query kept; `localhost` and foreign
host names are not redirected. It sits in `includes/https.php` and
`downloads/.htaccess`, not in a root `.htaccess`: the deployment would overwrite
one that lives on the server. Stylesheets and images still answer over HTTP.

`generate.php` answers arrays in place of text with an error message instead of a
500, and the click counter logs only the values the site and the script send;
anything else gets a 400 and no log line.

## The site for 1.4.0 (2026-12-25)

Live and checked there: all five pages at 1200 pixels or phone width, all
guide cards, every outside link, the icons, the sitemap built by the
deployment (it replaced the old one), the generator. `docs/` answers 403.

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
