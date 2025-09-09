<?php
require_once '../includes/db.php';

// Vérifier l'ID passé en GET
if (!isset($_GET['id'])) {
    header("Location: contact_footer.php");
    exit;
}

$id = $_GET['id'];

// Récupération des données existantes
$stmt = $pdo->prepare("SELECT * FROM footer_contacts WHERE id = ?");
$stmt->execute([$id]);
$contact = $stmt->fetch();

if (!$contact) {
    echo "Contact non trouvé.";
    exit;
}

// Mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE footer_contacts 
                           SET address = ?, phone = ?, whatsapp = ?, email = ?, google_map_link = ?, updated_at = NOW() 
                           WHERE id = ?");
    $stmt->execute([
        $_POST['address'],
        $_POST['phone'],
        $_POST['whatsapp'],
        $_POST['email'],
        $_POST['google_map_link'],
        $id
    ]);
    header("Location: contact_footer.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">✏️ Modifier le contact</h2>

    <form method="post" class="card p-4">
        <div class="mb-3">
            <label>Adresse :</label>
            <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($contact['address']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Téléphone :</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($contact['phone']) ?>" required>
        </div>
        <div class="mb-3">
            <label>WhatsApp :</label>
            <input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($contact['whatsapp']) ?>">
        </div>
        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($contact['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Google Maps (lien) :</label>
            <input type="url" name="google_map_link" class="form-control" value="<?= htmlspecialchars($contact['google_map_link']) ?>">
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        <a href="contact_footer.php" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>
