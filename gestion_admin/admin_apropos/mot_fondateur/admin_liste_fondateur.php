<?php
require_once '../includes/db.php';

// Suppression si besoin
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM mot_fondateur WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php?page=admin_apropos/mot_fondateur/admin_liste_fondateur");
    exit;
}

// Récupération des données
$stmt = $pdo->query("SELECT * FROM mot_fondateur");
$fondateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
  :root {
    --orange: #f57c00;
    --orange-dark: #e65100;
    --green: #43a047;
    --green-dark: #2e7d32;
    --bg: #fdfdfd;
    --white: #fff;
    --text: #333;
    --shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  h1 {
    text-align: center;
    font-size: 2.2rem;
    margin-bottom: 30px;
    color: var(--orange-dark);
    font-family: 'Inter', sans-serif;
  }

  .btn {
    padding: 10px 18px;
    background-color: var(--green);
    color: var(--white);
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    display: inline-block;
    box-shadow: var(--shadow);
    transition: all 0.3s ease;
    font-size: 0.95rem;
  }

  .btn:hover {
    background-color: var(--green-dark);
    transform: translateY(-2px);
  }

  .btn-danger {
    background-color: var(--orange);
  }

  .btn-danger:hover {
    background-color: var(--orange-dark);
  }

  .fondateur-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    max-width: 1200px;
    margin: 0 auto;
    font-family: 'Inter', sans-serif;
    color: var(--text);
  }

  .card {
    background-color: var(--white);
    padding: 25px 20px;
    border-radius: 20px;
    box-shadow: var(--shadow);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: transform 0.2s ease;
  }

  .card:hover {
    transform: translateY(-4px);
  }

  .card img {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--orange);
    margin-bottom: 10px;
  }

  .card h2 {
    font-size: 1.2rem;
    color: var(--orange-dark);
    margin-bottom: 4px;
  }

  .card .fonction {
    font-size: 0.95rem;
    color: #666;
    margin-bottom: 10px;
  }

  .card .message {
    font-size: 0.95rem;
    color: var(--text);
    text-align: justify;
    line-height: 1.5;
    margin-bottom: 15px;
    overflow: hidden;
    max-height: 4.5em;
  }

  .card .actions {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
  }

  .top-action {
    text-align: center;
    margin-bottom: 30px;
  }

  .top-action .btn::before {
    content: "➕ ";
  }

  .btn::before {
    font-weight: normal;
  }

  .btn-danger::before {
    content: "🗑️ ";
  }

  .btn:not(.btn-danger):not(.top-action .btn)::before {
    content: "✏️ ";
  }
</style>

<h1>📜 Mots du fondateur</h1>

<div class="top-action">
  <a href="admin.php?page=admin_apropos/mot_fondateur/admin_modifier_fondateur" class="btn">Ajouter un mot</a>
</div>

<div class="fondateur-container">
  <?php foreach ($fondateurs as $fondateur): ?>
    <div class="card">
      <?php if (!empty($fondateur['photo'])): ?>
        <img src="uploads/<?= htmlspecialchars($fondateur['photo']) ?>" alt="Photo">
      <?php endif; ?>
      <h2><?= htmlspecialchars($fondateur['nom']) ?></h2>
      <div class="fonction"><?= htmlspecialchars($fondateur['fonction']) ?></div>
      <div class="message"><?= nl2br(htmlspecialchars(substr($fondateur['message'], 0, 200))) ?>...</div>
      <div class="actions">
        <a href="admin.php?page=admin_apropos/mot_fondateur/admin_modifier_fondateur&id=<?= $fondateur['id'] ?>" class="btn">Modifier</a>
        <a href="admin.php?page=admin_apropos/mot_fondateur/admin_liste_fondateur&delete=<?= $fondateur['id'] ?>" class="btn btn-danger" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>
