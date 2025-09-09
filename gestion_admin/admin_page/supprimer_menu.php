<?php
include('../includes/db.php'); // Inclure la connexion à la base de données

// Vérifier si la connexion PDO est bien établie
if (!isset($pdo)) {
    die("Erreur de connexion à la base de données.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Supprimer le menu de la base de données avec une requête préparée
    $query = "DELETE FROM menus WHERE id = :id";
    $stmt = $pdo->prepare($query); // Préparer la requête
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    // Exécuter la requête et vérifier si elle a réussi
    if ($stmt->execute()) {
        echo "Menu supprimé avec succès!";
        header("Location: admin_menus.php"); // Rediriger vers la page des menus
        exit; // Assurer que le code s'arrête après la redirection
    } else {
        echo "Erreur : Impossible de supprimer le menu.";
    }
}
?>
