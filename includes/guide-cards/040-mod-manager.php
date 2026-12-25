<div id="mod-manager-details" class="card main-card">
        <div itemprop="step" itemscope itemtype="https://schema.org/HowToStep">
            <h2 itemprop="name">4. Workshop Mod Manager Details</h2>

            <div itemprop="text">
                <!-- App Overview -->
                <div class="card sub-card">
                    <h3>About the Workshop Mod Manager</h3>
                    <p>The Workshop Mod Manager is our free Windows application that handles the complete process:
                    browse the Steam Workshop in its built-in browser, import a collection (or your subscribed items)
                    with one click, and let it download and install everything for you.</p>

                    <!-- Screenshot -->
                    <div class="app-preview">
                        <img src="/includes/images/workshop-manager.webp" width="2000" height="1089" alt="Workshop Mod Manager in install mode: mod list with titles, sizes and status, and the details of the selected mod" class="app-screenshot">
                        <p class="caption">The Mod Manager in install mode, with the details of the selected mod on the right</p>
                    </div>

                    <div class="notice-box info">
                        <h4>💡 Open Source</h4>
                        <p>The Workshop Mod Manager is open source. You can review the code, report issues and
                        contribute on <a href="<?php echo htmlspecialchars($release['links']['repo']); ?>" target="_blank" rel="noopener">GitHub</a>.</p>
                    </div>
                </div>

                <!-- Features -->
                <div class="card sub-card">
                    <h3>What it does</h3>
                    <ul class="feature-list">
                        <li><span role="img" aria-label="globe">🌐</span> Built-in Steam Workshop browser - import collections and subscribed items directly</li>
                        <li><span role="img" aria-label="package">📦</span> Resolves collections locally via the official Steam Web API - you choose which linked collections to include</li>
                        <li><span role="img" aria-label="down arrow">⬇️</span> Downloads and configures SteamCMD for you</li>
                        <li><span role="img" aria-label="repeat">🔁</span> Downloads in batches with automatic retries - reliable even for huge collections</li>
                        <li><span role="img" aria-label="magnifying glass">🔍</span> Shows mod titles, sizes and update dates, skips already installed mods and detects updates</li>
                        <li><span role="img" aria-label="memo">📝</span> Organizes mods in the correct folders</li>
                        <li><span role="img" aria-label="broom">🧹</span> Optional cleanup of temporary files</li>
                        <li><span role="img" aria-label="stop button">⏹️</span> Full control: progress display and cancel at any time</li>
                        <li><span role="img" aria-label="framed picture">🖼️</span> Shows each mod's preview image, tags and full description, properly formatted</li>
                        <li><span role="img" aria-label="link">🔗</span> Checks required mods and DLC automatically and adds missing mods with one click</li>
                        <li><span role="img" aria-label="key">🔑</span> Uses your own Steam account for mods that cannot be downloaded anonymously, if you want</li>
                        <li><span role="img" aria-label="card index dividers">🗂️</span> A separate archive mode for mods you want to keep, with its own folder and list</li>
                        <li><span role="img" aria-label="books">📚</span> Keeps a local library of every mod you installed, so details survive a mod being removed from the Workshop</li>
                        <li><span role="img" aria-label="outbox tray">📤</span> Exports that library as Markdown files for your notes or a server wiki</li>
                        <li><span role="img" aria-label="artist palette">🎨</span> Dark and light theme, text size from 90 to 150 %, and help beside every setting</li>
                        <li><span role="img" aria-label="counterclockwise arrows">🔄</span> Keeps itself up to date - new versions install with one click, on a stable or beta channel</li>
                    </ul>
                </div>

                <!-- Walkthrough -->
                <div class="card sub-card">
                    <h3>Quick walkthrough</h3>
                    <ol>
                        <li><strong>Install:</strong> download the zip from the
                            <a href="<?php echo htmlspecialchars($release['links']['latest']); ?>" target="_blank" rel="noopener">GitHub releases page</a>,
                            extract it and run <code>WorkshopManager.exe</code>.</li>
                        <li><strong>Set up (once):</strong> open <em>Settings...</em> in the bottom bar and click
                            <em>Download it for me</em> to fetch SteamCMD (or point to an existing <code>steamcmd.exe</code>).
                            Then choose the install folder of your game.</li>
                        <li><strong>Pick your mods:</strong> browse the Workshop on the "Workshop Browser" tab and click
                            <em>Add this collection / mod to list</em> - or simply paste a collection URL into the "Add mods" field.
                            Your Steam subscriptions can be collected the same way after logging in inside the browser tab.</li>
                        <li><strong>Install:</strong> on the "Mods &amp; Install" tab, review the mod list (titles, sizes, status) and click <em>Install Mods</em>.
                            The app downloads everything in batches, retries failures and marks each mod as installed.</li>
                        <li><strong>Stay up to date:</strong> later, just add the same collection again -
                            already installed mods are skipped and available updates are shown.</li>
                        <li><strong>Add what is missing:</strong> the app checks by itself which other mods or paid DLC
                            your mods require. If a required mod is not in your list, a window shows which mod needs it,
                            and you can add it with one click.</li>
                    </ol>
                </div>

                <!-- Requirement check -->
                <div class="card sub-card">
                    <h3>Good to know about the requirement check</h3>
                    <ul>
                        <li><strong>Large lists take time.</strong> Steam publishes requirements only on each mod's own page
                            and answers about 20 of those in a row before it refuses for a while. For more than 20 mods the
                            app asks how you want to go on: all at once, in steps with a pause, or later, before
                            installing.</li>
                        <li><strong>Only linked requirements can be found.</strong> Some authors mention a required mod only in
                            the description. Have a look there if a mod does not work - you can add the missing one from the
                            built-in browser.</li>
                    </ul>
                </div>

                <!-- Steam account -->
                <div class="card sub-card" id="steam-account">
                    <h3>Mods that need a Steam account</h3>
                    <p>Most mods can be downloaded without an account. Some cannot, for example those of games you have to own.
                    For these the app can use your own Steam account:</p>
                    <ol>
                        <li>Open <em>Settings</em>, <em>Downloading</em> and enter your Steam account name.</li>
                        <li>Click <em>Sign in...</em> - SteamCMD opens in a window of its own. Type your password there and, if asked,
                            the Steam Guard code.</li>
                        <li>Install as usual. The app still downloads anonymously first and uses your account only for the mods
                            that fail without it. You can change that in the settings.</li>
                    </ol>
                    <p>SteamCMD keeps the sign-in. The app stores only the account name and never sees or stores your password.</p>
                </div>

                <!-- Archive mode -->
                <div class="card sub-card" id="archive-mode">
                    <h3>Install or archive?</h3>
                    <p>The switch at the top of the window decides what happens to your mods:</p>
                    <ul>
                        <li><strong>Install for games</strong> puts them into your game's mod folder, laid out the way games
                            expect it. This is what you want for playing.</li>
                        <li><strong>Archive</strong> keeps them in a separate folder, in case a mod disappears from the Workshop
                            one day: named after the mod, dated by the Workshop, with the preview image, a link to the Workshop
                            page and an info file with all the details. What is saved is up to you, under <em>Settings</em>,
                            <em>Archive mode</em>.</li>
                    </ul>

                    <div class="notice-box info">
                        <h4>Playing an archived mod</h4>
                        <p>Games usually expect the Workshop number as the folder name. Copy the mod's folder into the game and
                        rename it to the number in its <code>mod_...info</code> file - or simply install it in install mode.</p>
                    </div>

                    <div class="notice-box">
                        <h4>Gallery images</h4>
                        <p>Saving all images of a mod's Workshop page is switched off at first, because it means many extra
                        requests to Steam. If Steam refuses for a while, the mods are archived anyway, and the missing images
                        are fetched the next time you click <em>Archive Mods</em>.</p>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="card sub-card">
                    <h3>What you need to run it</h3>
                    <ul>
                        <li>A 64-bit Windows PC (Windows 10/11)</li>
                        <li>.NET 8.0 Desktop Runtime (<a href="https://dotnet.microsoft.com/en-us/download/dotnet/8.0" target="_blank" rel="noopener">download it here</a>)</li>
                        <li>Enough space for your mods</li>
                    </ul>

                    <div class="notice-box">
                        <h4>Getting Started</h4>
                        <p>Grab the latest version from the
                        <a href="<?php echo htmlspecialchars($release['links']['latest']); ?>" target="_blank" rel="noopener">GitHub releases page</a>
                        or from our <a href="download-tools.php#workshop-manager">download page</a>, extract the zip and run
                        <code>WorkshopManager.exe</code>. SteamCMD is <strong>not</strong> required upfront - the app can download it for you.</p>
                    </div>
                </div>

                <!-- License Info -->
                <div class="card sub-card">
                    <h3>Usage Rights</h3>
                    <p>The Workshop Mod Manager is free software under the
                    <a href="https://www.apache.org/licenses/LICENSE-2.0" target="_blank" rel="noopener">Apache License 2.0</a>:</p>
                    <ul>
                        <li>✅ Free to use, privately and commercially</li>
                        <li>✅ OK to modify for your needs</li>
                        <li>✅ Can be shared and redistributed</li>
                        <li>ℹ️ Keep the copyright and licence notices, and say which files you changed</li>
                        <li>ℹ️ The icon, the knight's helmet, is not included - all rights to it are reserved</li>
                        <li>ℹ️ Provided as is, without warranty</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
