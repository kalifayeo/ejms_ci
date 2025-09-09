<?php
require_once '../includes/db.php';

// Ajouter une nouvelle ligne
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $description = $_POST['description'];
    $copyright = $_POST['copyright'];
    $logo_url = '';

    if (!empty($_FILES['logo']['name'])) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["logo"]["name"]);
        $targetFile = $targetDir . $fileName;
        if (move_uploaded_file($_FILES["logo"]["tmp_name"], $targetFile)) {
            $logo_url = "uploads/" . $fileName;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO footer_company_info (logo_url, description, copyright, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
    $stmt->execute([$logo_url, $description, $copyright]);
    header("Location: lien_logo.php");
    exit;
}

// Supprimer une ligne
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM footer_company_info WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: lien_logo.php");
    exit;
}

// Lire toutes les données
$stmt = $pdo->query("SELECT * FROM footer_company_info ORDER BY id DESC");
$companies = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Société Footer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Société - Footer</h2>

    <form action="" method="post" enctype="multipart/form-data" class="card p-4 mb-5">
        <h4>Ajouter une information</h4>
        <div class="mb-3">
            <label>Logo :</label>
            <input type="file" name="logo" class="form-control">
        </div>
        <div class="mb-3">
            <label>Description :</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Copyright :</label>
            <input type="text" name="copyright" class="form-control" required>
        </div>
        <button type="submit" name="add" class="btn btn-success">Ajouter</button>
    </form>

    <h4>Liste des informations</h4>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Logo</th>
                <th>Description</th>
                <th>Copyright</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($companies as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><img src="<?= $c['logo_url'] ?>" width="80"></td>

                <td><?= htmlspecialchars($c['description']) ?></td>
                <td><?= htmlspecialchars($c['copyright']) ?></td>
                <td>
                    <a href="modifier_lien_logo.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Supprimer ?')" class="btn btn-danger btn-sm">Supprimer</a>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
</body>
</html>
