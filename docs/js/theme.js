// Thème : par défaut celui du système/navigateur (prefers-color-scheme),
// le choix explicite de l'utilisateur (clic sur le bouton) est sauvegardé dans localStorage.
document.addEventListener('DOMContentLoaded', function () {
    var root = document.documentElement;
    var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: light)') : null;

    function savedTheme() {
        try {
            var t = localStorage.getItem('theme');
            return (t === 'light' || t === 'dark') ? t : null;
        } catch (e) { return null; }
    }

    function systemTheme() {
        return media && media.matches ? 'light' : 'dark';
    }

    root.setAttribute('data-theme', savedTheme() || systemTheme());

    // Suit les changements du système tant que l'utilisateur n'a pas choisi
    if (media) {
        var onChange = function () {
            if (!savedTheme()) root.setAttribute('data-theme', systemTheme());
        };
        if (media.addEventListener) media.addEventListener('change', onChange);
        else if (media.addListener) media.addListener(onChange);
    }

    document.querySelectorAll('.theme-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('theme', next); } catch (e) {}
        });
    });
});
