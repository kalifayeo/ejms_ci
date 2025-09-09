<?php
require_once '../includes/db.php';

$editMode = false;
$errors = [];
$actualite = [
    'id' => '',
    'titre' => '',
    'slug' => '',
    'categorie' => '',
    'auteur' => '',
    'date_publication' => date('Y-m-d'),
    'contenu' => '',
    'resume' => '',
    'image' => '',
    'galerie_images' => '',
    'video_url' => '',
    'fichier_joint' => '',
    'tags' => '',
    'nombre_vues' => 0,
    'status_publication' => 'brouillon',
    'commentaires_actives' => 1,
];

// Charger les données existantes si ID fourni
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $editMode = true;
    $stmt = $pdo->prepare("SELECT * FROM actualites WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $actualite = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$actualite) {
        die("Actualité introuvable.");
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($actualite as $key => $value) {
        if (isset($_POST[$key])) {
            $actualite[$key] = htmlspecialchars(trim($_POST[$key]));
        }
    }

    // Upload image principale
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], 'actualites/' . $imageName);
        $actualite['image'] = $imageName;
    }

    // Upload fichier joint
    if (!empty($_FILES['fichier_joint']['name'])) {
        $fileName = time() . '_' . $_FILES['fichier_joint']['name'];
        move_uploaded_file($_FILES['fichier_joint']['tmp_name'], 'fichiers/' . $fileName);
        $actualite['fichier_joint'] = $fileName;
    }

    // Slug auto
    $actualite['slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $actualite['titre'])));

    if ($editMode) {
        // Mise à jour
        $stmt = $pdo->prepare("UPDATE actualites SET 
            titre = ?, slug = ?, categorie = ?, auteur = ?, date_publication = ?, contenu = ?, resume = ?, 
            image = ?, galerie_images = ?, video_url = ?, fichier_joint = ?, tags = ?, 
            nombre_vues = ?, status_publication = ?, commentaires_actives = ?, updated_at = NOW()
            WHERE id = ?");
        $stmt->execute([
            $actualite['titre'], $actualite['slug'], $actualite['categorie'], $actualite['auteur'], $actualite['date_publication'],
            $actualite['contenu'], $actualite['resume'], $actualite['image'], $actualite['galerie_images'], $actualite['video_url'],
            $actualite['fichier_joint'], $actualite['tags'], $actualite['nombre_vues'], $actualite['status_publication'],
            $actualite['commentaires_actives'], $actualite['id']
        ]);
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO actualites 
            (titre, slug, categorie, auteur, date_publication, contenu, resume, image, galerie_images, video_url, 
            fichier_joint, tags, nombre_vues, status_publication, commentaires_actives, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute([
            $actualite['titre'], $actualite['slug'], $actualite['categorie'], $actualite['auteur'], $actualite['date_publication'],
            $actualite['contenu'], $actualite['resume'], $actualite['image'], $actualite['galerie_images'], $actualite['video_url'],
            $actualite['fichier_joint'], $actualite['tags'], $actualite['nombre_vues'], $actualite['status_publication'],
            $actualite['commentaires_actives']
        ]);
    }

    header("Location: admin_liste_actualite.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $editMode ? "Modifier" : "Ajouter" ?> une Actualité</title>
    <link rel="stylesheet" href="style.css">
    <style>
        form { max-width: 800px; margin: auto; }
        label { display: block; margin-top: 15px; }
        input, textarea, select { width: 100%; padding: 8px; }
        .btn { background: #3498db; color: white; padding: 10px; display: inline-block; border: none; margin-top: 20px; }
    </style>
</head>
<body>
    <h1><?= $editMode ? "Modifier" : "Ajouter" ?> une Actualité</h1>

    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $actualite['id'] ?>">

        <label>Titre</label>
        <input type="text" name="titre" value="<?= $actualite['titre'] ?>" required>

        <label>Catégorie</label>
        <input type="text" name="categorie" value="<?= $actualite['categorie'] ?>">

        <label>Auteur</label>
        <input type="text" name="auteur" value="<?= $actualite['auteur'] ?>">

        <label>Date de publication</label>
        <input type="date" name="date_publication" value="<?= $actualite['date_publication'] ?>">

        <label>Résumé</label>
        <textarea name="resume"><?= $actualite['resume'] ?></textarea>

        <label>Contenu</label>
        <textarea name="contenu"><?= $actualite['contenu'] ?></textarea>

        <label>Image principale</label>
        <input type="file" name="image">
        <?php if ($actualite['image']): ?>
            <p><img src="actualites/<?= $actualite['image'] ?>" width="100"></p>
        <?php endif; ?>

        <label>Galerie d'images (séparées par ,)</label>
        <input type="text" name="galerie_images" value="<?= $actualite['galerie_images'] ?>">

        <label>URL de la vidéo</label>
        <input type="text" name="video_url" value="<?= $actualite['video_url'] ?>">

        <label>Fichier joint</label>
        <input type="file" name="fichier_joint">
        <?php if ($actualite['fichier_joint']): ?>
            <p><a href="fichiers/<?= $actualite['fichier_joint'] ?>" target="_blank">Voir fichier</a></p>
        <?php endif; ?>

        <label>Tags (séparés par ,)</label>
        <input type="text" name="tags" value="<?= $actualite['tags'] ?>">

        <label>Nombre de vues</label>
        <input type="number" name="nombre_vues" value="<?= $actualite['nombre_vues'] ?>">

        <label>Status de publication</label>
        <select name="status_publication">
            <option value="publie" <?= $actualite['status_publication'] == 'publie' ? 'selected' : '' ?>>Publié</option>
            <option value="brouillon" <?= $actualite['status_publication'] == 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
        </select>

        <label>Commentaires autorisés</label>
        <select name="commentaires_actives">
            <option value="1" <?= $actualite['commentaires_actives'] ? 'selected' : '' ?>>Oui</option>
            <option value="0" <?= !$actualite['commentaires_actives'] ? 'selected' : '' ?>>Non</option>
        </select>

        <button class="btn" type="submit"><?= $editMode ? "Mettre à jour" : "Ajouter" ?> l'actualité</button>
    </form>
</body>
</html>
