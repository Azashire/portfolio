<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav>
    <button class="themeBtn" id="themeBtn" type="button" aria-label="Changer de mode" title="Changer de mode">
        <i class="bi bi-sun-fill"></i>
        <i class="bi bi-moon-fill"></i>
    </button>
    <button class="burgerBtn" id="burgerBtn" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="navLinks">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <ul id="navLinks">
        <li><a href="index">Accueil</a></li>
        <li><a href="projects">Projets</a></li>
        <li><a href="cv">CV</a></li>
        <li><a href="contact">Contact</a></li>
        <?php if (!empty($_SESSION['admin_connecte'])): ?>
            <li class="navSeparateur"><p>    ||||||     </p></li>
            <li><a href="ajouter_projet">Ajouter Projets</a></li>
            <li><a href="gerer_tags">Tags</a></li>
            <li><a href="cv_admin">Importer CV</a></li>
            <li><a href="logout">Déconnexion</a></li>
        <?php endif; ?>
    </ul>
</nav>
<script src="assets/js/navbar.js"></script>
<script src="assets/js/theme.js"></script>
