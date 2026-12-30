// form.js

class WorkshopFormHandler {
    constructor() {
        // Wichtige DOM-Elemente
        this.form = document.getElementById('collectionForm');
        this.urlInput = document.getElementById('collectionURL');
        this.infoFeedback = document.getElementById('infoFeedback');
        this.errorFeedback = document.getElementById('errorFeedback');
        this.commandsDiv = document.getElementById('extractedModIdsAndCommands');
        this.commandsTextarea = document.getElementById('downloadCommands');
        this.accountInput = document.getElementById('steamAccount');
        this.accountError = document.getElementById('steamAccountError');
        this.accountNote = document.getElementById('accountNote');
        this.script = ''; // as the server sent it, with the anonymous login

        // Korrekter Basispfad (Seite liegt in /pages/)
        this.baseUrl = document.location.pathname.includes('/pages/') ? '..' : '.';

        // Konfiguration
        this.debounceTimeout = null;
        this.debounceDelay = 300; // Millisekunden

        this.initialize();
    }

    initialize() {
        // Prüfe ob alle notwendigen Elemente existieren
        if (!this.form || !this.urlInput || !this.commandsDiv) {
            return; // Nicht auf der Generator-Seite
        }

        this.form.addEventListener('submit', (event) => {
            event.preventDefault();
            this.handleSubmit();
        });

        // Live-Validierung während der Eingabe
        this.urlInput.addEventListener('input', () => {
            this.debounceValidation();
        });

        // Also changes a script that is already there
        this.accountInput.addEventListener('input', () => {
            this.validateAccount();
            this.renderCommands();
        });

        this.initializeTooltip();

        // Download- und Copy-Buttons
        const downloadButton = this.commandsDiv.querySelector('button:first-of-type');
        const copyButton = this.commandsDiv.querySelector('button:last-of-type');

        if (downloadButton) {
            downloadButton.addEventListener('click', () => this.downloadCommands());
        }
        if (copyButton) {
            copyButton.addEventListener('click', () => this.copyCommands());
        }
    }

    debounceValidation() {
        clearTimeout(this.debounceTimeout);
        this.debounceTimeout = setTimeout(() => {
            this.validateEntries(this.urlInput.value);
        }, this.debounceDelay);
    }

