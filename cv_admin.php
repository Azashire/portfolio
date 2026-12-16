<!DOCTYPE html>
<html lang="fr">
    <?php include "head.php" ?>

    <body>
    <?php include "header.php" ?>
    <?php include "navbar.php" ?>

    <?php
    if (session_status() === PHP_SESSION_NONE) session_start();
    require_once "db.php";

    if (empty($_SESSION['admin_connecte'])) {
        header("Location: login.php");
        exit;
    }

    $erreurs = [];
    $succes  = null;

    $dossierCv = __DIR__ . '/assets/cv/';
    if (!is_dir($dossierCv)) {
        mkdir($dossierCv, 0755, true);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['cv'])) {
        $fichier = $_FILES['cv'];

        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            $erreurs[] = "Erreur lors de l'upload du fichier.";
        } elseif (strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION)) !== 'pdf') {
            $erreurs[] = "Le fichier doit être un PDF.";
        } elseif ($fichier['size'] > 10 * 1024 * 1024) {
            $erreurs[] = "Le fichier dépasse la taille maximale de 10 Mo.";
        }

        if (empty($erreurs)) {

            // Compteur global d'uploads, utilisé pour numéroter les archives
            $pdo->exec("INSERT IGNORE INTO cv_compteur (id, valeur) VALUES (1, 0)");
            $pdo->exec("UPDATE cv_compteur SET valeur = valeur + 1 WHERE id = 1");
            $numeroUpload = (int) $pdo->query("SELECT valeur FROM cv_compteur WHERE id = 1")->fetchColumn();

            $nomOriginal = basename($fichier['name']);
            $nomFichier  = 'cv_' . $numeroUpload . '_' . uniqid() . '.pdf';
            $cheminDest  = $dossierCv . $nomFichier;

            if (move_uploaded_file($fichier['tmp_name'], $cheminDest)) {

                // Le CV actuel (s'il existe) devient une archive avant d'être remplacé
                $ancienCv = $pdo->query("SELECT * FROM cv_actuel WHERE id = 1")->fetch();

                if ($ancienCv) {
                    $stmt = $pdo->prepare("
                        INSERT INTO cv_archives (nom_original, nom_fichier, numero_upload, date_upload)
                        VALUES (:nom_original, :nom_fichier, :numero_upload, :date_upload)
                    ");
                    $stmt->execute([
                        'nom_original'  => $ancienCv['nom_original'],
                        'nom_fichier'   => $ancienCv['nom_fichier'],
                        'numero_upload' => $ancienCv['numero_upload'],
                        'date_upload'   => $ancienCv['date_upload'],
                    ]);
                }

                $stmt = $pdo->prepare("
                    INSERT INTO cv_actuel (id, nom_original, nom_fichier, numero_upload, date_upload)
                    VALUES (1, :nom_original, :nom_fichier, :numero_upload, NOW())
                    ON DUPLICATE KEY UPDATE
                        nom_original  = VALUES(nom_original),
                        nom_fichier   = VALUES(nom_fichier),
                        numero_upload = VALUES(numero_upload),
                        date_upload   = VALUES(date_upload)
                ");
                $stmt->execute([
                    'nom_original'  => $nomOriginal,
                    'nom_fichier'   => $nomFichier,
                    'numero_upload' => $numeroUpload,
                ]);

                $succes = "Le CV a été mis à jour avec succès.";

            } else {
                $erreurs[] = "Impossible d'enregistrer le fichier sur le serveur.";
            }
        }
    }

    $cvActuel   = $pdo->query("SELECT * FROM cv_actuel WHERE id = 1")->fetch();
    $cvArchives = $pdo->query("SELECT * FROM cv_archives ORDER BY numero_upload DESC")->fetchAll();
    ?>

	<div class="cvBody">

		<section class="cvSection">
			<h3>Mettre à jour le CV</h3>

			<?php if ($succes): ?>
				<p class="succes"><?= htmlspecialchars($succes) ?></p>
			<?php endif; ?>

			<?php if (!empty($erreurs)): ?>
				<div class="erreurs">
					<?php foreach ($erreurs as $e): ?>
						<p><?= htmlspecialchars($e) ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

            <form action="cv_admin" method="post" enctype="multipart/form-data" class="ajouterFormSection">				<div class="champFormulaire">
					<label for="cv">Nouveau CV (PDF)</label>
					<input class="inputFichier" type="file" id="cv" name="cv" accept="application/pdf" required>
				</div>
				<button class="btnSubmit" type="submit">Mettre en ligne</button>
			</form>
		</section>

		<?php if ($cvActuel): ?>
			<section class="cvSection">
				<h3>CV actuel</h3>
				<a class="redirect" href="telecharger_cv.php?fichier=<?= urlencode($cvActuel['nom_fichier']) ?>">Télécharger le CV (PDF)</a>
				<div class="cvApercu">
					<iframe src="assets/cv/<?= htmlspecialchars($cvActuel['nom_fichier']) ?>" title="Aperçu du CV"></iframe>
				</div>
			</section>
		<?php endif; ?>

		<section class="cvSection">
			<h3>Archives des CV précédents</h3>
			<?php if (!empty($cvArchives)): ?>
				<div class="cvArchivesListe">
					<?php foreach ($cvArchives as $archive):
						$nomAffiche = pathinfo($archive['nom_original'], PATHINFO_FILENAME) . '_' . $archive['numero_upload'];
					?>
						<a class="btnArchiveCv" href="telecharger_cv.php?fichier=<?= urlencode($archive['nom_fichier']) ?>">
							<?= htmlspecialchars($nomAffiche) ?>.pdf
						</a>
					<?php endforeach; ?>
				</div>
			<?php else: ?>
				<p class="aucunTag">Aucune archive pour le moment.</p>
			<?php endif; ?>
		</section>

	</div>

    <?php include "footer.php" ?>
    </body>

</html>
