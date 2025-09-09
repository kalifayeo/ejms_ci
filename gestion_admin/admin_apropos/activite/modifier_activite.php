<?php
require_once '../includes/db.php';

$titre = '';
$description = '';
$icone = '';
$message = '';

// Si modification (via l'ID dans l'URL)
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM domaines_activite WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        $titre = $data['titre'];
        $description = $data['description'];
        $icone = $data['icone'];
    } else {
        $message = "Aucun domaine trouvé.";
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $icone = $_POST['icone'];

    // Gérer l'upload de l'icône
    if (isset($_FILES['icone_fichier']) && $_FILES['icone_fichier']['error'] === 0) {
        $fileName = $_FILES['icone_fichier']['name'];
        $fileTmp = $_FILES['icone_fichier']['tmp_name'];
        $fileType = $_FILES['icone_fichier']['type'];

        // Valider l'extension de l'image (png, jpg, jpeg, gif)
        $allowedExtensions = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($fileType, $allowedExtensions)) {
            $filePath = 'uploads/' . basename($fileName);
            move_uploaded_file($fileTmp, $filePath);
            $icone = $fileName;  // Stocker le nom dans la BDD
        } else {
            $message = "Seules les images JPG, PNG et GIF sont autorisées.";
        }
    }

    if (isset($_GET['id'])) {
        $stmt = $pdo->prepare("UPDATE domaines_activite SET titre = ?, description = ?, icone = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $icone, $id]);
        $message = "Domaine mis à jour avec succès.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO domaines_activite (titre, description, icone) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $description, $icone]);
        $message = "Nouveau domaine ajouté.";
    }

    header("Location: admin.php?page=admin_apropos&view=liste_activite");
    exit;
}
?>

<style>
    :root {
        --orange: #ff6f00;
        --orange-dark: #e65100;
        --green: #43a047;
        --green-dark: #2e7d32;
        --white: #ffffff;
        --light-gray: #f9f9f9;
        --text-color: #2e2e2e;
        --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    h1 {
        text-align: center;
        color: var(--orange-dark);
        margin-bottom: 30px;
        font-family: 'Segoe UI', sans-serif;
    }

    form {
        max-width: 600px;
        margin: 0 auto 40px;
        background-color: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        font-family: 'Segoe UI', sans-serif;
    }

    label {
        font-weight: 600;
        display: block;
        margin-top: 20px;
        margin-bottom: 8px;
        color: #333;
    }

    input[type="text"],
    input[type="file"],
    textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1em;
        box-sizing: border-box;
    }

    textarea {
        min-height: 100px;
        resize: vertical;
    }

    button[type="submit"] {
        background-color: var(--orange);
        color: var(--white);
        border: none;
        padding: 12px 20px;
        font-size: 1em;
        font-weight: bold;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 20px;
        box-shadow: var(--shadow);
        transition: background-color 0.3s;
    }

    button[type="submit"]:hover {
        background-color: var(--orange-dark);
    }

    .btn {
        display: inline-block;
        background-color: var(--green);
        color: var(--white);
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: background-color 0.3s;
        box-shadow: var(--shadow);
        margin-left: 10px;
        line-height: 1.5;
    }

    .btn:hover {
        background-color: var(--green-dark);
    }

    p.message {
        text-align: center;
        color: var(--green-dark);
        font-weight: 600;
        margin-bottom: 30px;
        font-family: 'Segoe UI', sans-serif;
    }

    .icon-preview {
        text-align: center;
        margin-top: 30px;
        font-family: 'Segoe UI', sans-serif;
    }

    .icon-preview img {
        max-width: 120px;
        height: auto;
        border-radius: 10px;
        box-shadow: var(--shadow);
    }

    @media (max-width: 600px) {
        form {
            padding: 20px;
        }
    }
</style>

<h1><?= isset($_GET['id']) ? 'Modifier' : 'Ajouter' ?> un Domaine d’Activité</h1>

<?php if (!empty($message)): ?>
    <p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" novalidate>
    <label for="titre">Titre :</label>
    <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($titre) ?>" required>

    <label for="description">Description :</label>
    <textarea name="description" id="description" required><?= htmlspecialchars($description) ?></textarea>

    <label for="icone">Icône (nom du fichier déjà téléchargé) :</label>
    <input type="text" name="icone" id="icone" value="<?= htmlspecialchars($icone) ?>" placeholder="Ex : icon1.png">

    <label for="icone_fichier">Choisir une icône à télécharger :</label>
    <input type="file" name="icone_fichier" id="icone_fichier" accept="image/png, image/jpeg, image/gif">

    <button type="submit"><?= isset($_GET['id']) ? 'Mettre à jour' : 'Ajouter' ?></button>
    <a href="admin.php?page=admin_apropos&view=liste_activite" class="btn">⬅️ Retour</a>
</form>

<?php if (!empty($icone)): ?>
    <div class="icon-preview">
        <h3>Icône actuelle :</h3>
        <img src="uploads/<?= htmlspecialchars($icone) ?>" alt="Icône">
    </div>
<?php endif; ?>
