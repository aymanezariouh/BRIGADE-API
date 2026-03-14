(function () {
    function init() {
        const landingRoot = document.querySelector('.landing');
        if (!landingRoot) return;

        const storageKey = 'landing_theme';
        const html = document.documentElement;

        function setTheme(theme) {
            if (theme !== 'light' && theme !== 'dark') return;
            html.setAttribute('data-theme', theme);
            try {
                localStorage.setItem(storageKey, theme);
            } catch {
                // ignore
            }
            updateThemeToggle(theme);
        }

        function getTheme() {
            try {
                const stored = localStorage.getItem(storageKey);
                if (stored === 'light' || stored === 'dark') return stored;
            } catch {
                // ignore
            }
            return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }

        function updateThemeToggle(theme) {
            const toggle = document.querySelector('[data-theme-toggle]');
            if (!toggle) return;
            const label = theme === 'dark' ? 'Mode clair' : 'Mode sombre';
            toggle.setAttribute('aria-label', label);
            toggle.setAttribute('title', label);
            toggle.dataset.theme = theme;
        }

        function showToast(message) {
            const toast = document.getElementById('landing-toast');
            if (!toast) return;

            toast.textContent = message;
            toast.classList.add('is-visible');

            window.clearTimeout(showToast._t);
            showToast._t = window.setTimeout(() => toast.classList.remove('is-visible'), 1200);
        }

        const initialTheme = getTheme();
        html.setAttribute('data-theme', initialTheme);
        updateThemeToggle(initialTheme);

        document.addEventListener('click', async (event) => {
            const themeToggle = event.target.closest('[data-theme-toggle]');
            if (themeToggle) {
                const current = html.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
                setTheme(current === 'dark' ? 'light' : 'dark');
                showToast(current === 'dark' ? 'Mode clair' : 'Mode sombre');
                return;
            }

            const copyButton = event.target.closest('[data-copy]');
            if (!copyButton) return;

            const value = copyButton.getAttribute('data-copy') ?? '';
            if (!value) return;

            try {
                await navigator.clipboard.writeText(value);
                showToast('Copié');
            } catch {
                const textarea = document.createElement('textarea');
                textarea.value = value;
                textarea.setAttribute('readonly', 'readonly');
                textarea.style.position = 'fixed';
                textarea.style.top = '-1000px';
                textarea.style.left = '-1000px';
                document.body.appendChild(textarea);
                textarea.select();
                try {
                    document.execCommand('copy');
                    showToast('Copié');
                } catch {
                    showToast('Impossible de copier');
                } finally {
                    document.body.removeChild(textarea);
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
        return;
    }

    init();
})();
