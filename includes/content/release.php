<?php
/**
 * Everything that changes when a release ships.
 *
 * This is the only file you need to edit for a new version. The banner, the
 * footer, the announcement on the front page and the download page all read
 * from here, so a version number cannot go stale in one corner of the site
 * while being current in another.
 *
 * Placeholders: write {site_version} and {app_version} instead of repeating
 * the numbers. They are substituted everywhere, including inside the texts.
 *
 * The texts are rendered as HTML so they can carry links and bold. They are
 * site content written by the operator, never user input - do not put anything
 * here that came from a visitor.
 */

return [

    // ---------------------------------------------------------------
    // Versions
    // ---------------------------------------------------------------

    /** Version of this website. Shown in the footer only, the app comes first. */
    'site_version' => '2.7',

    /**
     * Version of the Windows app, as "major.minor".
     *
     * This is the fallback. The live value is read from the GitHub releases
     * API and cached, so it stays right even if this file is forgotten - but
     * whenever GitHub cannot be reached, this is what visitors see. Keep it
     * updated anyway.
     */
    'app_version' => '1.4',

    // ---------------------------------------------------------------
    // Links
    // ---------------------------------------------------------------

    'links' => [
        'repo'     => 'https://github.com/Vijabei/SteamWorkshopManager',
        'releases' => 'https://github.com/Vijabei/SteamWorkshopManager/releases',
        'latest'   => 'https://github.com/Vijabei/SteamWorkshopManager/releases/latest',

        /**
         * Where people report problems. Feedback runs through GitHub issues
         * so a report has a public thread, a status and a place to reply -
         * split by topic, because the app and the website are two projects.
         */
        'issues_app'  => 'https://github.com/Vijabei/SteamWorkshopManager/issues',
        'issues_site' => 'https://github.com/Vijabei/steamcmd-generator/issues',

        /**
         * "owner/repo" for the releases API used to read the current version.
         * Leave empty to switch the lookup off and always use 'app_version'.
         */
        'api_repo' => 'Vijabei/SteamWorkshopManager',
    ],

    // ---------------------------------------------------------------
    // Teaser for an upcoming app release
    // ---------------------------------------------------------------

    /**
     * Takes the place of the banner below until the released version reaches
     * 'version', then the banner comes back by itself. Remove the block to end
     * it earlier. {app_version} is the current version, not the coming one.
     */
    // 'teaser' => [
    //     'version' => '1.5',
    //     'title'   => 'Workshop Manager 1.5 arrives on ...',
    //     'intro'   => '...',
    //     'items'   => ['...'],
    // ],

    /**
     * Christmas dress for the banner - red, with gift and Santa hat, see
     * css/components/festive.css. Last day it is shown, German time.
     */
    'festive_until' => '2027-01-06',

    // ---------------------------------------------------------------
    // Announcement banner, shown at the top of every page
    // ---------------------------------------------------------------

    'banner' => [
        'title' => 'Workshop Manager {app_version} is out',
        'intro' => 'Hey gaming fans! Here is what\'s new - the full list is in the <a href="https://github.com/Vijabei/SteamWorkshopManager/releases/latest" target="_blank" rel="noopener">release notes</a>:',
        'items' => [
            '<b>Install or archive - two modes.</b> <i>Install for games</i> lays mods out the way the game expects. <i>Archive</i> keeps them in a folder of its own: named by title, with the Workshop dates, the preview image, a link to the Workshop page, an info file and a folder per collection. The gallery images can be saved too, if you switch that on.',
            '<b>Required mods and DLC are checked automatically</b> when you add mods and before they are installed. Missing mods are offered and added with one click.',
            '<b>Downloads with your own Steam account.</b> Some mods cannot be downloaded anonymously, for example those of games you have to own. You sign in once in SteamCMD\'s own window; the app never sees or stores your password.',
            '<b>You choose which linked collections come along</b>, instead of always getting all of them.',
            '<b>Easier to use:</b> help beside every setting, columns you can sort, and text in five sizes from 90 to 150 %.',
            '<b>Fixed:</b> <i>Check installed / updates</i> never found an update - now it asks Steam. And with the cleanup of raw downloads switched on, updates no longer fail.',
            '<b>Already running an older version?</b> Just start the app - it offers the update by itself and installs it with one click. If you used the archiving options of 1.3, it starts in archive mode with your folder and your settings.',
            'Curious what comes next? Have a look at the <a href="https://github.com/Vijabei/SteamWorkshopManager/blob/main/docs/ROADMAP.md" target="_blank" rel="noopener">roadmap</a>.',
            'Found a problem or have an idea? Open an issue on GitHub - for the app under <a href="https://github.com/Vijabei/SteamWorkshopManager/issues" target="_blank" rel="noopener">SteamWorkshopManager</a>, for this site and the browser script under <a href="https://github.com/Vijabei/steamcmd-generator/issues" target="_blank" rel="noopener">steamcmd-generator</a>. You will get a notification when it is answered.',
        ],
    ],

    // ---------------------------------------------------------------
    // Announcement card on the front page
    // ---------------------------------------------------------------

    'announcement' => [
        'title' => 'Workshop Manager {app_version}',
        'lead'  => 'A complete mod manager - browse the Steam Workshop, pick a collection and install everything with one click. No command files needed, and it keeps itself up to date.',
        'items' => [
            'Built-in Steam Workshop browser - import collections and your subscribed items directly',
            'Resolves collections locally via the official Steam Web API - and lets you choose which linked collections to include',
            'One-click SteamCMD setup and reliable batched downloads with retries',
            'Shows mod titles, sizes and update status - and skips what is already installed',
            'Shows each mod\'s preview and description',
            'Checks required mods and DLC automatically and adds missing mods with one click',
            'Keeps a local library, so mod details survive being removed from the Workshop',
            'Two modes: "Install for games" the way the game expects it, or "Archive" for mods you want to keep, with readable names, Workshop dates, images and all details',
            'Downloads with your own Steam account where anonymous downloads fail - your password stays with SteamCMD',
            'Help beside every setting, sortable columns, adjustable text size, dark and light theme',
            'Updates itself: new versions are offered and installed with one click',
            'Free and open source (Apache 2.0)',
        ],
    ],

    // ---------------------------------------------------------------
    // Footer
    // ---------------------------------------------------------------

    'changelog' => 'Latest: Workshop Manager {app_version} - an archive mode of its own, automatic requirement checks and downloads with your own Steam account.',

];
