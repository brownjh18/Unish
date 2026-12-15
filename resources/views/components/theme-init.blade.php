<script>
    (() => {
        let savedTheme;
        try {
            savedTheme = window.localStorage.getItem('unish-theme') || window.localStorage.getItem('theme');
        } catch (error) {
            savedTheme = null;
        }

        const theme = savedTheme === 'dark' || savedTheme === 'light'
            ? savedTheme
            : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

        document.documentElement.classList.toggle('dark', theme === 'dark');
        document.documentElement.dataset.theme = theme;
    })();
</script>
