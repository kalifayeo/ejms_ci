<?php
require_once '../includes/db.php';

// Ajouter une nouvelle ligne
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $legal_mentions = $_POST['legal_mentions'];
    $privacy_policy = $_POST['privacy_policy'];
    $company_name = $_POST['company_name'];
    $registration_number = $_POST['registration_number'];
    $nif = $_POST['nif'];

    $stmt = $pdo->prepare("INSERT INTO footer_legal (legal_mentions, privacy_policy, company_name, registration_number, nif, created_at, updated_at) 
                           VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->execute([$legal_mentions, $privacy_policy, $company_name, $registration_number, $nif]);
    header("Location: liste_legal.php");
    exit;
}

// Supprimer une ligne
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM footer_legal WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: liste_legal.php");
    exit;
}

// Lire les données
$stmt = $pdo->query("SELECT * FROM footer_legal ORDER BY id DESC");
$legals = $stmt->fetchAll();
?>

<!-- ✅ STYLE LOCALISÉ -->
<style>
  .footer-legal-wrapper {
    padding: 40px 20px;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f9f9f9;
    color: #222;
  }

  .footer-legal-wrapper h2,
  .footer-legal-wrapper h4 {
    text-align: center;
    color: #e65100;
    margin-bottom: 20px;
    font-weight: bold;
  }

  .footer-legal-form {
    max-width: 700px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  }

  .footer-legal-form label {
    font-weight: bold;
    display: block;
    margin-top: 15px;
    color: #f57c00;
  }

  .footer-legal-form input[type="text"],
  .footer-legal-form textarea {
    width: 100%;
    padding: 14px;
    font-size: 1rem;
    border-radius: 10px;
    border: 1.5px solid #ccc;
    margin-top: 6px;
    margin-bottom: 16px;
    resize: vertical;
    min-height: 80px;
  }

  .footer-legal-form input:focus,
  .footer-legal-form textarea:focus {
    border-color: #f57c00;
    outline: none;
    box-shadow: 0 0 6px rgba(245,124,0,0.4);
  }

  .footer-legal-form button {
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

  .footer-legal-form button:hover {
    background: linear-gradient(to right, #2e7d32, #43a047);
  }

  .footer-legal-grid {
    max-width: 1000px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 24px;
  }

  .footer-legal-card {
    background: #fff;
    padding: 24px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .footer-legal-card p {
    margin: 10px 0;
    font-size: 0.95rem;
    color: #444;
    white-space: pre-line;
  }

  .footer-legal-card strong {
    color: #f57c00;
  }

  .footer-legal-actions {
    margin-top: 20px;
    display: flex;
    gap: 10px;
  }

  .footer-legal-actions a {
    flex: 1;
    padding: 10px;
    text-align: center;
    border-radius: 10px;
    font-weight: bold;
    color: #fff;
    text-decoration: none;
    transition: transform 0.2s ease;
  }

  .footer-legal-actions .btn-edit {
    background-color: #ffc107;
    color: #000;
  }

  .footer-legal-actions .btn-edit:hover {
    background-color: #e0a800;
    transform: translateY(-2px);
  }

  .footer-legal-actions .btn-delete {
    background-color: #dc3545;
  }

  .footer-legal-actions .btn-delete:hover {
    background-color: #c82333;
    transform: translateY(-2px);
  }

  @media (max-width: 768px) {
    .footer-legal-actions {
      flex-direction: column;
    }
  }
</style>

<!-- ✅ HTML -->
<div class="footer-legal-wrapper">
  <h2>⚖️ Mentions Légales - Footer</h2>

  <form class="footer-legal-form" action="" method="post" novalidate>
    <h4>Ajouter une Mention Légale</h4>

    <label for="legal_mentions">Mentions Légales :</label>
    <textarea name="legal_mentions" id="legal_mentions" required placeholder="Texte des mentions légales..."></textarea>

    <label for="privacy_policy">Politique de Confidentialité :</label>
    <textarea name="privacy_policy" id="privacy_policy" required placeholder="Texte de la politique de confidentialité..."></textarea>

    <label for="company_name">Nom de la société :</label>
    <input type="text" name="company_name" id="company_name" required placeholder="Nom de la société">

    <label for="registration_number">Numéro d'enregistrement :</label>
    <input type="text" name="registration_number" id="registration_number" required placeholder="Numéro d'enregistrement">

    <label for="nif">NIF :</label>
    <input type="text" name="nif" id="nif" required placeholder="Numéro d'identification fiscale">

    <button type="submit" name="add">Ajouter</button>
  </form>

  <h4>Liste des Mentions Légales</h4>
  <div class="footer-legal-grid">
    <?php foreach ($legals as $legal): ?>
      <div class="footer-legal-card" tabindex="0" aria-label="Mention légale #<?= $legal['id'] ?>">
        <p><strong>ID :</strong> <?= $legal['id'] ?></p>
        <p><strong>Mentions Légales :</strong><br><?= nl2br(htmlspecialchars($legal['legal_mentions'])) ?></p>
        <p><strong>Politique de Confidentialité :</strong><br><?= nl2br(htmlspecialchars($legal['privacy_policy'])) ?></p>
        <p><strong>Société :</strong> <?= htmlspecialchars($legal['company_name']) ?></p>
        <p><strong>Numéro d'enregistrement :</strong> <?= htmlspecialchars($legal['registration_number']) ?></p>
        <p><strong>NIF :</strong> <?= htmlspecialchars($legal['nif']) ?></p>

        <div class="footer-legal-actions">
          <a href="admin.php?page=tableau_bord/modifier_legal&id=<?= $legal['id'] ?>" class="btn-edit">✏️ Modifier</a>
          <a href="admin.php?page=footer_legals/supprimer&id=<?= $legal['id'] ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette mention légale ?');">🗑️ Supprimer</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
