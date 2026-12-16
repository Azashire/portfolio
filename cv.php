<!DOCTYPE html>
<html lang="fr">
    <?php include "head.php" ?>

    <body>
    <?php include "header.php" ?>
    <?php include "navbar.php" ?>

    <?php
    require_once "db.php";
    $cvActuel = $pdo->query("SELECT * FROM cv_actuel WHERE id = 1")->fetch();
    ?>

	<div class="cvBody">

		<?php if ($cvActuel): ?>
			<section class="cvSection">
				<h3>Mon CV</h3>
				<a class="redirect" href="telecharger_cv.php?fichier=<?= urlencode($cvActuel['nom_fichier']) ?>">Télécharger le CV (PDF)</a>
				<div class="cvApercu">
					<iframe src="assets/cv/<?= htmlspecialchars($cvActuel['nom_fichier']) ?>" title="Aperçu du CV"></iframe>
				</div>
			</section>
		<?php else: ?>
			<section class="cvSection">
				<p>Aucun CV n'est disponible pour le moment.</p>
			</section>
		<?php endif; ?>

	</div>

    <?php include "footer.php" ?>
    </body>

</html>
