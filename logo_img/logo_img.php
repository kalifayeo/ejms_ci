<?php
require_once '../includes/db.php'; // Inclure la connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['logo'])) {
    $errors = [];
    
    // Vérifier que le fichier est bien une image
    $file = $_FILES['logo'];
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileExtension, $allowedExtensions)) {
        $errors[] = "Seules les images JPG, JPEG, PNG, GIF sont autorisées.";
    }

    // Vérifier que la taille du fichier est acceptable (par exemple, 2 Mo max)
    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = "Le fichier est trop volumineux. La taille maximale autorisée est 2 Mo.";
    }

    if (empty($errors)) {
        // Définir le dossier de destination pour le logo
        $uploadDir = '../EJMS/';
        $logoPath = $uploadDir . basename($file['name']);

        // Déplacer le fichier téléchargé dans le dossier de destination
        if (move_uploaded_file($file['tmp_name'], $logoPath)) {
            // Mettre à jour l'URL du logo dans la base de données
            $query = "UPDATE parametres SET logo_url = :logo_url WHERE id = 1"; // On suppose qu'il n'y a qu'un seul paramètre
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':logo_url', $logoPath);
            
            if ($stmt->execute()) {
                echo "Le logo a été mis à jour avec succès.";
            } else {
                echo "Erreur lors de la mise à jour du logo dans la base de données.";
            }
        } else {
            echo "Erreur lors du téléchargement de l'image.";
        }
    } else {
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    }
}

// Récupérer l'URL actuelle du logo depuis la base de données
$query = "SELECT logo_url FROM parametres WHERE id = 1";
$stmt = $pdo->query($query);
$currentLogo = $stmt->fetch(PDO::FETCH_ASSOC)['logo_url'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changer le logo</title>
</head>
<body>

<h2>Changer le logo</h2>

<p>Logo actuel :</p>
<img src="<?= htmlspecialchars($currentLogo) ?>" alt="Logo actuel" style="height: 100px;">

<form method="POST" enctype="multipart/form-data">
    <label for="logo">Télécharger un nouveau logo :</label>
    <input type="file" name="logo" accept="image/*" required><br><br>
    
    <button type="submit">Mettre à jour le logo</button>
</form>

</body>
</html>
