<?php
require_once '../includes/db.php';

// Ajouter une nouvelle langue
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $code = $_POST['code'];
    $label = $_POST['label'];
    $is_default = isset($_POST['is_default']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO footer_languages (code, label, is_default, created_at, updated_at) 
                           VALUES (?, ?, ?, NOW(), NOW())");
    $stmt->execute([$code, $label, $is_default]);
    header("Location: liste_langue.php");
    exit;
}

// Supprimer une langue
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM footer_languages WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: liste_langue.php");
    exit;
}

// Lire toutes les langues
$stmt = $pdo->query("SELECT * FROM footer_languages ORDER BY id DESC");
$languages = $stmt->fetchAll();
?>

<!-- ✅ CSS localisé -->
<style>
  .footer-lang-wrapper {
    padding: 30px 20px;
    font-family: 'Segoe UI', sans-serif;
  }

  .footer-lang-wrapper h2,
  .footer-lang-wrapper h4 {
    text-align: center;
    color: #e65100;
    margin-bottom: 20px;
    font-weight: bold;
  }

  .footer-lang-form {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  }

  .footer-lang-form label {
    font-weight: bold;
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    color: #f57c00;
  }

  .footer-lang-form input[type="text"] {
    width: 100%;
    padding: 12px 14px;
    font-size: 1rem;
    border-radius: 10px;
    border: 1px solid #ccc;
    margin-bottom: 16px;
  }

  .footer-lang-form input[type="text"]:focus {
    border-color: #f57c00;
    outline: none;
    box-shadow: 0 0 5px rgba(245,124,0,0.4);
  }

  .footer-lang-form input[type="checkbox"] {
    margin-right: 8px;
  }

  .footer-lang-form button {
    background: linear-gradient(to right, #43a047, #2e7d32);
    color: #fff;
    border: none;
    padding: 14px 20px;
    font-size: 1.05rem;
    border-radius: 12px;
    cursor: pointer;
    font-weight: bold;
    width: 100%;
    margin-top: 10px;
    transition: background 0.3s ease;
  }

  .footer-lang-form button:hover {
    background: linear-gradient(to right, #2e7d32, #43a047);
  }

  .footer-lang-grid {
    max-width: 1000px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 24px;
  }

  .footer-lang-card {
    background: #fff;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .footer-lang-card p {
    margin: 8px 0;
    font-size: 0.95rem;
    color: #444;
  }

  .footer-lang-card strong {
    color: #f57c00;
  }

  .footer-lang-actions {
    margin-top: auto;
    display: flex;
    gap: 10px;
    margin-top: 20px;
  }

  .footer-lang-actions a {
    flex: 1;
    padding: 10px;
    text-align: center;
    border-radius: 10px;
    font-weight: bold;
    color: #fff;
    text-decoration: none;
    transition: transform 0.2s ease;
  }

  .footer-lang-actions .btn-edit {
    background-color: #ffc107;
    color: #000;
  }

  .footer-lang-actions .btn-edit:hover {
    background-color: #e0a800;
    transform: translateY(-2px);
  }

  .footer-lang-actions .btn-delete {
    background-color: #dc3545;
  }

  .footer-lang-actions .btn-delete:hover {
    background-color: #c82333;
    transform: translateY(-2px);
  }

  @media (max-width: 768px) {
    .footer-lang-actions {
      flex-direction: column;
    }
  }
</style>

<!-- ✅ HTML -->
<div class="footer-lang-wrapper">
  <h2>🌐 Langues - Footer</h2>

  <form class="footer-lang-form" action="" method="post" novalidate>
    <h4>Ajouter une Langue</h4>

    <label for="code">Code :</label>
    <input type="text" name="code" id="code" required placeholder="ex: fr, en, es">

    <label for="label">Libellé :</label>
    <input type="text" name="label" id="label" required placeholder="ex: Français, English, Español">

    <div style="margin: 10px 0;">
      <input type="checkbox" name="is_default" id="is_default">
      <label for="is_default" style="color: #f57c00; font-weight: 600;">Définir comme langue par défaut</label>
    </div>

    <button type="submit" name="add">Ajouter</button>
  </form>

  <h4>Liste des Langues</h4>
  <div class="footer-lang-grid">
    <?php foreach ($languages as $language): ?>
      <div class="footer-lang-card">
        <p><strong>ID :</strong> <?= $language['id'] ?></p>
        <p><strong>Code :</strong> <?= htmlspecialchars($language['code']) ?></p>
        <p><strong>Libellé :</strong> <?= htmlspecialchars($language['label']) ?></p>
        <p><strong>Langue par défaut :</strong> <?= $language['is_default'] ? 'Oui' : 'Non' ?></p>

        <div class="footer-lang-actions">
          <a href="admin.php?page=tableau_bord/modifier_langue&id=<?= $language['id'] ?>" class="btn-edit">✏️ Modifier</a>
          <a href="admin.php?page=footer_langues/supprimer&id=<?= $language['id'] ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette langue ?');">🗑️ Supprimer</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
