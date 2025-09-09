<?php
include '../includes/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    die("Service non trouvé.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];

    if ($_FILES['icone']['name']) {
        $icone = $_FILES['icone']['name'];
        move_uploaded_file($_FILES['icone']['tmp_name'], "service_ejms/uploads/" . $icone);
    } else {
        $icone = $service['icone'];
    }

    $stmt = $pdo->prepare("UPDATE services SET titre = ?, description = ?, icone = ? WHERE id = ?");
    $stmt->execute([$titre, $description, $icone, $id]);

    header("Location: admin.php?page=service_ejms/services_list&success=1");
    exit;
}
?>

<style>
  .form-container {
    max-width: 700px;
    margin: auto;
    background: #ffffff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
    border-left: 6px solid #10b981;
  }

  .form-container h2 {
    text-align: center;
    color: #2f855a;
    margin-bottom: 10px;
  }

  .form-container p.subtitle {
    text-align: center;
    color: #6b7280;
    font-size: 15px;
    margin-bottom: 30px;
  }

  .form-group {
    margin-bottom: 25px;
  }

  label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #374151;
  }

  input[type="text"],
  textarea,
  input[type="file"] {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
    background: #f9fafb;
    transition: border 0.3s;
  }

  input[type="text"]:focus,
  textarea:focus {
    border-color: #10b981;
    outline: none;
  }

  textarea {
    resize: vertical;
    height: 130px;
  }

  .form-hint {
    font-size: 13px;
    color: #6b7280;
    margin-top: 5px;
  }

  .current-icon {
    margin-bottom: 20px;
  }

  .current-icon img {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    border: 2px solid #e5e7eb;
    background: #f3f4f6;
  }

  button[type="submit"] {
    background-color: #f97316;
    color: white;
    border: none;
    padding: 14px 24px;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    display: inline-block;
    width: 100%;
  }

  button[type="submit"]:hover {
    background-color: #ea580c;
  }

  @media (max-width: 600px) {
    .form-container {
      padding: 25px;
    }
  }
</style>

<div class="form-container">
  <h2>✏️ Modifier un Service</h2>
  <p class="subtitle">
    Cette section vous permet de mettre à jour les informations d’un service existant. <br>
    Assurez-vous que les données saisies soient correctes avant d’enregistrer.
  </p>

  <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label for="titre">Titre du service :</label>
      <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($service['titre']) ?>" required>
      <p class="form-hint">Exemple : Assistance technique, Sécurité réseau...</p>
    </div>

    <div class="form-group">
      <label for="description">Description du service :</label>
      <textarea name="description" id="description" required><?= htmlspecialchars($service['description']) ?></textarea>
      <p class="form-hint">Décrivez brièvement ce que le service propose ou couvre.</p>
    </div>

    <div class="form-group current-icon">
      <label>Icône actuelle :</label><br>
      <img src="service_ejms/uploads/<?= htmlspecialchars($service['icone']) ?>" title="Icône actuelle du service">
    </div>

    <div class="form-group">
      <label for="icone">Nouvelle Icône (optionnel) :</label>
      <input type="file" name="icone" id="icone">
      <p class="form-hint">Format recommandé : PNG ou JPG (60x60 px).</p>
    </div>

    <button type="submit">💾 Enregistrer les modifications</button>
  </form>
</div>
