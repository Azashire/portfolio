<?php
/*
    Enregistre le PDF envoyé par le champ "pdf" d'un formulaire de projet.
    Renvoie son chemin relatif, ou null si aucun fichier n'a été envoyé ou en
    cas de problème (le message est alors ajouté à $erreurs).
*/
function enregistrerPdf(array &$erreurs): ?string
{
    $fichier = $_FILES['pdf'] ?? null;

    if ($fichier === null || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        $erreurs[] = 'Erreur lors de l\'upload du PDF (code ' . $fichier['error'] . ').';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    if ($finfo->file($fichier['tmp_name']) !== 'application/pdf') {
        $erreurs[] = 'Le document doit être un fichier PDF.';
        return null;
    }

    // 20 Mo maximum
    if ($fichier['size'] > 20 * 1024 * 1024) {
        $erreurs[] = 'Le PDF ne doit pas dépasser 20 Mo.';
        return null;
    }

    $dossierDest = __DIR__ . '/uploads/';
    if (!is_dir($dossierDest)) {
        mkdir($dossierDest, 0755, true);
    }

    $chemin = 'uploads/' . uniqid('projet_', true) . '.pdf';
    if (!move_uploaded_file($fichier['tmp_name'], __DIR__ . '/' . $chemin)) {
        $erreurs[] = 'Impossible de déplacer le PDF. Vérifie les permissions du dossier uploads/.';
        return null;
    }

    return $chemin;
}
