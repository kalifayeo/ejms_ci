<?php
include('../includes/db.php'); // Inclure la connexion à la base de données

// Vérifier si la connexion PDO est bien établie
if (!isset($pdo)) {
    die("Erreur de connexion à la base de données.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $lien = $_POST['lien'];
    $ordre = $_POST['ordre'];
    $actif = isset($_POST['actif']) ? 1 : 0;

    // Ajouter le menu dans la base de données avec une requête préparée
    $query = "INSERT INTO menus (nom, lien, ordre, actif) VALUES (:nom, :lien, :ordre, :actif)";
    $stmt = $pdo->prepare($query); // Préparer la requête

    // Lier les paramètres à la requête préparée
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':lien', $lien);
    $stmt->bindParam(':ordre', $ordre);
    $stmt->bindParam(':actif', $actif);

    // Exécuter la requête et vérifier si elle a réussi
    if ($stmt->execute()) {
        echo "Menu ajouté avec succès!";
        header("Location: admin_menus.php"); // Rediriger vers la page des menus
        exit; // Assurer que le code s'arrête après la redirection
    } else {
        echo "Erreur : Impossible d'ajouter le menu.";
    }
}
?>

<form method="POST">
    <label for="nom">Nom du menu:</label>
    <input type="text" name="nom" required><br>
    
    <label for="lien">Lien du menu:</label>
    <input type="text" name="lien" required><br>
    
    <label for="ordre">Ordre du menu:</label>
    <input type="number" name="ordre" required><br>
    
    <label for="actif">Menu actif:</label>
    <input type="checkbox" name="actif" checked><br>
    
    <button type="submit">Ajouter le menu</button>
</form>
