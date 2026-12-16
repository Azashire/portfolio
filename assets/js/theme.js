document.addEventListener('DOMContentLoaded', function () {

    const racine   = document.documentElement;
    const themeBtn = document.getElementById('themeBtn');

    if (!themeBtn) return;

    function majLibelle() {
        const libelle = racine.dataset.theme === 'light' ? 'Passer en mode sombre' : 'Passer en mode clair';
        themeBtn.setAttribute('aria-label', libelle);
        themeBtn.title = libelle;
    }

    themeBtn.addEventListener('click', function () {
        racine.dataset.theme = racine.dataset.theme === 'light' ? 'dark' : 'light';
        /* Le stockage peut être bloqué par le navigateur : le bouton marche quand même */
        try { localStorage.setItem('theme', racine.dataset.theme); } catch (e) {}
        majLibelle();
    });

    majLibelle();

});
