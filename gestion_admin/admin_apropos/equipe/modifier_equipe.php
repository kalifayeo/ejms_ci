<?php
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;
$membre = [
    'nom' => '',
    'poste' => '',
    'bio' => '',
    'photo' => ''
];

// Si on modifie un membre existant, on récupère ses infos
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM equipe WHERE id = ?");
    $stmt->execute([$id]);
    $membre = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$membre) {
        die("Membre non trouvé.");
    }
}

// Traitement du formulaire (ajout ou modification)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $poste = $_POST['poste'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $photo = $membre['photo'] ?? '';

    // Gestion de l'upload de la nouvelle photo
    if (!empty($_FILES['photo']['name'])) {
        $photoName = uniqid() . '_' . basename($_FILES['photo']['name']);
        $uploadDir = __DIR__ . '/uploads/';
        move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $photoName);

        // Suppression de l'ancienne photo si existante
        if ($id && !empty($membre['photo']) && file_exists($uploadDir . $membre['photo'])) {
            unlink($uploadDir . $membre['photo']);
        }
        $photo = $photoName;
    }

    if ($id) {
        // Mise à jour
        $stmt = $pdo->prepare("UPDATE equipe SET nom = ?, poste = ?, bio = ?, photo = ? WHERE id = ?");
        $stmt->execute([$nom, $poste, $bio, $photo, $id]);
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO equipe (nom, poste, bio, photo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $poste, $bio, $photo]);
    }

    // Redirection vers la liste
    header("Location: admin.php?page=admin_apropos/equipe/liste_equipe.php");
    exit;
}
?>

<style>
  :root {
    --orange: #ff6f00;
    --orange-dark: #e65100;
    --green: #2ecc71;
    --blue: #3498db;
    --gray: #95a5a6;
    --bg: #f9f9f9;
    --white: #fff;
    --text: #333;
    --shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  h1 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 40px;
    color: var(--orange-dark);
    font-family: 'Inter', sans-serif;
  }

  form {
    background-color: var(--white);
    padding: 30px;
    border-radius: 16px;
    box-shadow: var(--shadow);
    max-width: 600px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 20px;
    font-family: 'Inter', sans-serif;
    color: var(--text);
  }

  label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: var(--orange-dark);
  }

  input[type="text"],
  textarea,
  input[type="file"] {
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    width: 100%;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }

  input:focus,
  textarea:focus {
    outline: none;
    border-color: var(--orange);
  }

  textarea {
    resize: vertical;
  }

  .form-actions {
    display: flex;
    justify-content: flex-start;
    gap: 15px;
    flex-wrap: wrap;
  }

  button,
  .btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    box-shadow: var(--shadow);
    text-decoration: none;
    display: inline-block;
  }

  button {
    background-color: var(--green);
    color: var(--white);
  }

  .btn {
    background-color: var(--gray);
    color: var(--white);
  }

  button:hover,
  .btn:hover {
    transform: translateY(-2px);
  }

  .image-preview {
    margin-top: -10px;
  }

  .image-preview img {
    width: 100px;
    border-radius: 8px;
    border: 2px solid var(--orange);
    margin-top: 8px;
  }
</style>

<h1><?= $id ? "✏️ Modifier un membre" : "➕ Ajouter un membre" ?></h1>

<form action="" method="post" enctype="multipart/form-data">
  
  <div>
    <label for="nom">Nom :</label>
    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($membre['nom']) ?>" required>
  </div>

  <div>
    <label for="poste">Poste :</label>
    <input type="text" id="poste" name="poste" value="<?= htmlspecialchars($membre['poste']) ?>" required>
  </div>

  <div>
    <label for="bio">Bio :</label>
    <textarea id="bio" name="bio" rows="5" required><?= htmlspecialchars($membre['bio']) ?></textarea>
  </div>

  <div>
    <label for="photo">Photo :</label>
    <?php if (!empty($membre['photo'])): ?>
      <div class="image-preview">
        <img src="uploads/<?= htmlspecialchars($membre['photo']) ?>" alt="Photo actuelle">
      </div>
    <?php endif; ?>
    <input type="file" id="photo" name="photo" accept="image/*">
  </div>

  <div class="form-actions">
    <button type="submit"><?= $id ? "💾 Mettre à jour" : "✅ Ajouter" ?></button>
    <a href="admin.php?page=admin_apropos/equipe/liste_equipe.php" class="btn">↩️ Retour</a>
  </div>
  
</form>
