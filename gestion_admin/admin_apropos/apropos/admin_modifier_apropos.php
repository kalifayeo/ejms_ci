<?php
require_once '../includes/db.php';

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

    header('Location: admin.php?page=admin_apropos/apropos/admin_liste_apropos');
    exit;
}
?>

<style>
    :root {
        --orange: #f57c00;
        --orange-dark: #e65100;
        --green: #43a047;
        --green-dark: #2e7d32;
        --text-color: #333;
        --bg-color: #fdfdfd;
        --input-bg: #fff;
        --border-color: #ddd;
    }

    h1 {
        text-align: center;
        color: var(--orange-dark);
        margin-bottom: 30px;
        font-family: 'Segoe UI', sans-serif;
    }

    form {
        max-width: 800px;
        margin: 0 auto;
        background-color: var(--input-bg);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        border-top: 5px solid var(--orange);
        font-family: 'Segoe UI', sans-serif;
        color: var(--text-color);
    }

    label {
        font-weight: bold;
        color: var(--orange-dark);
        display: block;
        margin-bottom: 6px;
    }

    input[type="text"],
    input[type="date"],
    input[type="file"],
    textarea {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 20px;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 1em;
        background: #fff;
        box-sizing: border-box;
    }

    textarea {
        resize: vertical;
    }

    img {
        display: block;
        margin: 10px 0;
        border-radius: 6px;
        max-width: 100px;
    }

    button {
        background-color: var(--green);
        color: #fff;
        padding: 12px 25px;
        font-size: 1em;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s;
        display: block;
        margin: 0 auto;
    }

    button:hover {
        background-color: var(--green-dark);
    }

    .back-link {
        text-align: center;
        margin-top: 30px;
        font-family: 'Segoe UI', sans-serif;
    }

    .back-link a {
        color: var(--orange);
        font-weight: bold;
        text-decoration: none;
    }

    .back-link a:hover {
        color: var(--orange-dark);
    }
</style>

<h1><?= $editMode ? "✏️ Modifier" : "➕ Ajouter" ?> un contenu pour la page À Propos</h1>

<form method="post" enctype="multipart/form-data">
    <label>Nom de l'entreprise :</label>
    <input type="text" name="nom_entreprise" value="<?= htmlspecialchars($data['nom_entreprise']) ?>" required>

    <label>Slogan :</label>
    <textarea name="slogan" rows="2"><?= htmlspecialchars($data['slogan']) ?></textarea>

    <label>Présentation :</label>
    <textarea name="presentation" rows="4"><?= htmlspecialchars($data['presentation']) ?></textarea>

    <label>Logo (actuel : <?= htmlspecialchars($data['logo']) ?>) :</label>
    <input type="file" name="logo">
    <?php if (!empty($data['logo'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['logo']) ?>" alt="Logo">
    <?php endif; ?>

    <label>Date de création :</label>
    <input type="date" name="date_creation" value="<?= htmlspecialchars($data['date_creation']) ?>">

    <label>Vision :</label>
    <textarea name="vision" rows="3"><?= htmlspecialchars($data['vision']) ?></textarea>

    <label>Mission :</label>
    <textarea name="mission" rows="3"><?= htmlspecialchars($data['mission']) ?></textarea>

    <label>Valeurs :</label>
    <textarea name="valeurs" rows="3"><?= htmlspecialchars($data['valeurs']) ?></textarea>

    <label>Image de présentation (actuelle : <?= htmlspecialchars($data['image_presentation']) ?>) :</label>
    <input type="file" name="image_presentation">
    <?php if (!empty($data['image_presentation'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['image_presentation']) ?>" alt="Image de Présentation">
    <?php endif; ?>

    <button type="submit"><?= $editMode ? "💾 Enregistrer les modifications" : "✅ Ajouter" ?></button>
</form>

<div class="back-link">
    <a href="admin.php?page=admin_apropos/apropos/admin_liste_apropos">⬅️ Retour à la liste</a>
</div>
