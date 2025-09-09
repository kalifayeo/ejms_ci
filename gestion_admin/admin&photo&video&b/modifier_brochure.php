<?php
include '../db.php';

if (!isset($_GET['id'])) {
    header("Location: ajouter_brochure.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM brochures WHERE id = ?");
$stmt->execute([$id]);
$brochure = $stmt->fetch();

if (!$brochure) {
    echo "Brochure introuvable.";
    exit;
}

if (isset($_POST['update'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $fichier = $_FILES['fichier'];

    $fileName = $brochure['fichier_pdf']; // Par défaut on garde l'ancien

    if (!empty($fichier['name'])) {
        $targetDir = "uploads/brochures/";
        $fileName = uniqid() . "_" . basename($fichier["name"]); // Nom unique
        $targetFilePath = $targetDir . $fileName;

        if (move_uploaded_file($fichier["tmp_name"], $targetFilePath)) {
            // Supprimer l'ancien fichier si différent
            $oldFile = $targetDir . $brochure['fichier_pdf'];
            if ($brochure['fichier_pdf'] != $fileName && file_exists($oldFile)) {
                unlink($oldFile);
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE brochures SET titre = ?, description = ?, fichier_pdf = ? WHERE id = ?");
    $stmt->execute([$titre, $description, $fileName, $id]);

    header("Location: ajouter_brochure.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier la brochure</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --orange: #f57c00;
      --green: #43a047;
      --bg: #f9f9f9;
      --text: #333;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: var(--bg);
      padding: 40px 20px;
      color: var(--text);
    }

    h2 {
      color: var(--orange);
      text-align: center;
      margin-bottom: 20px;
    }

    form {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    label {
      display: block;
      font-weight: 600;
      margin-top: 15px;
    }

    input[type="text"],
    textarea,
    input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 2px solid #ddd;
      border-radius: 8px;
      font-size: 1rem;
    }

    button {
      margin-top: 20px;
      background-color: var(--green);
      color: white;
      padding: 12px;
      border: none;
      border-radius: 8px;
      width: 100%;
      font-size: 1rem;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    button:hover {
      background-color: #388e3c;
    }

    .pdf-link {
      margin-top: 15px;
      text-align: center;
    }

    .pdf-link a {
      color: var(--orange);
      text-decoration: underline;
      font-weight: 600;
    }
  </style>
</head>
<body>

  <h2>Modifier la brochure</h2>
  <form method="POST" enctype="multipart/form-data">
    <label>Titre :</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($brochure['titre']) ?>" required>

    <label>Description :</label>
    <textarea name="description" rows="4"><?= htmlspecialchars($brochure['description']) ?></textarea>

    <label>Remplacer le fichier PDF (facultatif) :</label>
    <input type="file" name="fichier" accept="application/pdf">

    <?php if (!empty($brochure['fichier_pdf'])): ?>
      <div class="pdf-link">
        📄 <a href="uploads/brochures/<?= htmlspecialchars($brochure['fichier_pdf']) ?>" target="_blank">Voir le fichier actuel</a>
      </div>
    <?php endif; ?>

    <button type="submit" name="update">Modifier</button>
  </form>

</body>
</html>
