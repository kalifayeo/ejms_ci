<?php
require_once '../includes/db.php';

// Suppression AJAX
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $idToDelete = (int)$_GET['delete_id'];

    // Supprimer la photo si elle existe
    $stmt = $pdo->prepare("SELECT photo FROM equipe WHERE id = ?");
    $stmt->execute([$idToDelete]);
    $membre = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($membre && !empty($membre['photo']) && file_exists("uploads/" . $membre['photo'])) {
        unlink("uploads/" . $membre['photo']);
    }

    $stmt = $pdo->prepare("DELETE FROM equipe WHERE id = ?");
    $success = $stmt->execute([$idToDelete]);

    echo json_encode(['success' => $success]);
    exit;
}

// Récupération des membres
$stmt = $pdo->query("SELECT * FROM equipe ORDER BY id DESC");
$equipe = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
  :root {
    --orange: #ff6f00;
    --orange-dark: #e65100;
    --green: #2ecc71;
    --red: #e74c3c;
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

  .btn {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: var(--shadow);
    cursor: pointer;
  }

  .btn.add {
    background-color: var(--green);
    color: var(--white);
    display: block;
    margin: 0 auto 40px;
    text-align: center;
    width: fit-content;
  }

  .btn.edit {
    background-color: var(--orange);
    color: var(--white);
  }

  .btn.delete {
    background-color: var(--red);
    color: var(--white);
  }

  .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
  }

  .team-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    max-width: 1200px;
    margin: 0 auto;
    font-family: 'Inter', sans-serif;
    color: var(--text);
  }

  .team-card {
    background-color: var(--white);
    border-radius: 16px;
    padding: 25px;
    box-shadow: var(--shadow);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .team-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  }

  .team-card img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 20px;
    border: 3px solid var(--orange);
  }

  .team-card h3 {
    font-size: 1.2rem;
    color: var(--orange-dark);
    margin-bottom: 8px;
  }

  .team-card p {
    font-size: 0.95rem;
    margin-bottom: 5px;
    line-height: 1.4;
  }

  .team-card .actions {
    margin-top: 15px;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
  }
</style>

<h1>👥 Liste des membres de l’équipe</h1>

<a href="admin.php?page=admin_apropos/equipe/modifier_equipe" class="btn add">➕ Ajouter un membre</a>

<div class="team-container">
  <?php foreach ($equipe as $membre): ?>
    <div class="team-card" id="card-<?= $membre['id'] ?>">
      <?php if (!empty($membre['photo'])): ?>
        <img src="uploads/<?= htmlspecialchars($membre['photo']) ?>" alt="Photo">
      <?php else: ?>
        <img src="https://via.placeholder.com/100?text=?" alt="Photo par défaut">
      <?php endif; ?>

      <h3><?= htmlspecialchars($membre['nom']) ?></h3>
      <p><strong><?= htmlspecialchars($membre['poste']) ?></strong></p>
      <p><?= nl2br(htmlspecialchars($membre['bio'])) ?></p>

      <div class="actions">
        <a href="admin.php?page=admin_apropos/equipe/modifier_equipe&id=<?= $membre['id'] ?>" class="btn edit">✏️ Modifier</a>
        <a href="#" class="btn delete" onclick="deleteMembre(<?= $membre['id'] ?>); return false;">🗑 Supprimer</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<script>
  function deleteMembre(id) {
    if (confirm("Voulez-vous vraiment supprimer ce membre ?")) {
      fetch(window.location.pathname + "?delete_id=" + id)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            document.getElementById('card-' + id).remove();
          } else {
            alert("Erreur lors de la suppression.");
          }
        }).catch(error => {
          console.error("Erreur AJAX :", error);
          alert("Erreur réseau.");
        });
    }
  }
</script>
