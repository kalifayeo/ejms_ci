<?php
require_once '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$editMode = $id > 0;

// Récupération des données si en mode édition
if ($editMode) {
    $stmt = $pdo->prepare("SELECT * FROM mot_fondateur WHERE id = ?");
    $stmt->execute([$id]);
    $fondateur = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$fondateur) {
        die("Fondateur introuvable.");
    }
} else {
    $fondateur = ['nom' => '', 'fonction' => '', 'message' => '', 'photo' => ''];
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $fonction = $_POST['fonction'];
    $message = $_POST['message'];
    $photo = $fondateur['photo'];

    // Gestion du fichier uploadé
    if (!empty($_FILES['photo']['name'])) {
        $photo = time() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/' . $photo);
    }

    if ($editMode) {
        $stmt = $pdo->prepare("UPDATE mot_fondateur SET nom = ?, fonction = ?, message = ?, photo = ? WHERE id = ?");
        $stmt->execute([$nom, $fonction, $message, $photo, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO mot_fondateur (nom, fonction, message, photo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $fonction, $message, $photo]);
    }
    header("Location: admin.php?page=admin_apropos/mot_fondateur/admin_liste_fondateur");
    exit;
}
?>

<style>
  :root {
    --orange: #f57c00;
    --orange-dark: #e65100;
    --green: #43a047;
    --green-dark: #2e7d32;
    --bg: #fdfdfd;
    --white: #fff;
    --text: #333;
    --shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  h1 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 30px;
    color: var(--orange-dark);
    font-family: 'Inter', sans-serif;
  }

  form {
    background-color: var(--white);
    max-width: 600px;
    margin: 0 auto;
    padding: 30px;
    border-radius: 20px;
    box-shadow: var(--shadow);
    font-family: 'Inter', sans-serif;
    color: var(--text);
  }

  label {
    display: block;
    font-weight: 600;
    margin-top: 18px;
    margin-bottom: 6px;
    color: var(--green-dark);
  }

  input[type="text"],
  textarea,
  input[type="file"] {
    width: 100%;
    padding: 10px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 1rem;
    transition: border 0.3s ease;
  }

  input[type="text"]:focus,
  textarea:focus {
    border-color: var(--orange);
    outline: none;
  }

  textarea {
    resize: vertical;
    min-height: 120px;
  }

  img {
    margin-top: 12px;
    max-height: 120px;
    border-radius: 12px;
    border: 2px solid var(--orange);
    display: block;
  }

  button {
    margin-top: 30px;
    padding: 12px 24px;
    background-color: var(--green);
    color: var(--white);
    font-weight: 600;
    border: none;
    border-radius: 12px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: block;
    width: 100%;
  }

  button:hover {
    background-color: var(--green-dark);
    transform: translateY(-2px);
  }
</style>

<h1><?= $editMode ? 'Modifier' : 'Ajouter' ?> un mot du fondateur</h1>

<form method="post" enctype="multipart/form-data">
  <label for="nom">Nom :</label>
  <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($fondateur['nom']) ?>" required>

  <label for="fonction">Fonction :</label>
  <input type="text" name="fonction" id="fonction" value="<?= htmlspecialchars($fondateur['fonction']) ?>" required>

  <label for="message">Message :</label>
  <textarea name="message" id="message" required><?= htmlspecialchars($fondateur['message']) ?></textarea>

  <label for="photo">Photo :</label>
  <input type="file" name="photo" id="photo">
  <?php if (!empty($fondateur['photo'])): ?>
    <img src="uploads/<?= htmlspecialchars($fondateur['photo']) ?>" alt="Photo actuelle">
  <?php endif; ?>

  <button type="submit"><?= $editMode ? 'Mettre à jour' : 'Ajouter' ?></button>
</form>
