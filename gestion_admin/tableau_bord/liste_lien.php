<?php
require_once '../includes/db.php';

// Ajouter un lien
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO footer_links (label, url, type, position, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([
        $_POST['label'],
        $_POST['url'],
        $_POST['type'],
        $_POST['position']
    ]);
    header("Location: liste_lien.php");
    exit;
}

// Supprimer un lien
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM footer_links WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: liste_lien.php");
    exit;
}

// Récupérer tous les liens
$stmt = $pdo->query("SELECT * FROM footer_links ORDER BY type ASC, position ASC");
$links = $stmt->fetchAll();
?>

<style>
  .footer-link-wrapper {
    padding: 40px 20px;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f9f9f9;
    color: #222;
  }

  .footer-link-wrapper h2,
  .footer-link-wrapper h5 {
    text-align: center;
    color: #e65100;
    margin-bottom: 20px;
    font-weight: bold;
  }

  .footer-link-form {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  }

  .footer-link-form label {
    font-weight: bold;
    display: block;
    margin-top: 15px;
    color: #f57c00;
  }

  .footer-link-form input,
  .footer-link-form select {
    width: 100%;
    padding: 14px;
    font-size: 1rem;
    border-radius: 10px;
    border: 1.5px solid #ccc;
    margin-top: 6px;
    margin-bottom: 16px;
  }

  .footer-link-form input:focus,
  .footer-link-form select:focus {
    border-color: #f57c00;
    outline: none;
    box-shadow: 0 0 6px rgba(245,124,0,0.4);
  }

  .footer-link-form button {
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

  .footer-link-form button:hover {
    background: linear-gradient(to right, #2e7d32, #43a047);
  }

  .footer-link-grid {
    max-width: 960px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
  }

  .footer-link-card {
    background: #fff;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .footer-link-card p {
    margin: 10px 0;
    font-size: 0.95rem;
    color: #444;
    word-break: break-word;
  }

  .footer-link-card strong {
    color: #f57c00;
  }

  .footer-link-card a {
    color: #2e7d32;
    text-decoration: none;
    font-weight: bold;
  }

  .footer-link-card a:hover {
    text-decoration: underline;
  }

  .footer-link-actions {
    margin-top: 20px;
    display: flex;
    gap: 10px;
  }

  .footer-link-actions a {
    flex: 1;
    padding: 10px;
    text-align: center;
    border-radius: 10px;
    font-weight: bold;
    color: #fff;
    text-decoration: none;
    transition: transform 0.2s ease;
  }

  .footer-link-actions .btn-edit {
    background-color: #ffc107;
    color: #000;
  }

  .footer-link-actions .btn-edit:hover {
    background-color: #e0a800;
    transform: translateY(-2px);
  }

  .footer-link-actions .btn-delete {
    background-color: #dc3545;
  }

  .footer-link-actions .btn-delete:hover {
    background-color: #c82333;
    transform: translateY(-2px);
  }

  @media (max-width: 768px) {
    .footer-link-actions {
      flex-direction: column;
    }
  }
</style>

<div class="footer-link-wrapper">
  <h2>🔗 Liens du footer</h2>

  <form class="footer-link-form" method="post" novalidate>
    <h5>Ajouter un lien</h5>

    <label for="label">Label :</label>
    <input type="text" id="label" name="label" required>

    <label for="url">URL :</label>
    <input type="text" id="url" name="url" placeholder="../services/application.php" required>

    <label for="type">Type :</label>
    <select id="type" name="type" required>
        <option value="service">Service</option>
        <option value="support">Support</option>
        <option value="legal">Legal</option>
        <option value="sitemap">Sitemap</option>
    </select>

    <label for="position">Position :</label>
    <input type="number" id="position" name="position" required>

    <button type="submit" name="add">Ajouter</button>
  </form>

  <h5>Liste des liens</h5>
  <?php if (count($links) === 0): ?>
    <p style="text-align:center; font-style: italic; color: #777;">Aucun lien enregistré.</p>
  <?php else: ?>
  <div class="footer-link-grid">
    <?php foreach ($links as $link): ?>
      <div class="footer-link-card" tabindex="0">
        <p><strong>Label :</strong> <?= htmlspecialchars($link['label']) ?></p>
        <p><strong>URL :</strong> <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank"><?= htmlspecialchars($link['url']) ?></a></p>
        <p><strong>Type :</strong> <?= htmlspecialchars($link['type']) ?></p>
        <p><strong>Position :</strong> <?= htmlspecialchars($link['position']) ?></p>

        <div class="footer-link-actions">
          <a href="admin.php?page=tableau_bord/modifier_lien_element&id=<?= $link['id'] ?>" class="btn-edit">✏️ Modifier</a>
          <a href="admin.php?page=footer_liens/supprimer&id=<?= $link['id'] ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce lien ?');">🗑️ Supprimer</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
