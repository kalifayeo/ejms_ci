<?php
require_once '../includes/db.php';

// Récupérer les informations légales existantes
$stmt = $pdo->query("SELECT * FROM footer_legal LIMIT 1");
$legal = $stmt->fetch();

// Ajouter ou mettre à jour les informations légales
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si une ligne existe déjà, on met à jour
    if ($legal) {
        $stmt = $pdo->prepare("UPDATE footer_legal SET legal_mentions = ?, privacy_policy = ?, company_name = ?, registration_number = ?, nif = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([
            $_POST['legal_mentions'],
            $_POST['privacy_policy'],
            $_POST['company_name'],
            $_POST['registration_number'],
            $_POST['nif'],
            $legal['id']
        ]);
    } else {
        // Si aucune ligne n'existe, on ajoute une nouvelle entrée
        $stmt = $pdo->prepare("INSERT INTO footer_legal (legal_mentions, privacy_policy, company_name, registration_number, nif, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute([
            $_POST['legal_mentions'],
            $_POST['privacy_policy'],
            $_POST['company_name'],
            $_POST['registration_number'],
            $_POST['nif']
        ]);
    }
    header("Location: liste_legal.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier les informations légales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">⚖️ Modifier les informations légales</h2>

    <form method="post" class="card p-4 mb-4">
        <h5>Mettre à jour les informations légales</h5>
        <div class="mb-3">
            <label for="legal_mentions">Mentions légales :</label>
            <textarea name="legal_mentions" class="form-control" rows="4" required><?= htmlspecialchars($legal['legal_mentions'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label for="privacy_policy">Politique de confidentialité :</label>
            <textarea name="privacy_policy" class="form-control" rows="4" required><?= htmlspecialchars($legal['privacy_policy'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label for="company_name">Nom de la société :</label>
            <input type="text" name="company_name" class="form-control" value="<?= htmlspecialchars($legal['company_name'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="registration_number">Numéro d'enregistrement :</label>
            <input type="text" name="registration_number" class="form-control" value="<?= htmlspecialchars($legal['registration_number'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="nif">NIF :</label>
            <input type="text" name="nif" class="form-control" value="<?= htmlspecialchars($legal['nif'] ?? '') ?>" required>
        </div>
        <button type="submit" class="btn btn-success">✅ Sauvegarder</button>
    </form>

    <a href="liste_legal.php" class="btn btn-secondary">Retour à la liste</a>
</div>
</body>
</html>
