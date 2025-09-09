<?php
require_once '../includes/db.php';

// Ajouter un nouveau réseau social
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO footer_socials (platform, icon_class, url, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([
        $_POST['platform'],
        $_POST['icon_class'],
        $_POST['url']
    ]);
    header("Location: liste_reseaux.php");
    exit;
}

// Supprimer un réseau social
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM footer_socials WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: liste_reseaux.php");
    exit;
}

// Récupération des réseaux sociaux
$stmt = $pdo->query("SELECT * FROM footer_socials ORDER BY id DESC");
$socials = $stmt->fetchAll();
?>

<style>
  .social-wrapper {
    padding: 40px 20px;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f9f9f9;
    color: #222;
  }

  .social-wrapper h2,
  .social-wrapper h5 {
    text-align: center;
    color: #e65100;
    margin-bottom: 20px;
    font-weight: bold;
  }

  .social-form {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  }

  .social-form label {
    font-weight: bold;
    display: block;
    margin-top: 15px;
    color: #f57c00;
  }

  .social-form input {
    width: 100%;
    padding: 14px;
    font-size: 1rem;
    border-radius: 10px;
    border: 1.5px solid #ccc;
    margin-top: 6px;
    margin-bottom: 16px;
  }

  .social-form input:focus {
    border-color: #f57c00;
    outline: none;
    box-shadow: 0 0 6px rgba(245,124,0,0.4);
  }

  .social-form button {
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

  .social-form button:hover {
    background: linear-gradient(to right, #2e7d32, #43a047);
  }

  .social-grid {
    max-width: 960px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
  }

  .social-card {
    background: #fff;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .social-info {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .social-info i {
    font-size: 2.4rem;
    color: #f57c00;
    min-width: 40px;
    text-align: center;
  }

  .social-info-details p {
    margin: 5px 0;
    font-size: 0.95rem;
    color: #444;
    word-break: break-word;
  }

  .social-info-details strong {
    color: #f57c00;
  }

  .social-info-details a {
    color: #2e7d32;
    text-decoration: none;
    font-weight: bold;
  }

  .social-info-details a:hover {
    text-decoration: underline;
  }

  .social-actions {
    margin-top: 20px;
    display: flex;
    gap: 10px;
  }

  .social-actions a {
    flex: 1;
    padding: 10px;
    text-align: center;
    border-radius: 10px;
    font-weight: bold;
    color: #fff;
    text-decoration: none;
    transition: transform 0.2s ease;
  }

  .btn-edit {
    background-color: #ffc107;
    color: #000;
  }

  .btn-edit:hover {
    background-color: #e0a800;
    transform: translateY(-2px);
  }

  .btn-delete {
    background-color: #dc3545;
  }

  .btn-delete:hover {
    background-color: #c82333;
    transform: translateY(-2px);
  }

  @media (max-width: 768px) {
    .social-actions {
      flex-direction: column;
    }
  }
</style>

<div class="social-wrapper">
  <h2>🌐 Réseaux sociaux</h2>

  <form class="social-form" method="post" novalidate>
    <h5>Ajouter un réseau social</h5>

    <label for="platform">Plateforme :</label>
    <input type="text" id="platform" name="platform" required>

    <label for="icon_class">Classe de l'icône :</label>
    <input type="text" id="icon_class" name="icon_class" placeholder="ex: fab fa-facebook" required>

    <label for="url">URL :</label>
    <input type="url" id="url" name="url" required>

    <button type="submit">➕ Ajouter</button>
  </form>

  <h5>Liste des réseaux sociaux</h5>
  <?php if (count($socials) === 0): ?>
    <p style="text-align:center; font-style: italic; color: #777;">Aucun réseau social enregistré.</p>
  <?php else: ?>
    <div class="social-grid">
      <?php foreach ($socials as $s): ?>
        <div class="social-card" tabindex="0">
          <div class="social-info">
            <i class="<?= htmlspecialchars($s['icon_class']) ?>" aria-hidden="true"></i>
            <div class="social-info-details">
              <p><strong>Plateforme :</strong> <?= htmlspecialchars($s['platform']) ?></p>
              <p><strong>Icône :</strong> <?= htmlspecialchars($s['icon_class']) ?></p>
              <p><strong>URL :</strong> <a href="<?= htmlspecialchars($s['url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($s['url']) ?></a></p>
            </div>
          </div>

          <div class="social-actions">
            <a href="admin.php?page=tableau_bord/modifier_liste_reseaux&id=<?= $s['id'] ?>" class="btn-edit">✏️ Modifier</a>
            <a href="admin.php?page=footer_socials/supprimer&id=<?= $s['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer ce réseau social ?');">🗑️ Supprimer</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
