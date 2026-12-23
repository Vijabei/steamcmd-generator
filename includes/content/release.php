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

    /** Version of this website, shown in the footer. */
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
    'teaser' => [
        'version' => '1.4',
        'title' => 'Workshop Manager 1.4 arrives on December 25',
        'intro' => 'Hey gaming fans! There is a little something under the tree this year:',
        'items' => [
            '<b>A separate archive mode</b> for the mods you want to keep, with its own folder and its own list - so your collection and your game never get mixed up.',
            '<b>Required mods are checked automatically.</b> If something is missing from your list, the app shows you what needs it and adds it with one click.',
            '<b>You choose which linked collections come along</b>, instead of always getting all of them.',
            '<b>Already using the app?</b> Just start it from December 25 on - it offers the update by itself and installs it with one click.',
            'Found a problem or have an idea? Open an issue on GitHub - for the app under <a href="https://github.com/Vijabei/SteamWorkshopManager/issues" target="_blank" rel="noopener">SteamWorkshopManager</a>, for this site and the browser script under <a href="https://github.com/Vijabei/steamcmd-generator/issues" target="_blank" rel="noopener">steamcmd-generator</a>. You will get a notification when it is answered.',
        ],
    ],

    // ---------------------------------------------------------------
    // Announcement banner, shown at the top of every page
    // ---------------------------------------------------------------

    'banner' => [
        'title' => '&#127881; Version {site_version} - Workshop Manager {app_version} is out',
        'intro' => 'Hey gaming fans! What\'s new:',
        'items' => [
            '<b>Archiving is now a mode of its own.</b> Switch at the top of the window between <i>Install for games</i> and <i>Archive</i>. Each has its own folder and its own list, and the window turns blue while you archive - so your collection and your game never get mixed up.',
            '<b>An archive keeps more than the files:</b> readable folder names, the Workshop dates, the preview image, a link to the Workshop page and all the details in an info file. Collections get a folder with their own description and pictures. The gallery images can be saved too, if you switch that on.',
            '<b>Required mods are checked automatically</b> when you add mods and before they are installed. If something is missing, the app shows which mod needs what, and adds it with one click.',
            '<b>You choose which linked collections come along</b>, instead of always getting all of them.',
            '<b>Fixed:</b> with the cleanup of raw downloads switched on, updating or reinstalling a mod could fail. That works again, also on installations already affected.',
            '<b>Already running an older version?</b> Just start the app - it offers the update by itself and installs it with one click. If you used the archiving options of 1.3, it starts in archive mode with your folder and your settings.',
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
            'Separate archive mode for mods you want to keep: readable folder names, Workshop dates, images and all details',
            'Updates itself: new versions are offered and installed with one click',
            'Free and open source (Apache 2.0)',
        ],
    ],

    // ---------------------------------------------------------------
    // Footer
    // ---------------------------------------------------------------

    'changelog' => 'Latest: Workshop Manager {app_version} - a separate archive mode for mods you want to keep, required mods checked automatically, and a choice of linked collections.',

];
