<?php
require_once '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$modification = false;
$message = '';

// Fonction pour uploader un fichier
function uploadFile($fileInput, $targetDir) {
    if (!empty($_FILES[$fileInput]['name'])) {
        $fileName = time() . '_' . basename($_FILES[$fileInput]['name']);
        $targetPath = $targetDir . $fileName;

        // Créer le dossier si besoin
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $targetPath)) {
            return $targetPath;
        }
    }
    return '';
}

// Récupération pour modification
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

// Traitement formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $categorie = $_POST['categorie'] ?? '';
    $client = $_POST['client'] ?? '';
    $technologies_utilisees = $_POST['technologies_utilisees'] ?? '';
    $lien_projet = $_POST['lien_projet'] ?? '';
    $temoignage_client = $_POST['temoignage_client'] ?? '';
    $statistiques_resultats = $_POST['statistiques_resultats'] ?? '';
    $tags = $_POST['tags'] ?? '';
    $status_publication = $_POST['status_publication'] ?? '';
    $ordre_affichage = intval($_POST['ordre_affichage'] ?? 0);
    $date_creation = $_POST['date_creation'] ?? date('Y-m-d');

    // Upload des fichiers
    $image_couverture = uploadFile('image_couverture', 'nos_realisation/uploads/images/');
    $video_presentation = uploadFile('video_presentation', 'nos_realisation/uploads/videos/');
    $pdf_presentation = uploadFile('pdf_presentation', 'nos_realisation/uploads/pdfs/');
    $icone = uploadFile('icone', 'nos_realisation/uploads/icones/');

    // En modification, conserver les anciens fichiers si aucun nouveau n'est envoyé
    if ($modification) {
        if (!$image_couverture) $image_couverture = $realisation['image_couverture'];
        if (!$video_presentation) $video_presentation = $realisation['video_presentation'];
        if (!$pdf_presentation) $pdf_presentation = $realisation['pdf_presentation'];
        if (!$icone) $icone = $realisation['icone'];
    }

    if ($modification) {
        $stmt = $pdo->prepare("UPDATE nos_realisation SET titre=?, description=?, categorie=?, client=?, image_couverture=?, technologies_utilisees=?, video_presentation=?, lien_projet=?, temoignage_client=?, statistiques_resultats=?, tags=?, pdf_presentation=?, status_publication=?, ordre_affichage=?, updated_at=NOW(), icone=?, date_creation=? WHERE id=?");
        $stmt->execute([$titre, $description, $categorie, $client, $image_couverture, $technologies_utilisees, $video_presentation, $lien_projet, $temoignage_client, $statistiques_resultats, $tags, $pdf_presentation, $status_publication, $ordre_affichage, $icone, $date_creation, $id]);
        $message = "✅ Réalisation mise à jour avec succès.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO nos_realisation (titre, description, categorie, client, image_couverture, technologies_utilisees, video_presentation, lien_projet, temoignage_client, statistiques_resultats, tags, pdf_presentation, status_publication, ordre_affichage, created_at, updated_at, icone, date_creation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), ?, ?)");
        $stmt->execute([$titre, $description, $categorie, $client, $image_couverture, $technologies_utilisees, $video_presentation, $lien_projet, $temoignage_client, $statistiques_resultats, $tags, $pdf_presentation, $status_publication, $ordre_affichage, $icone, $date_creation]);
        $message = "✅ Réalisation ajoutée avec succès.";
    }
}
?>

<h1><?= $modification ? '✏️ Modifier' : '➕ Ajouter' ?> une Réalisation</h1>

<?php if ($message): ?>
    <p><?= $message ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label>
    <input type="text" name="titre" value="<?= $realisation['titre'] ?? '' ?>" required>

    <label>Description :</label>
    <textarea name="description"><?= $realisation['description'] ?? '' ?></textarea>

    <label>Catégorie :</label>
    <input type="text" name="categorie" value="<?= $realisation['categorie'] ?? '' ?>">

    <label>Client :</label>
    <input type="text" name="client" value="<?= $realisation['client'] ?? '' ?>">

    <label>Image couverture :</label>
    <input type="file" name="image_couverture">

    <label>Technologies utilisées :</label>
    <input type="text" name="technologies_utilisees" value="<?= $realisation['technologies_utilisees'] ?? '' ?>">

    <label>Vidéo de présentation :</label>
    <input type="file" name="video_presentation">

    <label>Lien vers le projet :</label>
    <input type="text" name="lien_projet" value="<?= $realisation['lien_projet'] ?? '' ?>">

    <label>Témoignage client :</label>
    <textarea name="temoignage_client"><?= $realisation['temoignage_client'] ?? '' ?></textarea>

    <label>Statistiques :</label>
    <input type="text" name="statistiques_resultats" value="<?= $realisation['statistiques_resultats'] ?? '' ?>">

    <label>Tags :</label>
    <input type="text" name="tags" value="<?= $realisation['tags'] ?? '' ?>">

    <label>PDF de présentation :</label>
    <input type="file" name="pdf_presentation">

    <label>Status (Publié / Brouillon) :</label>
    <input type="text" name="status_publication" value="<?= $realisation['status_publication'] ?? '' ?>">

    <label>Ordre d'affichage :</label>
    <input type="number" name="ordre_affichage" value="<?= $realisation['ordre_affichage'] ?? 0 ?>">

    <label>Icône :</label>
    <input type="file" name="icone">

    <label>Date création :</label>
    <input type="date" name="date_creation" value="<?= $realisation['date_creation'] ?? date('Y-m-d') ?>">

    <button type="submit"><?= $modification ? '💾 Mettre à jour' : '💾 Enregistrer' ?></button>
</form>

<p><a href="admin.php?page=nos_realisation/admin_liste_realisation">⬅️ Retour à la liste des réalisations</a></p>
