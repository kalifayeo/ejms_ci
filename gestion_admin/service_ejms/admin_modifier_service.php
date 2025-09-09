<?php
require_once '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID du service invalide.");
}

$id = intval($_GET['id']);

// Récupération des données du service
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = :id");
$stmt->execute([':id' => $id]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    die("Service introuvable.");
}

// Traitement de la mise à jour
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modifier_service'])) {
    $stmt = $pdo->prepare("UPDATE services SET
        titre = :titre,
        description = :description,
        icone = :icone,
        video_presentation = :video_presentation,
        liste_fonctionnalites = :liste_fonctionnalites,
        avantages = :avantages,
        galerie_images = :galerie_images,
        temoignages = :temoignages,
        documents_telechargeables = :documents_telechargeables,
        section_FAQ = :section_FAQ,
        appel_action = :appel_action,
        formulaire_contact_service = :formulaire_contact_service,
        tags = :tags,
        technologies_utilisees = :technologies_utilisees,
        statistiques_impacts = :statistiques_impacts
        WHERE id = :id
    ");

    $stmt->execute([
        ':titre' => $_POST['titre'],
        ':description' => $_POST['description'],
        ':icone' => $_POST['icone'],
        ':video_presentation' => $_POST['video_presentation'],
        ':liste_fonctionnalites' => $_POST['liste_fonctionnalites'],
        ':avantages' => $_POST['avantages'],
        ':galerie_images' => $_POST['galerie_images'],
        ':temoignages' => $_POST['temoignages'],
        ':documents_telechargeables' => $_POST['documents_telechargeables'],
        ':section_FAQ' => $_POST['section_FAQ'],
        ':appel_action' => $_POST['appel_action'],
        ':formulaire_contact_service' => $_POST['formulaire_contact_service'],
        ':tags' => $_POST['tags'],
        ':technologies_utilisees' => $_POST['technologies_utilisees'],
        ':statistiques_impacts' => $_POST['statistiques_impacts'],
        ':id' => $id
    ]);

    echo "<p style='color:green;text-align:center;'>✅ Service mis à jour avec succès !</p>";
    // Actualiser les données après modification
    header("Refresh: 1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Service</title>
    <style>
        body { font-family: Arial; margin: 30px; background: #f7f7f7; }
        form { margin: auto; width: 80%; background: #fff; padding: 20px; border-radius: 8px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px 20px; background: orange; color: white; border: none; cursor: pointer; }
        a.back { display: inline-block; margin-bottom: 20px; color: blue; text-decoration: none; }
    </style>
</head>
<body>

<a class="back" href="admin_enregistre_service.php">← Retour à la liste des services</a>

<h2>✏️ Modifier le service : <?= htmlspecialchars($service['titre']) ?></h2>

<form method="POST">
    <input type="hidden" name="modifier_service" value="1">

    <label>Titre</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($service['titre']) ?>" required>

    <label>Description</label>
    <textarea name="description" rows="4"><?= htmlspecialchars($service['description']) ?></textarea>

    <label>Icône</label>
    <input type="text" name="icone" value="<?= htmlspecialchars($service['icone']) ?>">

    <label>Vidéo de présentation</label>
    <input type="text" name="video_presentation" value="<?= htmlspecialchars($service['video_presentation']) ?>">

    <label>Fonctionnalités</label>
    <textarea name="liste_fonctionnalites"><?= htmlspecialchars($service['liste_fonctionnalites']) ?></textarea>

    <label>Avantages</label>
    <textarea name="avantages"><?= htmlspecialchars($service['avantages']) ?></textarea>

    <label>Galerie (URLs)</label>
    <textarea name="galerie_images"><?= htmlspecialchars($service['galerie_images']) ?></textarea>

    <label>Témoignages</label>
    <textarea name="temoignages"><?= htmlspecialchars($service['temoignages']) ?></textarea>

    <label>Documents téléchargeables</label>
    <textarea name="documents_telechargeables"><?= htmlspecialchars($service['documents_telechargeables']) ?></textarea>

    <label>FAQ</label>
    <textarea name="section_FAQ"><?= htmlspecialchars($service['section_FAQ']) ?></textarea>

    <label>Appel à l’action</label>
    <input type="text" name="appel_action" value="<?= htmlspecialchars($service['appel_action']) ?>">

    <label>Formulaire de contact</label>
    <textarea name="formulaire_contact_service"><?= htmlspecialchars($service['formulaire_contact_service']) ?></textarea>

    <label>Tags</label>
    <input type="text" name="tags" value="<?= htmlspecialchars($service['tags']) ?>">

    <label>Technologies utilisées</label>
    <textarea name="technologies_utilisees"><?= htmlspecialchars($service['technologies_utilisees']) ?></textarea>

    <label>Statistiques / Impacts</label>
    <textarea name="statistiques_impacts"><?= htmlspecialchars($service['statistiques_impacts']) ?></textarea>

    <button type="submit">💾 Mettre à jour</button>
</form>

</body>
</html>
