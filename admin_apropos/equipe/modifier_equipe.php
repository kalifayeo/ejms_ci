<?php
require_once '../../includes/db.php';

$id = $_GET['id'] ?? null;
$membre = [
    'nom' => '',
    'poste' => '',
    'bio' => '',
    'photo' => ''
];

// Modification : récupérer les infos si ID existe
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM equipe WHERE id = ?");
    $stmt->execute([$id]);
    $membre = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$membre) {
        die("Membre non trouvé.");
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $poste = $_POST['poste'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $photo = $membre['photo'] ?? '';

    // Upload de la photo si nouveau fichier
    if (!empty($_FILES['photo']['name'])) {
        $photoName = uniqid() . '_' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photoName);
        // Supprimer l'ancienne photo si en modification
        if ($id && !empty($membre['photo']) && file_exists('uploads/' . $membre['photo'])) {
            unlink('uploads/' . $membre['photo']);
        }
        $photo = $photoName;
    }

    if ($id) {
        // Modification
        $stmt = $pdo->prepare("UPDATE equipe SET nom = ?, poste = ?, bio = ?, photo = ? WHERE id = ?");
        $stmt->execute([$nom, $poste, $bio, $photo, $id]);
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO equipe (nom, poste, bio, photo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $poste, $bio, $photo]);
    }

    header("Location: liste_equipe.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $id ? "Modifier" : "Ajouter" ?> un membre</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

    <h1><?= $id ? "✏️ Modifier un membre" : "➕ Ajouter un membre" ?></h1>

    <form action="" method="post" enctype="multipart/form-data">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($membre['nom']) ?>" required>

        <label>Poste :</label>
        <input type="text" name="poste" value="<?= htmlspecialchars($membre['poste']) ?>" required>

        <label>Bio :</label>
        <textarea name="bio" rows="5" required><?= htmlspecialchars($membre['bio']) ?></textarea>

        <label>Photo :</label>
        <?php if (!empty($membre['photo'])): ?>
            <div>
                <img src="uploads/<?= htmlspecialchars($membre['photo']) ?>" width="100">
            </div>
        <?php endif; ?>
        <input type="file" name="photo" accept="image/*">

        <button type="submit"><?= $id ? "Mettre à jour" : "Ajouter" ?></button>
        <a href="liste_equipe.php" class="btn">↩️ Retour</a>
    </form>

</body>
</html>
