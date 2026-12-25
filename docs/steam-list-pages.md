# Reading Steam's profile lists

**One set of rules, two collectors.** The Tampermonkey script
(`downloads/collection-downloader.user.js`) and the Workshop Manager
(`WorkshopListPages.cs` in Vijabei/SteamWorkshopManager: `CollectScript` for its
built-in browser, `ReadAllAsync` for a pasted address) read the same pages. A
change to one of these rules is made in both, or the two drift apart - as they
did until 2026-12-25, when the script still read only subscriptions and found
nothing on an author's page (issue #13 of the app).

## The pages

`https://steamcommunity.com/id/NAME/myworkshopfiles/` or
`https://steamcommunity.com/profiles/STEAMID64/myworkshopfiles/`

| Address | Lists | Readable |
| --- | --- | --- |
| no `browsefilter`, or `browsefilter=myfiles` | the items the profile published (an author's mods) | by anyone |
| `browsefilter=myfavorites` | items by others marked as favourites | by anyone |
| `browsefilter=mysubscriptions` | subscriptions | only by the owner, signed in; signed out Steam redirects to `/login` |
| `section=collections`, `section=guides` | collections, guides | not mods - the app refuses them |

`appid=<id>` limits any of them to one game.

## The rules

1. **Total:** the largest number in `.workshopBrowsePagingInfo`, after removing
   `.` `,` spaces and no-break spaces - whatever the interface language:
   "Showing 1-30 of 1,283 entries", "1-30 von 1.283 Ergebnissen", "1 283".
2. **Pages:** always fetch with `numperpage=30`, pages = total / 30 rounded up.
   Without it Steam uses 9 per page for an author's items and the reader's last
   choice (10, 20 or 30) for subscriptions - counting for 30 then leaves items out.
3. **Items:** each `.workshopItemSubscription` gives its id in its `id`
   (`Subscription<id>`); lists without those (published items, favourites) give
   it in `.workshopItem a[data-publishedfileid]`.
4. **A refused page ends the run** with a message - never a partial list passed
   off as complete. Wait 500 ms between pages.
5. **From 500 items on, ask first.** An author's favourites can run into
   thousands (3,742 for the author in #13).
6. **Cancel** stops before the next page; nothing is generated or added.
7. **The game comes per mod, from Steam** (`GetPublishedFileDetails`), not from
   the address: an author's list can span several games. The `appid` filter
   only fills in for items Steam does not resolve.
8. **Author name** (for the app's archive folder): `#HeaderUserInfoName a`, the
   display name - it can change.

## Checked every day

`.github/workflows/workshop-canary.yml` in Vijabei/SteamWorkshopManager reads
the author list from #13 (`appid=4000`, 283 items on 2026-12-25) once a day
with both collectors - the script from this repository's `main` - and fails if
either reads fewer items than Steam counts. Nothing is sent to this website in
that check; the script's request is caught. The workflow runs from the app
repository's `main`.
