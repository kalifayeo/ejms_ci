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

// Récupérer tous les contacts
$stmt = $pdo->query("SELECT * FROM footer_contacts ORDER BY created_at DESC");
$contacts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des contacts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">📞 Gestion des contacts du pied de page</h2>

    <form method="post" class="card p-4 mb-4">
        <h5>Ajouter un contact</h5>
        <div class="mb-3">
            <label>Adresse :</label>
            <input type="text" name="address" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Téléphone :</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>WhatsApp :</label>
            <input type="text" name="whatsapp" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Google Maps (lien) :</label>
            <input type="url" name="google_map_link" class="form-control">
        </div>
        <button type="submit" name="add" class="btn btn-success">Ajouter</button>
    </form>

    <h4 class="mb-3">Liste des contacts enregistrés</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Adresse</th>
                <th>Téléphone</th>
                <th>WhatsApp</th>
                <th>Email</th>
                <th>Google Maps</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($contacts as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['address']) ?></td>
                <td><?= htmlspecialchars($c['phone']) ?></td>
                <td><?= htmlspecialchars($c['whatsapp']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><a href="<?= $c['google_map_link'] ?>" target="_blank">Voir</a></td>
                <td>
                    <a href="modifier_contact.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
                    <a href="contact_footer.php?delete=<?= $c['id'] ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