    // Same rules as extractWorkshopId() in generate.php
    isWorkshopEntry(entry) {
        return /^[1-9]\d{0,19}$/.test(entry) ||
            /^(?:https?:\/\/)?(?:www\.)?steamcommunity\.com\/(?:sharedfiles|workshop)\/filedetails\/?\?(?:[^#]*&)?id=[1-9]\d{0,19}(?:[&#].*)?$/i.test(entry);
    }

    validateEntries(text) {
        this.clearFeedback();

        const entries = text.split(/[\s,;]+/).filter(Boolean);
        if (entries.length === 0) {
            this.showTooltip('Please enter a Steam Workshop link or ID');
            return false;
        }

        // Single wrong entries are skipped and named by the server
        if (!entries.some((entry) => this.isWorkshopEntry(entry))) {
            this.showTooltip('No Workshop link or ID found. Example: https://steamcommunity.com/sharedfiles/filedetails/?id=123456789');
            return false;
        }

        this.hideTooltip();
        return true;
    }

    /**
     * The account name goes into the script here in the browser and is never
     * sent to the server. Only a name fits this pattern (the same one as in
     * the Workshop Manager), so nothing else can end up in a script line.
     */
    validateAccount() {
        const account = this.accountInput.value.trim();
        const valid = account === '' || /^[A-Za-z0-9_]{2,64}$/.test(account);
        this.accountError.textContent = valid ? '' :
            'This is not a Steam account name. Use the name you sign in to Steam with, not your e-mail address or display name.';
        this.accountError.style.display = valid ? 'none' : 'block';
        this.accountInput.setAttribute('aria-invalid', String(!valid));
        return valid;
    }

    /** Shows the script from the server, signed in with the account if one is entered. */
    renderCommands() {
        if (!this.script) return;

        const valid = this.validateAccount();
        const account = this.accountInput.value.trim();
        let script = valid ? this.script : '';
        if (valid && account) {
            // SteamCMD has to be allowed to ask for the password
            script = script
                .replace(/^login anonymous$/m, `login ${account}`)
                .replace(/^@NoPromptForPassword 1$/m, '@NoPromptForPassword 0');
        }
        this.commandsTextarea.value = script;
        this.accountNote.style.display = valid && account ? 'block' : 'none';
    }

    async handleSubmit() {
        try {
            if (!this.validateEntries(this.urlInput.value)) {
                return;
            }
            if (!this.validateAccount()) {
                this.accountInput.focus();
                return;
            }

            this.showLoading();

            const response = await this.sendRequest();

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.error) {
                throw new Error(data.error);
            }

            this.handleSuccess(data);

        } catch (error) {
            this.handleError(error);
        } finally {
            this.hideLoading();
        }
    }

    async sendRequest() {
        const formData = new FormData();
        formData.append('collectionURL', this.urlInput.value);

        return fetch(`${this.baseUrl}/generate.php`, {
            method: 'POST',
            body: formData
        });
    }

    handleSuccess(data) {
        if (data.downloadCommands) {
            this.script = data.downloadCommands;
            this.renderCommands();
            this.commandsDiv.style.display = 'block';

            if (data.warning) {
                this.showInfo(data.warning);
            } else {
                this.showInfo('Ready for the next one! 👍');
            }

            this.commandsDiv.scrollIntoView({ behavior: 'smooth' });
        }
    }

    handleError(error) {
        console.error('Command generation failed:', error);
        this.showError(error.message || 'Something went wrong. Please try again.');
    }

    showLoading() {
        this.form.classList.add('loading');
        this.urlInput.disabled = true;
        this.showInfo('Processing your request...');
    }

    hideLoading() {
        this.form.classList.remove('loading');
        this.urlInput.disabled = false;
    }

    showError(message) {
        if (this.errorFeedback) {
            this.errorFeedback.innerHTML = '';
            const div = document.createElement('div');
            div.className = 'error-message';
            div.textContent = message;
            this.errorFeedback.appendChild(div);
        }
    }

    showInfo(message) {
        if (this.infoFeedback) {
            this.infoFeedback.innerHTML = '';
            const div = document.createElement('div');
            div.className = 'info-message';
            div.textContent = message;
            this.infoFeedback.appendChild(div);
        }
    }

    clearFeedback() {
        if (this.infoFeedback) this.infoFeedback.innerHTML = '';
        if (this.errorFeedback) this.errorFeedback.innerHTML = '';
        this.hideTooltip();
    }

    showTooltip(message) {
        if (this.tooltip) {
            this.tooltip.textContent = message;
            this.tooltip.style.display = 'block';
        }
    }

    hideTooltip() {
        if (this.tooltip) {
            this.tooltip.style.display = 'none';
        }
    }

    initializeTooltip() {
        const tooltip = document.createElement('div');
        tooltip.className = 'url-tooltip';
        tooltip.style.display = 'none';
        this.urlInput.parentNode.appendChild(tooltip);
        this.tooltip = tooltip;
    }

    async downloadCommands() {
        if (!this.commandsTextarea || !this.commandsTextarea.value.trim()) {
            this.showMessage('No commands to download', 'error');
            return;
        }

        try {
            const blob = new Blob([this.commandsTextarea.value], {
                type: 'text/plain;charset=utf-8'
            });

            const url = window.URL.createObjectURL(blob);
            const downloadLink = document.createElement('a');

            downloadLink.href = url;
            downloadLink.download = 'steamcmd_commands.txt';

            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            window.URL.revokeObjectURL(url);

            await this.countButtonClick('download');
            this.showMessage('Commands downloaded successfully!', 'success');

        } catch (error) {
            console.error('Download error:', error);
            this.showMessage('Download failed. Please try again.', 'error');
        }
    }

    async copyCommands() {
        if (!this.commandsTextarea || !this.commandsTextarea.value.trim()) {
            this.showMessage('No commands to copy', 'error');
            return;
        }

        try {
            await navigator.clipboard.writeText(this.commandsTextarea.value);
            this.showMessage('Commands copied to clipboard!', 'success');
            await this.countButtonClick('clipboard');
        } catch (error) {
            console.error('Copy error:', error);
            this.showMessage('Failed to copy commands. Please try again.', 'error');
        }
    }

    async countButtonClick(type = 'download') {
        try {
            const response = await fetch(`${this.baseUrl}/generate.php?countButtonClick=true&type=${type}&source=web`);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
        } catch (error) {
            console.error('Error counting click:', error);
        }
    }

    showMessage(message, type = 'info') {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message message-${type}`;
        messageDiv.textContent = message;

        const container = this.commandsDiv;
        container.insertBefore(messageDiv, container.firstChild);

        setTimeout(() => messageDiv.remove(), 3000);
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new WorkshopFormHandler();
});
