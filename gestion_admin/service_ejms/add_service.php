<?php
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date = date('Y-m-d');

    $icone = $_FILES['icone']['name'];
    $tmp_name = $_FILES['icone']['tmp_name'];
    move_uploaded_file($tmp_name, "uploads/" . $icone);

    $stmt = $pdo->prepare("INSERT INTO services (titre, description, icone, date_ajout) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titre, $description, $icone, $date]);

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
    border-left: 6px solid #f97316;
  }

  .form-container h2 {
    text-align: center;
    color: #f97316;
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

  button[type="submit"] {
    background-color: #10b981;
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
    background-color: #0d9488;
  }

  @media (max-width: 600px) {
    .form-container {
      padding: 25px;
    }
  }
</style>

<div class="form-container">
  <h2>➕ Ajouter un Nouveau Service</h2>
  <p class="subtitle">
    Remplissez les champs ci-dessous pour enregistrer un nouveau service dans la base de données.  
    Assurez-vous d’être précis pour une bonne présentation sur le site.
  </p>

  <form method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label for="titre">Titre du service :</label>
      <input type="text" name="titre" id="titre" required>
      <p class="form-hint">Exemple : Dépannage, Installation de logiciels, Sécurité réseau...</p>
    </div>

    <div class="form-group">
      <label for="description">Description du service :</label>
      <textarea name="description" id="description" required></textarea>
      <p class="form-hint">Décrivez les prestations que vous offrez dans ce service.</p>
    </div>

    <div class="form-group">
      <label for="icone">Icône du service :</label>
      <input type="file" name="icone" id="icone" required>
      <p class="form-hint">Choisissez une image représentative (PNG ou JPG, 60x60 px recommandé).</p>
    </div>

    <button type="submit">✅ Enregistrer le service</button>
  </form>
</div>
