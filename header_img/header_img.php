<?php
// Connexion à la base de données
$host = 'localhost'; // Adresse du serveur
$dbname = 'ejms_ci'; // Nom de la base de données
$username = 'root'; // Nom d'utilisateur
$password = ''; // Mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Ajouter une nouvelle image
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_image'])) {
        $image_url = $_POST['image_url'];
        $description = $_POST['description'];
        
        // Insertion de l'image dans la base de données
        $stmt = $pdo->prepare("INSERT INTO header_images (image_url, description) VALUES (?, ?)");
        $stmt->execute([$image_url, $description]);
        echo "Image ajoutée avec succès.";
    }

    // Supprimer une image
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_image'])) {
        $id = $_POST['id'];
        
        // Suppression de l'image dans la base de données
        $stmt = $pdo->prepare("DELETE FROM header_images WHERE id = ?");
        $stmt->execute([$id]);
        echo "Image supprimée avec succès.";
    }

    // Récupérer toutes les images
    $stmt = $pdo->query("SELECT * FROM header_images ORDER BY created_at DESC");
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Gestion des Images du Header</title>
    <!-- Lien vers le fichier CSS -->
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Administration des Images du Header</h1>

    <!-- Formulaire d'ajout d'image -->
    <h2>Ajouter une nouvelle image</h2>
    <form action="header_img.php" method="POST">
        <label for="image_url">URL de l'image :</label>
        <input type="text" id="image_url" name="image_url" required><br><br>
        
        <label for="description">Description :</label>
        <input type="text" id="description" name="description" required><br><br>
        
        <button type="submit" name="add_image">Ajouter l'image</button>
    </form>

    <!-- Liste des images existantes -->
    <h2>Liste des images</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Image</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($images as $image): ?>
                <tr>
                    <td><img src="<?= $image['image_url']; ?>" alt="Image" width="150"></td>
                    <td><?= $image['description']; ?></td>
                    <td>
                        <!-- Formulaire pour supprimer l'image -->
                        <form action="admin.php" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $image['id']; ?>">
                            <button type="submit" name="delete_image">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
