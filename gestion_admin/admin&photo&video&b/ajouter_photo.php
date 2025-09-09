<?php
include '../includes/db.php'; // Connexion avec PDO

// 🔥 Suppression directe d'une photo
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $pdo->prepare("SELECT fichier FROM photos WHERE id = ?");
    $stmt->execute([$id]);
    $photo = $stmt->fetch();

    if ($photo) {
        $filePath = 'uploads/photos/' . $photo['fichier'];
        if (file_exists($filePath)) {
            unlink($filePath); // Supprime le fichier
        }

        $stmt = $pdo->prepare("DELETE FROM photos WHERE id = ?");
        $stmt->execute([$id]);

        echo "<p style='color:green;'>✅ Photo supprimée avec succès.</p>";
        header("refresh:2; url=admin.php?page=ajouter_photo"); // redirection corrigée
        exit;
    } else {
        echo "<p style='color:red;'>❌ Photo introuvable.</p>";
    }
}

// 🟢 Ajout de photo
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $fichier = $_FILES['fichier'];

    $targetDir = "uploads/photos/";
    $fileName = basename($fichier["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($fichier["tmp_name"], $targetFilePath)) {
        $stmt = $pdo->prepare("INSERT INTO photos (titre, description, fichier) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $description, $fileName]);
        echo "<p style='color:green;'>✅ Photo ajoutée avec succès.</p>";
    } else {
        echo "<p style='color:red;'>❌ Erreur lors du téléchargement de la photo.</p>";
    }
}

// 📸 Récupération de toutes les photos
$stmt = $pdo->query("SELECT * FROM photos ORDER BY id DESC");
$photos = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

  .photo-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
  }

  .photo-card {
    background-color: var(--white);
    border-left: 6px solid var(--orange);
    border-radius: 12px;
    padding: 20px;
    box-shadow: var(--shadow);
    transition: transform 0.2s ease;
  }

  .photo-card:hover {
    transform: translateY(-4px);
  }

  .photo-card h3 {
    margin-top: 0;
    font-size: 1.2rem;
    color: var(--orange-dark);
  }

  .photo-card p {
    font-size: 0.95rem;
    margin: 8px 0;
  }

  .photo-card img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin-top: 10px;
  }

  .photo-card a {
    text-decoration: none;
    font-weight: 600;
    margin-right: 16px;
  }

  .photo-card a.edit-link {
    color: var(--orange-dark);
  }

  .photo-card a.delete-link {
    color: #d32f2f;
  }
</style>

<h2>➕ Ajouter une photo</h2>
<form method="POST" enctype="multipart/form-data">
  <label for="titre">Titre :</label>
  <input type="text" name="titre" id="titre" required>

  <label for="description">Description :</label>
  <textarea name="description" id="description" rows="4"></textarea>

  <label for="fichier">Choisir la photo :</label>
  <input type="file" name="fichier" id="fichier" accept="image/*" required>

  <button type="submit" name="submit">Ajouter</button>
</form>

<h2>📸 Liste des photos</h2>
<div class="photo-list">
  <?php if (count($photos) > 0): ?>
    <?php foreach ($photos as $photo): ?>
      <div class="photo-card">
        <h3><?= htmlspecialchars($photo['titre']) ?></h3>
        <p><?= nl2br(htmlspecialchars($photo['description'])) ?></p>
        <img src="uploads/photos/<?= htmlspecialchars($photo['fichier']) ?>" alt="<?= htmlspecialchars($photo['titre']) ?>">
        <p>
          <a class="edit-link" href="modifier_photo.php?id=<?= $photo['id'] ?>">✏️ Modifier</a>
          <a class="delete-link" href="?delete=<?= $photo['id'] ?>" onclick="return confirm('❗ Supprimer cette photo ?')">🗑️ Supprimer</a>
        </p>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Aucune photo enregistrée.</p>
  <?php endif; ?>
</div>
