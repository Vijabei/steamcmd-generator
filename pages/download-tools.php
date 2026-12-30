<?php
define('PAGE_TITLE', 'Download Tools');
define('PAGE_DESCRIPTION', 'Get the Workshop Manager for Windows (built-in workshop browser, one-click mod installs) or the Tampermonkey script for generating SteamCMD commands directly on Steam pages.');
include '../includes/header.php';
?>

<div class="download-tools" itemscope itemtype="https://schema.org/SoftwareApplication">
    <h1 itemprop="name">Workshop Download Tools</h1>
    <p class="lead">Choose the tool that best fits your needs</p>

    <!-- Workshop Manager Section -->
    <div class="card" id="workshop-manager">
        <h2>Workshop Manager <?php echo htmlspecialchars($release['app_version']); ?></h2>
        <p>The complete mod manager for Steam Workshop content - browse, pick and install without touching a command line:</p>
        <div class="tool-features">
            <div class="feature">
                <h3>Built-in Workshop Browser</h3>
                <p>Browse the Steam Workshop inside the app and import collections or your subscribed items with one click</p>
            </div>
            <div class="feature">
                <h3>All-in-one Installation</h3>
                <p>Resolves collections via the official Steam Web API, sets up SteamCMD for you and installs mods in batches with automatic retries</p>
            </div>
            <div class="feature">
                <h3>Keeps You Up to Date</h3>
                <p>Shows mod titles, sizes and update status, skips what is already installed and detects available updates</p>
            </div>
            <div class="feature">
                <h3>Every Mod's Details</h3>
                <p>Preview image, tags and the full description for each mod, right next to your list</p>
            </div>
            <div class="feature">
                <h3>Nothing Missing</h3>
                <p>Checks which other mods and DLC your mods require, and adds missing mods with one click</p>
            </div>
            <div class="feature">
                <h3>Your Steam Account, If Needed</h3>
                <p>Mods that cannot be downloaded anonymously can use your own Steam account - you sign in in SteamCMD's own window, the app never sees or stores your password</p>
            </div>
            <div class="feature">
                <h3>An Archive Mode</h3>
                <p>Keeps mods outside of your games, in a folder of their own - with readable names, Workshop dates, images and all details</p>
            </div>
            <div class="feature">
                <h3>A Library That Lasts</h3>
                <p>Keeps a local record of every mod you installed, so the details stay with you even after a mod is removed from the Workshop - exportable as Markdown</p>
            </div>
        </div>
        <div class="download-section">
            <a href="<?php echo htmlspecialchars($release['links']['latest']); ?>" target="_blank" rel="noopener" class="btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                Download Workshop Manager (GitHub)
            </a>
            <p class="version-info">Windows 64-bit - free &amp; open source (Apache 2.0) - keeps itself up to date automatically</p>
            <p class="version-info">Requires the <a href="https://dotnet.microsoft.com/download/dotnet/8.0" target="_blank" rel="noopener">.NET 8.0 Desktop Runtime</a>. SteamCMD is downloaded by the app itself.</p>
        </div>

        <div class="notice-box">
            <h4>"Windows protected your PC"?</h4>
            <p>The app is not code-signed yet, so Windows may show this message with <em>Unknown publisher</em> on the first start. Click <strong>More info</strong>, then <strong>Run anyway</strong>. The message only means that the file carries no publisher signature. Every release is built by GitHub Actions from the <a href="<?php echo htmlspecialchars($release['links']['repo']); ?>" target="_blank" rel="noopener">public source code</a>.</p>
        </div>

        <p><strong>Like Workshop Manager?</strong> A <a href="<?php echo htmlspecialchars($release['links']['repo']); ?>" target="_blank" rel="noopener">star on GitHub</a> &#11088; helps more than it seems: free code signing for open-source projects is granted only to projects that are visibly in use, and stars are one of the signs that count. A signed app is the way to get rid of that message.</p>
    </div>
    
<!-- TamperMonkey Section -->
<div class="card">
    <h2>TamperMonkey Script</h2>
    <p class="mb-6">Adds a command-generation button directly on Steam Workshop pages - for collections, your personal subscription list and all mods of an author.</p>
    <p class="mb-6">Ideal if you are on <strong>Linux or macOS</strong>, or prefer working in your browser instead of installing the Workshop Manager app. Version 1.6.0 works with every Steam interface language and updates itself automatically from this site.</p>
    
    <div class="tampermonkey-actions flex flex-col items-center gap-4">
        <!-- Direct Install Button -->
        <a href="/downloads/collection-downloader.user.js" class="btn w-full max-w-md flex items-center justify-center gap-2">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                <polyline points="13 2 13 9 20 9"></polyline>
            </svg>
            Install TamperMonkey Script
        </a>
        <p class="text-sm text-center">Will automatically open TamperMonkey for installation</p>
        
        <div class="flex gap-4 mt-4">
            <a href="guide.php#tampermonkey" class="btn btn-secondary">Guide</a>
            <a href="faq.php#tampermonkey" class="btn btn-secondary">FAQ</a>
        </div>
    </div>
</div>

<!-- TamperMonkey Scripts Popup - Removed as functionality moved to guide page -->

<?php include '../includes/footer.php'; ?>