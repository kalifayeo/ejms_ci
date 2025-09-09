<?php include '../includes/db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    die("Service non trouvé.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];

    if ($_FILES['icone']['name']) {
        $icone = $_FILES['icone']['name'];
        move_uploaded_file($_FILES['icone']['tmp_name'], "uploads/" . $icone);
    } else {
        $icone = $service['icone'];
    }

    $stmt = $pdo->prepare("UPDATE services SET titre = ?, description = ?, icone = ? WHERE id = ?");
    $stmt->execute([$titre, $description, $icone, $id]);

    header("Location: services_list.php");
}
?>

<h2>Modifier le Service</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" value="<?= $service['titre'] ?>" required><br><br>

    <label>Description :</label><br>
    <textarea name="description" required><?= $service['description'] ?></textarea><br><br>

    <label>Icône (laisser vide pour ne pas changer) :</label><br>
    <input type="file" name="icone"><br><br>

    <button type="submit">Modifier</button>
</form>
