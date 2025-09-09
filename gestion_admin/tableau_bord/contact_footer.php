<?php
require_once '../includes/db.php';

// Ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO footer_contacts (address, phone, whatsapp, email, google_map_link, created_at, updated_at)
                           VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->execute([
        $_POST['address'],
        $_POST['phone'],
        $_POST['whatsapp'],
        $_POST['email'],
        $_POST['google_map_link']
    ]);
    header("Location: contact_footer.php");
    exit;
}

// Suppression
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM footer_contacts WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: contact_footer.php");
    exit;
}

// Récupération des contacts
$stmt = $pdo->query("SELECT * FROM footer_contacts ORDER BY created_at DESC");
$contacts = $stmt->fetchAll();
?>

<!-- ✅ Style localisé pour cette section -->
<style>
  .footer-contact-wrapper {
    padding: 30px 20px;
    font-family: 'Segoe UI', sans-serif;
  }

  .footer-contact-wrapper h2,
  .footer-contact-wrapper h4 {
    text-align: center;
    color: #e65100;
    margin-bottom: 20px;
    font-weight: bold;
  }

  .footer-contact-form {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 25px 30px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  }

  .footer-contact-form label {
    font-weight: bold;
    display: block;
    margin-top: 15px;
    margin-bottom: 5px;
    color: #f57c00;
  }

  .footer-contact-form input {
    width: 100%;
    padding: 12px 14px;
    font-size: 1rem;
    border-radius: 10px;
    border: 1px solid #ccc;
    margin-bottom: 16px;
  }

  .footer-contact-form input:focus {
    border-color: #f57c00;
    outline: none;
    box-shadow: 0 0 5px rgba(245,124,0,0.4);
  }

  .footer-contact-form button {
    background: linear-gradient(to right, #43a047, #2e7d32);
    color: #fff;
    border: none;
    padding: 14px 20px;
    font-size: 1.05rem;
    border-radius: 12px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 10px;
    width: 100%;
    transition: background 0.3s ease;
  }

  .footer-contact-form button:hover {
    background: linear-gradient(to right, #2e7d32, #43a047);
  }

  .footer-contacts-list {
    max-width: 1000px;
    margin: 40px auto 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
  }

  .footer-contact-card {
    background: #fff;
    padding: 20px;
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
  }

  .footer-contact-card p {
    margin-bottom: 12px;
    line-height: 1.4;
    color: #444;
  }

  .footer-contact-card p strong {
    color: #e65100;
  }

  .footer-contact-card a {
    color: #f57c00;
    text-decoration: none;
    font-weight: bold;
  }

  .footer-contact-card a:hover {
    text-decoration: underline;
    color: #e65100;
  }

  .footer-contact-actions {
    margin-top: 15px;
    display: flex;
    gap: 12px;
  }

  .footer-contact-actions a {
    flex: 1;
    padding: 10px 0;
    border-radius: 10px;
    text-align: center;
    font-weight: bold;
    text-decoration: none;
    color: #fff;
  }

  .footer-contact-actions .edit-btn {
    background: #ffc107;
    color: #000;
  }

  .footer-contact-actions .delete-btn {
    background: #dc3545;
  }

  @media (max-width: 768px) {
    .footer-contact-actions {
      flex-direction: column;
    }
  }
</style>

<!-- ✅ Contenu HTML -->
<div class="footer-contact-wrapper">
  <h2>📞 Gestion des contacts du pied de page</h2>

  <form method="post" class="footer-contact-form">
    <h4>Ajouter un contact</h4>

    <label for="address">Adresse :</label>
    <input type="text" name="address" id="address" required placeholder="Ex : 123 Rue Exemple, Abidjan">

    <label for="phone">Téléphone :</label>
    <input type="text" name="phone" id="phone" required placeholder="+225 07 00 00 00">

    <label for="whatsapp">WhatsApp :</label>
    <input type="text" name="whatsapp" id="whatsapp" placeholder="+225 07 00 00 00">

    <label for="email">Email :</label>
    <input type="email" name="email" id="email" required placeholder="contact@ejms.com">

    <label for="google_map_link">Lien Google Maps :</label>
    <input type="url" name="google_map_link" id="google_map_link" placeholder="https://maps.google.com/...">

    <button type="submit" name="add">Ajouter</button>
  </form>

  <h4>Liste des contacts enregistrés</h4>
  <div class="footer-contacts-list">
    <?php foreach ($contacts as $c): ?>
      <div class="footer-contact-card">
        <p><strong>Adresse :</strong> <?= htmlspecialchars($c['address']) ?></p>
        <p><strong>Téléphone :</strong> <?= htmlspecialchars($c['phone']) ?></p>
        <p><strong>WhatsApp :</strong> <?= htmlspecialchars($c['whatsapp']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($c['email']) ?></p>
        <p><strong>Google Maps :</strong>
          <?php if ($c['google_map_link']): ?>
            <a href="<?= htmlspecialchars($c['google_map_link']) ?>" target="_blank">Voir</a>
          <?php else: ?>
            Aucun lien
          <?php endif; ?>
        </p>
        <div class="footer-contact-actions">
          <a href="admin.php?page=tableau_bord/modifier_contact&id=<?= $c['id'] ?>" class="edit-btn">✏️ Modifier</a>
          <a href="admin.php?page=tableau_bord/supprimer_contact&id=<?= $c['id'] ?>" class="delete-btn" onclick="return confirm('Supprimer ce contact ?');">🗑️ Supprimer</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
