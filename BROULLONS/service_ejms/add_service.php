<?php include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date = date('Y-m-d');

    // Gestion du fichier image
    $icone = $_FILES['icone']['name'];
    $tmp_name = $_FILES['icone']['tmp_name'];
    move_uploaded_file($tmp_name, "uploads/" . $icone);

    $stmt = $pdo->prepare("INSERT INTO services (titre, description, icone, date_ajout) VALUES (?, ?, ?, ?)");
    $stmt->execute([$titre, $description, $icone, $date]);

    header("Location: services_list.php");
}
?>

<h2>Ajouter un Service</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Titre :</label><br>
    <input type="text" name="titre" required><br><br>

    <label>Description :</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Icône :</label><br>
    <input type="file" name="icone" required><br><br>

    <button type="submit">Ajouter</button>
</form>
