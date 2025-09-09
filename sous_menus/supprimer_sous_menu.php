<?php
include('../includes/db.php'); // Inclure la connexion à la base de données

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Supprimer le sous-menu
    $query = "DELETE FROM sous_menus WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo "Sous-menu supprimé avec succès!";
        header("Location: sous_menus.php"); // Rediriger vers la page des sous-menus
        exit;
    } else {
        echo "Erreur : Impossible de supprimer le sous-menu.";
    }
}
?>
