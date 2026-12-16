<?php
$dossierCv = __DIR__ . '/assets/cv/';
$fichier   = basename($_GET['fichier'] ?? '');
$chemin    = $dossierCv . $fichier;

if ($fichier === '' || !is_file($chemin) || pathinfo($chemin, PATHINFO_EXTENSION) !== 'pdf') {
    http_response_code(404);
    exit("Fichier introuvable.");
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $fichier . '"');
header('Content-Length: ' . filesize($chemin));
readfile($chemin);
exit;
