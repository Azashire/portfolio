document.addEventListener('DOMContentLoaded', function () {

    const burgerBtn = document.getElementById('burgerBtn');
    const navLinks  = document.getElementById('navLinks');

    if (!burgerBtn || !navLinks) return;

    function basculerMenu() {
        const estOuvert = navLinks.classList.toggle('navLinksOuvert');
        burgerBtn.classList.toggle('burgerBtnActif', estOuvert);
        burgerBtn.setAttribute('aria-expanded', estOuvert ? 'true' : 'false');
    }

    burgerBtn.addEventListener('click', basculerMenu);

    // Ferme le menu automatiquement quand on clique sur un lien
    navLinks.querySelectorAll('a').forEach(function (lien) {
        lien.addEventListener('click', function () {
            navLinks.classList.remove('navLinksOuvert');
            burgerBtn.classList.remove('burgerBtnActif');
            burgerBtn.setAttribute('aria-expanded', 'false');
        });
    });

});
