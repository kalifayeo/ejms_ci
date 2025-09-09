<?php
require_once '../../includes/db.php';

$editMode = false;
$data = [
    'id' => '',
    'nom_entreprise' => '',
    'slogan' => '',
    'presentation' => '',
    'logo' => '',
    'date_creation' => '',
    'vision' => '',
    'mission' => '',
    'valeurs' => '',
    'image_presentation' => '',
];

// Chargement des données si modification
if (isset($_GET['id'])) {
    $editMode = true;
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM a_propos WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_entreprise = $_POST['nom_entreprise'];
    $slogan = $_POST['slogan'];
    $presentation = $_POST['presentation'];
    $date_creation = $_POST['date_creation'];
    $vision = $_POST['vision'];
    $mission = $_POST['mission'];
    $valeurs = $_POST['valeurs'];

    // Gestion du logo
    $logo = $data['logo'] ?? '';
    if (!empty($_FILES['logo']['name'])) {
        $logo = time() . '_' . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], 'uploads/' . $logo);
    }

    // Gestion de l’image de présentation
    $image_presentation = $data['image_presentation'] ?? '';
    if (!empty($_FILES['image_presentation']['name'])) {
        $image_presentation = time() . '_' . $_FILES['image_presentation']['name'];
        move_uploaded_file($_FILES['image_presentation']['tmp_name'], 'uploads/' . $image_presentation);
    }

    if ($editMode) {
        // Mise à jour
        $stmt = $pdo->prepare("UPDATE a_propos SET nom_entreprise=?, slogan=?, presentation=?, logo=?, date_creation=?, vision=?, mission=?, valeurs=?, image_presentation=? WHERE id=?");
        $stmt->execute([$nom_entreprise, $slogan, $presentation, $logo, $date_creation, $vision, $mission, $valeurs, $image_presentation, $_GET['id']]);
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO a_propos (nom_entreprise, slogan, presentation, logo, date_creation, vision, mission, valeurs, image_presentation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom_entreprise, $slogan, $presentation, $logo, $date_creation, $vision, $mission, $valeurs, $image_presentation]);
    }

    header('Location: admin_liste_apropos.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $editMode ? "Modifier" : "Ajouter" ?> À Propos</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<h1><?= $editMode ? "✏️ Modifier" : "➕ Ajouter" ?> un contenu pour la page À Propos</h1>

<form method="post" enctype="multipart/form-data">
    <label>Nom de l'entreprise :</label><br>
    <input type="text" name="nom_entreprise" value="<?= htmlspecialchars($data['nom_entreprise']) ?>" required><br><br>

    <label>Slogan :</label><br>
    <textarea name="slogan" rows="2"><?= htmlspecialchars($data['slogan']) ?></textarea><br><br>

    <label>Présentation :</label><br>
    <textarea name="presentation" rows="4"><?= htmlspecialchars($data['presentation']) ?></textarea><br><br>

    <label>Logo (actuel : <?= $data['logo'] ?>) :</label><br>
    <input type="file" name="logo"><br>
    <?php if (!empty($data['logo'])): ?>
        <img src="uploads/<?= $data['logo'] ?>" width="80"><br>
    <?php endif; ?>
    <br>

    <label>Date de création :</label><br>
    <input type="date" name="date_creation" value="<?= htmlspecialchars($data['date_creation']) ?>"><br><br>

    <label>Vision :</label><br>
    <textarea name="vision" rows="3"><?= htmlspecialchars($data['vision']) ?></textarea><br><br>

    <label>Mission :</label><br>
    <textarea name="mission" rows="3"><?= htmlspecialchars($data['mission']) ?></textarea><br><br>

    <label>Valeurs :</label><br>
    <textarea name="valeurs" rows="3"><?= htmlspecialchars($data['valeurs']) ?></textarea><br><br>

    <label>Image de présentation (actuelle : <?= $data['image_presentation'] ?>) :</label><br>
    <input type="file" name="image_presentation"><br>
    <?php if (!empty($data['image_presentation'])): ?>
        <img src="uploads/<?= $data['image_presentation'] ?>" width="80"><br>
    <?php endif; ?>
    <br>

    <button type="submit"><?= $editMode ? "💾 Enregistrer les modifications" : "✅ Ajouter" ?></button>
</form>

<br>
<a href="admin_liste_apropos.php">⬅️ Retour à la liste</a>

</body>
</html>
