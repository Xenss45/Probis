<script>
    (() => {
        const storageKey = 'sim-leads-pmb-theme';
        const root = document.documentElement;
        const syncThemeControls = () => {
            const isDark = root.dataset.theme === 'dark';
            document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
                const nextTheme = isDark ? 'terang' : 'gelap';
                button.setAttribute('aria-label', `Aktifkan mode ${nextTheme}`);
                button.setAttribute('title', `Aktifkan mode ${nextTheme}`);
            });

            const themeColor = document.querySelector('meta[name="theme-color"]');
            themeColor?.setAttribute('content', isDark ? '#0b1220' : '#f6f8fc');
        };

        try {
            root.dataset.theme = localStorage.getItem(storageKey) === 'dark' ? 'dark' : 'light';
        } catch (error) {
            root.dataset.theme = 'light';
            console.warn('Preferensi tema tidak dapat dibaca dari penyimpanan lokal.', error);
        }

        document.addEventListener('DOMContentLoaded', syncThemeControls, { once: true });
        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Element) || !event.target.closest('[data-theme-toggle]')) return;

            root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            syncThemeControls();

            try {
                localStorage.setItem(storageKey, root.dataset.theme);
            } catch (error) {
                console.warn('Preferensi tema tidak dapat disimpan.', error);
            }
        });
    })();
</script>
