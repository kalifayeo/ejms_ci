<?php
require_once '../includes/db.php';

$uploadSuccess = '';
$uploadErrors = [];

// Traitement du formulaire de téléchargement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['logo'])) {
    $file = $_FILES['logo'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions)) {
        $uploadErrors[] = "❌ Seules les images JPG, JPEG, PNG, GIF sont autorisées.";
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $uploadErrors[] = "❌ Le fichier est trop volumineux. (Max : 2 Mo)";
    }

    if (empty($uploadErrors)) {
        $uploadDir = '../EJMS/';
        $fileName = uniqid('logo_', true) . '.' . $extension;
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            $query = "UPDATE parametres SET logo_url = :logo_url WHERE id = 1";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':logo_url', $filePath);

            if ($stmt->execute()) {
                $uploadSuccess = "✅ Le logo a été mis à jour avec succès.";
            } else {
                $uploadErrors[] = "❌ Erreur lors de la mise à jour en base de données.";
            }
        } else {
            $uploadErrors[] = "❌ Échec du téléchargement du fichier.";
        }
    }
}

// Récupération du logo actuel
$currentLogo = '';
$query = "SELECT logo_url FROM parametres WHERE id = 1";
$stmt = $pdo->query($query);
$currentLogo = $stmt->fetch(PDO::FETCH_ASSOC)['logo_url'] ?? '';
?>

<h2 style="text-align:center; font-size:2rem; margin-bottom:20px; color:#e65100;">🖼️ Changer le logo</h2>

<?php if ($uploadSuccess): ?>
    <div class="alert-success"><?= htmlspecialchars($uploadSuccess) ?></div>
<?php endif; ?>

<?php foreach ($uploadErrors as $error): ?>
    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<p style="text-align:center; font-weight:bold;">Logo actuel :</p>
<?php if ($currentLogo): ?>
    <img src="<?= htmlspecialchars($currentLogo) ?>" alt="Logo actuel" style="display:block; margin:0 auto 30px auto; max-height:100px; border:2px solid #eee; padding:10px; border-radius:8px; background-color:#fff; box-shadow:0 6px 18px rgba(0,0,0,0.08);">
<?php else: ?>
    <p style="text-align:center; color:#888;">Aucun logo enregistré pour l'instant.</p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" style="max-width:500px; margin:0 auto; background-color:#fff; padding:30px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.08);">
    <label for="logo" style="display:block; margin-bottom:10px; font-weight:600;">Télécharger un nouveau logo :</label>
    <input type="file" name="logo" accept="image/*" required style="width:100%; padding:10px; border:2px solid #ccc; border-radius:8px; margin-bottom:20px;">

    <button type="submit" style="background-color:#43a047; color:#fff; padding:12px 24px; border:none; border-radius:10px; font-weight:600; font-size:1rem; cursor:pointer; width:100%;">Mettre à jour le logo</button>
</form>

<!-- Style spécifique -->
<style>
    .alert-success, .alert-error {
        max-width: 500px;
        margin: 20px auto;
        padding: 15px;
        border-radius: 8px;
        font-weight: bold;
        text-align: center;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>
