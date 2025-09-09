<?php
require_once '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$modification = false;
$message = '';

// Si un ID est passé, on récupère les infos
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM nos_realisation WHERE id = ?");
    $stmt->execute([$id]);
    $realisation = $stmt->fetch();

    if ($realisation) {
        $modification = true;
    } else {
        $message = "Réalisation non trouvée.";
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les champs du formulaire
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    $client = $_POST['client'] ?? '';
    $image_couverture = $_POST['image_couverture'] ?? '';
    $galerie_images = $_POST['galerie_images'] ?? '';
    $technologies_utilisees = $_POST['technologies_utilisees'] ?? '';
    $video_presentation = $_POST['video_presentation'] ?? '';
    $lien_projet = $_POST['lien_projet'] ?? '';
    $temoignage_client = $_POST['temoignage_client'] ?? '';
    $statistiques_resultats = $_POST['statistiques_resultats'] ?? '';
    $tags = $_POST['tags'] ?? '';
    $pdf_presentation = $_POST['pdf_presentation'] ?? '';
    $status_publication = $_POST['status_publication'] ?? '';
    $ordre_affichage = intval($_POST['ordre_affichage'] ?? 0);
    $icone = $_POST['icone'] ?? '';
    $date_creation = $_POST['date_creation'] ?? date('Y-m-d');

    if ($modification) {
        // Mise à jour
        $stmt = $pdo->prepare("UPDATE nos_realisation SET titre=?, description=?, categorie=?, client=?, image_couverture=?, galerie_images=?, technologies_utilisees=?, video_presentation=?, lien_projet=?, temoignage_client=?, statistiques_resultats=?, tags=?, pdf_presentation=?, status_publication=?, ordre_affichage=?, updated_at=NOW(), icone=?, date_creation=? WHERE id=?");
        $stmt->execute([
            $titre, $description, $categorie, $client, $image_couverture, $galerie_images, $technologies_utilisees, $video_presentation, $lien_projet, $temoignage_client, $statistiques_resultats, $tags, $pdf_presentation, $status_publication, $ordre_affichage, $icone, $date_creation, $id
        ]);
        $message = "✅ Réalisation mise à jour avec succès.";
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO nos_realisation (titre, description, categorie, client, image_couverture, galerie_images, technologies_utilisees, video_presentation, lien_projet, temoignage_client, statistiques_resultats, tags, pdf_presentation, status_publication, ordre_affichage, created_at, updated_at, icone, date_creation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), ?, ?)");
        $stmt->execute([
            $titre, $description, $categorie, $client, $image_couverture, $galerie_images, $technologies_utilisees, $video_presentation, $lien_projet, $temoignage_client, $statistiques_resultats, $tags, $pdf_presentation, $status_publication, $ordre_affichage, $icone, $date_creation
        ]);
        $message = "✅ Réalisation ajoutée avec succès.";
    }

    header('Location: admin_liste_realisation.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $modification ? 'Modifier' : 'Ajouter' ?> une Réalisation</title>
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>
    <h1><?= $modification ? '✏️ Modifier' : '➕ Ajouter' ?> une Réalisation</h1>

    <?php if ($message): ?>
        <p style="color:green"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Titre :</label><br>
        <input type="text" name="titre" value="<?= $realisation['titre'] ?? '' ?>" required><br><br>

        <label>Description :</label><br>
        <textarea name="description" rows="4"><?= $realisation['description'] ?? '' ?></textarea><br><br>

        <label>Catégorie :</label><br>
        <input type="text" name="categorie" value="<?= $realisation['categorie'] ?? '' ?>"><br><br>

        <label>Client :</label><br>
        <input type="text" name="client" value="<?= $realisation['client'] ?? '' ?>"><br><br>

        <label>Image couverture (URL) :</label><br>
        <input type="text" name="image_couverture" value="<?= $realisation['image_couverture'] ?? '' ?>"><br><br>

        <label>Galerie images (URLs séparées par virgules) :</label><br>
        <input type="text" name="galerie_images" value="<?= $realisation['galerie_images'] ?? '' ?>"><br><br>

        <label>Technologies utilisées :</label><br>
        <input type="text" name="technologies_utilisees" value="<?= $realisation['technologies_utilisees'] ?? '' ?>"><br><br>

        <label>Vidéo de présentation (URL) :</label><br>
        <input type="text" name="video_presentation" value="<?= $realisation['video_presentation'] ?? '' ?>"><br><br>

        <label>Lien vers le projet :</label><br>
        <input type="text" name="lien_projet" value="<?= $realisation['lien_projet'] ?? '' ?>"><br><br>

        <label>Témoignage client :</label><br>
        <textarea name="temoignage_client"><?= $realisation['temoignage_client'] ?? '' ?></textarea><br><br>

        <label>Statistiques :</label><br>
        <input type="text" name="statistiques_resultats" value="<?= $realisation['statistiques_resultats'] ?? '' ?>"><br><br>

        <label>Tags :</label><br>
        <input type="text" name="tags" value="<?= $realisation['tags'] ?? '' ?>"><br><br>

        <label>PDF de présentation (URL) :</label><br>
        <input type="text" name="pdf_presentation" value="<?= $realisation['pdf_presentation'] ?? '' ?>"><br><br>

        <label>Status (Publié / Brouillon) :</label><br>
        <input type="text" name="status_publication" value="<?= $realisation['status_publication'] ?? '' ?>"><br><br>

        <label>Ordre d'affichage :</label><br>
        <input type="number" name="ordre_affichage" value="<?= $realisation['ordre_affichage'] ?? 0 ?>"><br><br>

        <label>Icône (URL) :</label><br>
        <input type="text" name="icone" value="<?= $realisation['icone'] ?? '' ?>"><br><br>

        <label>Date création :</label><br>
        <input type="date" name="date_creation" value="<?= $realisation['date_creation'] ?? date('Y-m-d') ?>"><br><br>

        <button type="submit"><?= $modification ? '💾 Mettre à jour' : '💾 Enregistrer' ?></button>
    </form>

    <p><a href="admin_liste_realisation.php">⬅️ Retour à la liste</a></p>
</body>
</html>
