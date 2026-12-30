<?php
define('PAGE_TITLE', 'Generate SteamCMD Commands');
define('PAGE_DESCRIPTION', 'Paste Steam Workshop links, IDs or collections and get ready-to-use SteamCMD download commands - nested collections supported, no API key required.');
define('PAGE_SCRIPTS', ['/js/form.js']);
include '../includes/header.php';
?>

<div class="command-generator" itemscope itemtype="https://schema.org/SoftwareApplication">
    <h1 itemprop="name">Generate Workshop Download Commands</h1>
    <p class="lead">Generate SteamCMD commands for your Workshop mods and collections</p>

    <div class="card">
        <form id="collectionForm" class="form-group">
            <div class="form-field">
                <label for="collectionURL">Steam Workshop links or IDs - collections or single mods, one per line:</label>
                <textarea id="collectionURL" name="collectionURL" required rows="4"
                          autocomplete="off" spellcheck="false"
                          placeholder="https://steamcommunity.com/sharedfiles/filedetails/?id=..."></textarea>
            </div>
            <div class="form-field">
                <label for="steamAccount">Steam account name (optional):</label>
                <input type="text" id="steamAccount" maxlength="64"
                       autocomplete="off" autocapitalize="off" spellcheck="false"
                       placeholder="Leave empty for an anonymous download"
                       aria-describedby="steamAccountHelp steamAccountError">
                <div id="steamAccountError" class="url-tooltip" role="alert" style="display: none"></div>
                <p id="steamAccountHelp" class="field-help">Only needed for games that give their mods to owners only,
                for example Arma 3 or DayZ. The name goes into your script here in your browser and is not sent to this site.
                Never enter your password here - SteamCMD asks for it itself.</p>
            </div>
            <div id="infoFeedback" class="feedback-info"></div>
            <div id="errorFeedback" class="feedback-error"></div>
            <button type="submit" class="btn">Generate Commands</button>
        </form>
    </div>

    <div id="extractedModIdsAndCommands" class="card">
        <h2>Generated Commands</h2>
        <div class="form-group">
            <label for="downloadCommands">Command list:</label>
            <textarea id="downloadCommands" 
                      readonly 
                      rows="10"
                      aria-label="Generated SteamCMD commands"
                      autocomplete="off"
                      spellcheck="false"></textarea>
        </div>
        <p id="accountNote" class="field-help" style="display: none">SteamCMD will ask for your password, and for your
        Steam Guard code if you use it, in its own window. The script contains your account name, so think twice before sharing it.</p>
        <div class="button-group">
            <button class="btn">Download SteamCMD commands file</button>
            <button class="btn">Copy to Clipboard</button>
        </div>
    </div>
    
    <div class="card">
        <h2>Next Steps</h2>
        <p>After generating your commands, choose your preferred installation method:</p>
        
        <div class="options-container">
            <div class="option-item">
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="8" y1="21" x2="16" y2="21"></line>
                    <line x1="12" y1="17" x2="12" y2="21"></line>
                </svg>
                <p>Use the Workshop Manager app - it can import this command file, or skip this page entirely and resolve your collection itself</p>
                <a href="download-tools.php#workshop-manager" class="btn">Get Workshop Manager</a>
            </div>

            <div class="option-divider">
                <span>or</span>
            </div>

            <div class="option-item">
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="16 18 22 12 16 6"></polyline>
                    <polyline points="8 6 2 12 8 18"></polyline>
                </svg>
                <p>Use the commands directly with SteamCMD if you prefer command line</p>
                <a href="guide.php#steamcmd-setup" class="btn">SteamCMD Guide</a>
            </div>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>