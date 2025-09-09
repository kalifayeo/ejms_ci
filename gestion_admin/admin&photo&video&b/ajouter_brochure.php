<?php
include '../includes/db.php';

// Ajout d'une brochure
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $fichier = $_FILES['fichier'];

    $targetDir = "uploads/brochures/";
    $fileName = basename($fichier["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($fichier["tmp_name"], $targetFilePath)) {
        $stmt = $pdo->prepare("INSERT INTO brochures (titre, description, fichier_pdf) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $description, $fileName]);

        echo "<p style='color:green;'>✅ Brochure ajoutée avec succès.</p>";
    } else {
        echo "<p style='color:red;'>❌ Erreur lors de l'envoi du fichier.</p>";
    }
}

// Suppression d'une brochure
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];

    $stmt = $pdo->prepare("SELECT fichier_pdf FROM brochures WHERE id = ?");
    $stmt->execute([$id]);
    $brochure = $stmt->fetch();

    if ($brochure) {
        $filePath = "uploads/brochures/" . $brochure['fichier_pdf'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $stmt = $pdo->prepare("DELETE FROM brochures WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: admin.php?page=ajouter_brochure");
        exit;
    }
}
?>

<style>
  :root {
    --orange: #f57c00;
    --orange-dark: #ef6c00;
    --green: #43a047;
    --green-dark: #388e3c;
    --gray: #f9f9f9;
    --white: #fff;
    --text: #333;
    --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  }

  h2 {
    font-size: 1.6rem;
    color: var(--orange-dark);
    margin-top: 20px;
    margin-bottom: 20px;
  }

  form {
    background-color: var(--white);
    padding: 20px;
    border-radius: 12px;
    box-shadow: var(--shadow);
    max-width: 600px;
    margin: 0 auto 40px;
  }

  label {
    font-weight: 600;
    display: block;
    margin-bottom: 6px;
  }

  input[type="text"],
  textarea,
  input[type="file"] {
    width: 100%;
    padding: 10px;
    border: 2px solid #ddd;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 1rem;
  }

  button {
    background-color: var(--green);
    color: var(--white);
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  button:hover {
    background-color: var(--green-dark);
  }

  .brochure-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
  }

  .brochure-card {
    background-color: var(--white);
    border-left: 6px solid var(--orange);
    border-radius: 12px;
    padding: 20px;
    box-shadow: var(--shadow);
    transition: transform 0.2s ease;
  }

  .brochure-card:hover {
    transform: translateY(-4px);
  }

  .brochure-card h3 {
    margin-top: 0;
    font-size: 1.2rem;
    color: var(--orange-dark);
  }

  .brochure-card p {
    font-size: 0.95rem;
    margin: 8px 0;
  }

  .brochure-card a {
    text-decoration: none;
    font-weight: 600;
    margin-right: 16px;
  }

  .brochure-card a.download-link {
    color: var(--green);
  }

  .brochure-card a.edit-link {
    color: var(--orange-dark);
  }

  .brochure-card a.delete-link {
    color: #d32f2f;
  }

  @media (max-width: 600px) {
    form {
      padding: 15px;
    }
  }
</style>

<h2>➕ Ajouter une brochure</h2>
<form method="POST" enctype="multipart/form-data">
  <label for="titre">Titre :</label>
  <input type="text" name="titre" id="titre" required>

  <label for="description">Description :</label>
  <textarea name="description" id="description" rows="4"></textarea>

  <label for="fichier">Choisir le fichier PDF :</label>
  <input type="file" name="fichier" id="fichier" accept="application/pdf" required>

  <button type="submit" name="submit">Ajouter</button>
</form>

<h2>📚 Liste des brochures</h2>
<div class="brochure-list">
  <?php
  $stmt = $pdo->query("SELECT * FROM brochures ORDER BY id DESC");
  while ($row = $stmt->fetch()):
  ?>
    <div class="brochure-card">
      <h3><?= htmlspecialchars($row['titre']) ?></h3>
      <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
      <p>
        <a class="download-link" href="uploads/brochures/<?= htmlspecialchars($row['fichier_pdf']) ?>" target="_blank">📄 Télécharger</a>
      </p>
      <p>
        <a class="edit-link" href="admin.php?page=modifier_brochure&id=<?= $row['id'] ?>">✏️ Modifier</a>
        <a class="delete-link" href="admin.php?page=ajouter_brochure&supprimer=<?= $row['id'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette brochure ?')">🗑️ Supprimer</a>
      </p>
    </div>
  <?php endwhile; ?>
</div>
