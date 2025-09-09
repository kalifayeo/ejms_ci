<?php
require_once '../includes/db.php';

// Suppression si demandée
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM stats_apropos WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php?page=admin_apropos&view=liste_stats");
    exit;
}

// Récupération des statistiques
$stats = $pdo->query("SELECT * FROM stats_apropos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
  :root {
    --orange: #f57c00;
    --orange-dark: #e65100;
    --green: #43a047;
    --green-dark: #2e7d32;
    --bg: #f9f9f9;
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
    font-size: 2.4rem;
    margin-bottom: 30px;
    color: var(--orange-dark);
  }

  .btn {
    display: block;
    background-color: var(--green);
    color: var(--white);
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    max-width: 250px;
    margin: 0 auto 40px auto;
    transition: background-color 0.3s ease, transform 0.2s ease;
  }

  .btn:hover {
    background-color: var(--green-dark);
    transform: translateY(-2px);
  }

  .stat-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
  }

  .stat-card {
    background-color: var(--white);
    border-radius: 12px;
    box-shadow: var(--shadow);
    padding: 20px;
    width: 280px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  }

  .stat-icon {
    font-size: 2.5rem;
    color: var(--green-dark);
    margin-bottom: 12px;
  }

  .stat-titre {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--orange-dark);
  }

  .stat-valeur {
    font-size: 1.6rem;
    font-weight: bold;
    margin: 10px 0;
  }

  .stat-actions a {
    display: inline-block;
    margin-right: 10px;
    color: var(--orange);
    font-weight: 500;
    text-decoration: none;
  }

  .stat-actions a:hover {
    text-decoration: underline;
  }

  @media (max-width: 600px) {
    .stat-card {
      width: 100%;
    }
  }
</style>

<h1>📊 Statistiques du site</h1>

<a href="admin.php?page=admin_apropos/stats/modifier_stats" class="btn">➕ Ajouter une statistique</a>

<div class="stat-grid">
  <?php foreach ($stats as $stat): ?>
    <div class="stat-card">
      <div class="stat-icon"><i class="<?= htmlspecialchars($stat['icone']) ?>"></i></div>
      <div class="stat-titre"><?= htmlspecialchars($stat['titre']) ?></div>
      <div class="stat-valeur"><?= htmlspecialchars($stat['valeur']) ?></div>
      <div class="stat-actions">
        <a href="admin.php?page=admin_apropos/stats/modifier_stats&id=<?= $stat['id'] ?>">✏️ Modifier</a>
        <a href="admin.php?page=admin_apropos&view=liste_stats&delete=<?= $stat['id'] ?>" onclick="return confirm('Supprimer cette statistique ?')">🗑️ Supprimer</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>
