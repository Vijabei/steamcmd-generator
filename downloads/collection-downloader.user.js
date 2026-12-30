// ==UserScript==
// @name         Steam Workshop Downloader (Collection & Personal) Enhanced
// @namespace    https://softknight.de/
// @version      1.6.1
// @description  Generate SteamCMD download commands for Steam Workshop collections, your subscriptions and all mods of an author, across all pages
// @author       SoftKnight
// @match        https://steamcommunity.com/sharedfiles/filedetails/?id=*
// @match        https://steamcommunity.com/workshop/filedetails/?id=*
// @match        https://steamcommunity.com/id/*/myworkshopfiles*
// @match        https://steamcommunity.com/profiles/*/myworkshopfiles*
// @grant        GM_xmlhttpRequest
// @grant        GM_setValue
// @grant        GM_getValue
// @connect      softknight.de
// @downloadURL  https://softknight.de/downloads/collection-downloader.user.js
// @updateURL    https://softknight.de/downloads/collection-downloader.user.js
// ==/UserScript==

(function() {
    'use strict';

    // How a profile's lists are read - subscriptions, an author's items,
    // favourites. The same rules as the Workshop Manager's collector
    // (WorkshopListPages.cs); see docs/steam-list-pages.md before changing
    // them, and change both.
    const ListRules = {
        // Steam shows up to 30 per page if asked; without asking, an
        // author's items come 9 to a page and subscriptions as the reader
        // last chose (10, 20 or 30). Every page is fetched with 30.
        perPage: 30,

        // From this many mods on, ask before reading a whole list.
        largeList: 500,

        // Subscription lists carry a ".workshopItemSubscription" per item;
        // lists of published items and favourites only have the item links.
        parseIds(doc) {
            const subscribed = Array.from(doc.querySelectorAll('.workshopItemSubscription'))
                .map(el => (el.id.match(/Subscription(\d+)/) || [])[1])
                .filter(Boolean);
            return subscribed.length ? subscribed
                : Array.from(doc.querySelectorAll('.workshopItem a[data-publishedfileid]'))
                    .map(el => el.dataset.publishedfileid);
        },

        // Locale-independent: the largest number in the paging info is the
        // total, whatever the interface language and thousands separator
        // ("Showing 1-30 of 1,283 entries" / "1-30 von 1.283" / "1 283").
        total(doc) {
            const text = doc.querySelector('.workshopBrowsePagingInfo')?.textContent || '';
            const numbers = (text.replace(/[.,\s\u00a0]/g, '').match(/\d+/g) || []).map(Number);
            return numbers.length ? Math.max(...numbers) : 0;
        }
    };

    // State management for mod collection
    const ModCollector = {
        modIds: new Set(),
        currentPage: 1,
        totalPages: 1,
        total: 0,
        isCollecting: false,
        appId: null,

        reset() {
            this.modIds.clear();
            this.currentPage = 1;
            this.isCollecting = false;
        },

        async initialize() {
            this.total = ListRules.total(document);
            this.totalPages = Math.max(1, Math.ceil(this.total / ListRules.perPage));

            // A game filter in the address; the server works out each mod's
            // game anyway and uses this only for mods it cannot resolve
            const urlParams = new URLSearchParams(window.location.search);
            this.appId = urlParams.get('appid');
        }
    };

    // UI Components
    const UI = {
        styles: `
            .sk-modal {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.5);
                z-index: 9999;
            }
            .sk-modal-content {
                position: relative;
                background-color: #F8F9FA;
                margin: 15% auto;
                padding: 20px;
                border-radius: 5px;
                width: 80%;
                max-width: 600px;
            }
            .sk-close {
                position: absolute;
                right: 10px;
                top: 5px;
                font-size: 24px;
                cursor: pointer;
            }
            .sk-commands {
                width: 100%;
                height: 200px;
                margin: 10px 0;
                font-family: monospace;
                padding: 10px;
            }
            .sk-message {
                margin: 10px 0;
                padding: 10px;
                border-radius: 4px;
            }
            .sk-info-message {
                background-color: #e0f2fe;
                color: #0369a1;
                padding: 10px;
                margin: 10px 0;
                border-radius: 4px;
                font-size: 14px;
            }
            .sk-error {
                background-color: #fee2e2;
                color: #dc2626;
            }
            .sk-success {
                background-color: #dcfce7;
                color: #10b981;
            }
            .button-group {
                display: flex;
                gap: 10px;
                margin-top: 15px;
            }
            .sk-collect-button {
                background-color: #4CAF50;
                color: white;
                padding: 8px 16px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 14px;
                margin: 10px 0;
                transition: background-color 0.3s;
            }
            .sk-collect-button:hover {
                background-color: #45a049;
            }
            .sk-progress {
                margin: 10px 0;
                padding: 10px;
                background-color: #f8f9fa;
                border-radius: 4px;
                display: none;
            }
            .sk-progress-bar {
                width: 100%;
                height: 20px;
                background-color: #eee;
                border-radius: 10px;
                overflow: hidden;
                margin-top: 5px;
            }
            .sk-progress-fill {
                height: 100%;
                background-color: #4CAF50;
                width: 0%;
                transition: width 0.3s ease;
            }
            .sk-download-button {
                background-color: #4CAF50;
                color: white;
                padding: 8px 16px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 14px;
                transition: background-color 0.3s;
            }
            .sk-download-button:hover {
                background-color: #45a049;
            }
        `,

        createCollectButton() {
            const button = document.createElement('button');
            button.className = 'sk-collect-button';
            button.textContent = 'Collect All Pages & Generate Commands';
            button.onclick = this.handleCollectClick;
            return button;
        },

        createProgressBar() {
            const container = document.createElement('div');
            container.className = 'sk-progress';
            container.innerHTML = `
                <div>Collecting mods from all pages...</div>
                <div class="sk-progress-bar">
                    <div class="sk-progress-fill"></div>
                </div>
            `;
            return container;
        },

        async handleCollectClick() {
            const button = document.querySelector('.sk-collect-button');

            // A second click while collecting cancels
            if (ModCollector.isCollecting) {
                ModCollector.isCollecting = false;
                return;
            }

            ModCollector.reset();
            UI.setStatus('', 'info');
            await ModCollector.initialize();

            if (ModCollector.total >= ListRules.largeList &&
                !window.confirm(`This list has ${ModCollector.total.toLocaleString()} mods. ` +
                    'Reading all pages takes a few minutes. Generate commands for all of them?')) {
                return;
            }

            ModCollector.isCollecting = true;
            button.textContent = 'Cancel';
            UI.showProgress();

            let error = null;
            try {
                await PageProcessor.processAllPages();
            } catch (e) {
                error = e;
            }

            const cancelled = !ModCollector.isCollecting && !error;
            ModCollector.isCollecting = false;
            button.textContent = 'Collect All Pages & Generate Commands';
            UI.hideProgress();

            if (error) {
                UI.setStatus(`${error.message} No commands were generated, so that no mods are left out ` +
                    'unnoticed. Please try again in a few minutes.', 'error');
            } else if (cancelled) {
                UI.setStatus('Cancelled - no commands were generated.', 'info');
            } else if (ModCollector.modIds.size === 0) {
                UI.setStatus('No mods were found on this page. Open a list with mods in it: your ' +
                    'subscribed items, or the Workshop items of an author.', 'error');
            } else {
                UI.setStatus(`Found ${ModCollector.modIds.size} mods, generating commands...`, 'info');
                await CommandGenerator.generateAndShowCommands([...ModCollector.modIds]);
            }
        },

        // Messages beside the button - visible before the result window exists
        setStatus(message, type) {
            const status = document.querySelector('.sk-status');
            if (!status) return;
            status.textContent = message;
            status.className = message ? `sk-status sk-message sk-${type}` : 'sk-status';
        },

        updateProgress(current, total) {
            const progress = document.querySelector('.sk-progress');
            const progressFill = document.querySelector('.sk-progress-fill');
            if (progress && progressFill) {
                progress.style.display = 'block';
                const percentage = (current / total) * 100;
                progressFill.style.width = `${percentage}%`;
            }
        },

        showProgress() {
            const progress = document.querySelector('.sk-progress');
            if (progress) progress.style.display = 'block';
        },

        hideProgress() {
            const progress = document.querySelector('.sk-progress');
            if (progress) progress.style.display = 'none';
        },

        initialize() {
            // Add styles
            const styleSheet = document.createElement('style');
            styleSheet.textContent = this.styles;
            document.head.appendChild(styleSheet);

            // Add UI elements based on page type
            if (/\/(sharedfiles|workshop)\/filedetails\//.test(window.location.href)) {
                // Collection Page
                const targetElement = document.querySelector('.workshopItemDescriptionTitle');
                if (targetElement) {
                    const button = document.createElement('button');
                    button.className = 'sk-collect-button';
                    button.textContent = 'Generate Download Commands';
                    button.onclick = () => CommandGenerator.handleCollectionRequest(window.location.href);
                    targetElement.parentNode.insertBefore(button, targetElement);

                    const status = document.createElement('div');
                    status.className = 'sk-status';
                    targetElement.parentNode.insertBefore(status, targetElement);
                }
            } else {
                // Personal Page - Add multi-page collection elements
                const container = document.querySelector('.rightDetailsBlock');
                if (container) {
                    const progressContainer = document.createElement('div');
                    progressContainer.appendChild(this.createProgressBar());

                    const status = document.createElement('div');
                    status.className = 'sk-status';

                    container.insertBefore(status, container.firstChild);
                    container.insertBefore(this.createCollectButton(), container.firstChild);
                    container.insertBefore(progressContainer, container.firstChild);
                }
            }
        }
    };

    // Page Processing
const PageProcessor = {
    async processAllPages() {
        for (let page = 1; page <= ModCollector.totalPages; page++) {
            if (!ModCollector.isCollecting) break;

            ModCollector.currentPage = page;
            UI.updateProgress(page, ModCollector.totalPages);

            await this.fetchAndProcessPage(page);
            await new Promise(resolve => setTimeout(resolve, 500));
        }
    },

    // Throws when Steam refuses a page: half a list must not pass for a whole one
    async fetchAndProcessPage(page) {
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('numperpage', String(ListRules.perPage));
        currentUrl.searchParams.set('p', page.toString());

        const response = await fetch(currentUrl.toString(), { credentials: 'same-origin' });
        if (!response.ok) {
            throw new Error(`Steam answered page ${page} with status ${response.status}.`);
        }
        const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
        ListRules.parseIds(doc).forEach(id => ModCollector.modIds.add(id));
    }
};

    // Command Generation
    const CommandGenerator = {
        async handleCollectionRequest(collectionUrl) {
            UI.setStatus('Generating commands...', 'info');
            try {
                const response = await new Promise((resolve, reject) => {
                    GM_xmlhttpRequest({
                        method: 'POST',
                        url: 'https://softknight.de/generate.php',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        data: `collectionURL=${encodeURIComponent(collectionUrl)}`,
                        onload: resolve,
                        onerror: reject
                    });
                });

                const result = JSON.parse(response.responseText);
                if (result.success) {
                    UI.setStatus('', 'info');
                    this.showCommandsModal(result.downloadCommands, 'from collection', result.warning);
                } else {
                    throw new Error(result.error || 'Failed to generate commands');
                }
            } catch (error) {
                UI.setStatus(`Could not generate the commands: ${error.message || 'softknight.de did not answer'}`, 'error');
            }
        },

        async generateAndShowCommands(modIds) {
            try {
                const response = await new Promise((resolve, reject) => {
                    GM_xmlhttpRequest({
                        method: 'POST',
                        url: 'https://softknight.de/generate.php',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        data: `modIds=${encodeURIComponent(JSON.stringify(modIds))}&appId=${encodeURIComponent(ModCollector.appId || '')}`,
                        onload: resolve,
                        onerror: reject
                    });
                });

                const result = JSON.parse(response.responseText);
                if (result.success) {
                    UI.setStatus('', 'info');
                    this.showCommandsModal(result.downloadCommands, 'from all pages', result.warning);
                } else {
                    throw new Error(result.error || 'Failed to generate commands');
                }
            } catch (error) {
                UI.setStatus(`Could not generate the commands: ${error.message || 'softknight.de did not answer'}`, 'error');
            }
        },

        showCommandsModal(commands, source = 'from collection', warning = '') {
            const modal = document.createElement('div');
            modal.className = 'sk-modal';
            const modCount = commands.split('\n').filter(line => line.startsWith('workshop_download_item')).length;
            modal.innerHTML = `
                <div class="sk-modal-content">
                    <span class="sk-close">&times;</span>
                    <h2>SteamCMD Download Commands</h2>
                    <div id="sk-message"></div>
                    <div class="sk-info-message">
                        Successfully processed ${modCount} mods ${source}
                    </div>
                    ${warning ? '<div class="sk-message sk-error sk-warning"></div>' : ''}
                    <textarea class="sk-commands" readonly>${commands}</textarea>
                    <div class="button-group">
                        <button id="downloadBtn" class="sk-download-button">Download Commands</button>
                        <button id="copyBtn" class="sk-download-button">Copy to Clipboard</button>
                    </div>
                </div>
            `;

            if (warning) modal.querySelector('.sk-warning').textContent = warning;
            document.body.appendChild(modal);
            modal.style.display = 'block';

            // Event Listeners
            const closeBtn = modal.querySelector('.sk-close');
            closeBtn.onclick = () => {
                modal.style.display = 'none';
                modal.remove();
            };

            const downloadBtn = modal.querySelector('#downloadBtn');
            downloadBtn.onclick = () => this.downloadCommands(commands);

            const copyBtn = modal.querySelector('#copyBtn');
            copyBtn.onclick = () => this.copyToClipboard(commands);

            window.onclick = (event) => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                    modal.remove();
                }
            };
        },

        async downloadCommands(commands) {
            try {
                const blob = new Blob([commands], { type: 'text/plain;charset=utf-8' });
                const url = window.URL.createObjectURL(blob);
                const downloadLink = document.createElement('a');

                downloadLink.href = url;
                downloadLink.download = 'steamcmd_commands.txt';

                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
                window.URL.revokeObjectURL(url);

                await this.trackButtonClick('download');
                this.showMessage('Commands downloaded successfully!', 'success');
            } catch (error) {
                console.error('Download error:', error);
                this.showMessage('Download failed. Please try again.', 'error');
            }
        },

        async copyToClipboard(commands) {
            try {
                await navigator.clipboard.writeText(commands);
                this.showMessage('Commands copied to clipboard!', 'success');
                await this.trackButtonClick('clipboard');
            } catch (error) {
                console.error('Copy error:', error);
                this.showMessage('Failed to copy commands. Please try again.', 'error');
            }
        },

        async trackButtonClick(type) {
            try {
                await GM_xmlhttpRequest({
                    method: 'GET',
                    url: `https://softknight.de/generate.php?countButtonClick=true&type=${type}&source=tampermonkey`,
                });
            } catch (error) {
                console.error('Failed to track button click:', error);
            }
        },

        showMessage(message, type = 'info') {
            const messageDiv = document.querySelector('#sk-message');
            if (messageDiv) {
                messageDiv.className = `sk-message sk-${type}`;
                messageDiv.textContent = message;
                // Optional: Message nach 3 Sekunden ausblenden
                setTimeout(() => {
                    messageDiv.textContent = '';
                    messageDiv.className = 'sk-message';
                }, 3000);
            }
        }
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => UI.initialize());
    } else {
        UI.initialize();
    }
})();