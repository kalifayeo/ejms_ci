<?php
require_once '../includes/db.php';

// Ajouter une nouvelle ligne
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $description = $_POST['description'];
    $copyright = $_POST['copyright'];
    $logo_url = '';

    if (!empty($_FILES['logo']['name'])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["logo"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["logo"]["tmp_name"], $targetFile)) {
            $logo_url = "uploads/" . $fileName;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO footer_company_info (logo_url, description, copyright, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
    $stmt->execute([$logo_url, $description, $copyright]);
    header("Location: lien_logo.php");
    exit;
}

// Supprimer une ligne
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM footer_company_info WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: lien_logo.php");
    exit;
}

// Lire toutes les données
$stmt = $pdo->query("SELECT * FROM footer_company_info ORDER BY id DESC");
$companies = $stmt->fetchAll();
?>

<!-- ✅ CSS localisé pour éviter les conflits -->
<style>
  .footer-company-wrapper {
    padding: 30px 20px;
    font-family: 'Segoe UI', sans-serif;
  }

  .footer-company-wrapper h2,
  .footer-company-wrapper h4 {
    text-align: center;
    color: #e65100;
    margin-bottom: 20px;
    font-weight: bold;
  }

  .footer-company-form {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  }

  .footer-company-form label {
    font-weight: bold;
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    color: #f57c00;
  }

  .footer-company-form input[type="text"],
  .footer-company-form textarea {
    width: 100%;
    padding: 12px 14px;
    font-size: 1rem;
    border-radius: 10px;
    border: 1px solid #ccc;
    margin-bottom: 16px;
    resize: vertical;
  }

  .footer-company-form input:focus,
  .footer-company-form textarea:focus {
    border-color: #f57c00;
    outline: none;
    box-shadow: 0 0 5px rgba(245,124,0,0.4);
  }

  .footer-company-form input[type="file"] {
    margin-bottom: 20px;
  }

  .footer-company-form button {
    background: linear-gradient(to right, #43a047, #2e7d32);
    color: #fff;
    border: none;
    padding: 14px 20px;
    font-size: 1.05rem;
    border-radius: 12px;
    cursor: pointer;
    font-weight: bold;
    width: 100%;
    transition: background 0.3s ease;
  }

  .footer-company-form button:hover {
    background: linear-gradient(to right, #2e7d32, #43a047);
  }

  .footer-company-grid {
    max-width: 1000px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
  }

  .footer-company-card {
    background: #fff;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .footer-company-card .logo {
    max-width: 120px;
    max-height: 80px;
    object-fit: contain;
    margin: auto auto 16px auto;
  }

  .footer-company-description {
    color: #444;
    margin-bottom: 12px;
    font-size: 0.95rem;
  }

  .footer-company-copyright {
    color: #e65100;
    font-weight: bold;
    margin-bottom: 14px;
  }

  .footer-company-actions {
    margin-top: auto;
    display: flex;
    gap: 10px;
  }

  .footer-company-actions a {
    flex: 1;
    padding: 10px;
    text-align: center;
    border-radius: 10px;
    font-weight: bold;
    color: #fff;
    text-decoration: none;
    transition: transform 0.2s ease;
  }

  .footer-company-actions .edit-btn {
    background-color: #ffc107;
    color: #000;
  }

  .footer-company-actions .edit-btn:hover {
    background-color: #e0a800;
    transform: translateY(-2px);
  }

  .footer-company-actions .delete-btn {
    background-color: #dc3545;
  }

  .footer-company-actions .delete-btn:hover {
    background-color: #c82333;
    transform: translateY(-2px);
  }

  @media (max-width: 768px) {
    .footer-company-actions {
      flex-direction: column;
    }
  }
</style>

<!-- ✅ HTML -->
<div class="footer-company-wrapper">
  <h2>📌 Informations sur la société (footer)</h2>

  <form class="footer-company-form" action="" method="post" enctype="multipart/form-data" novalidate>
    <h4>Ajouter une information</h4>

    <label for="logo">Logo :</label>
    <input type="file" name="logo" id="logo" accept="image/*">

    <label for="description">Description :</label>
    <textarea name="description" id="description" required placeholder="Description de la société..."></textarea>

    <label for="copyright">Copyright :</label>
    <input type="text" name="copyright" id="copyright" required placeholder="© 2024 Société XYZ">

    <button type="submit" name="add">Ajouter</button>
  </form>

  <h4>Liste des informations</h4>
  <div class="footer-company-grid">
    <?php foreach ($companies as $c): ?>
      <div class="footer-company-card" tabindex="0" aria-label="Info société #<?= $c['id'] ?>">
        <?php if ($c['logo_url']): ?>
          <img src="<?= htmlspecialchars($c['logo_url']) ?>" alt="Logo société" class="logo">
        <?php else: ?>
          <div style="height:80px; background:#eee; border-radius:12px; display:flex; align-items:center; justify-content:center; color:#aaa; font-style:italic;">
            Pas de logo
          </div>
        <?php endif; ?>

        <div class="footer-company-description"><?= nl2br(htmlspecialchars($c['description'])) ?></div>
        <div class="footer-company-copyright"><?= htmlspecialchars($c['copyright']) ?></div>

        <div class="footer-company-actions">
          <a href="admin.php?page=tableau_bord/modifier_lien_logo&id=<?= $c['id'] ?>" class="edit-btn">✏️ Modifier</a>
          <a href="admin.php?page=footer_societe/supprimer&id=<?= $c['id'] ?>" class="delete-btn" onclick="return confirm('Supprimer cette information ?');">🗑️ Supprimer</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
