document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const toggleButtons = document.querySelectorAll('.theme-toggle');

    const applyTheme = (theme) => {
        const selectedTheme = theme === 'dark' ? 'dark' : 'light';
        body.setAttribute('data-theme', selectedTheme);
        localStorage.setItem('theme', selectedTheme);

        toggleButtons.forEach((button) => {
            button.textContent = selectedTheme === 'dark' ? 'Thème clair' : 'Thème sombre';
        });
    };

    const currentTheme = localStorage.getItem('theme') || 'light';
    applyTheme(currentTheme);

    toggleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const nextTheme = body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme);
        });
    });
});
