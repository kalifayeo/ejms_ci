<?php
// Sécuriser l'accès au fichier
if (isset($_GET['file'])) {
    $fileName = basename($_GET['file']); // Supprime tout chemin
    $baseDir = realpath(__DIR__ . '/../admin&photo&video&b/uploads/brochures');

    $filePath = realpath($baseDir . '/' . $fileName); // Chemin complet et sécurisé

    // Vérifie que le fichier existe et qu'il est bien dans le bon dossier
    if ($filePath !== false && strpos($filePath, $baseDir) === 0 && file_exists($filePath)) {
        // Envoie les en-têtes pour forcer le téléchargement
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Expires: 0');

        // Vide les tampons de sortie et lit le fichier
        flush();
        readfile($filePath);
        exit;
    } else {
        echo "❌ Fichier introuvable ou accès interdit.";
    }
} else {
    echo "❌ Aucun fichier spécifié.";
}
?>
