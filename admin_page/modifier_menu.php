<?php
include('../includes/db.php'); // Inclure la connexion à la base de données

// Vérifier si la connexion PDO est bien établie
if (!isset($pdo)) {
    die("Erreur de connexion à la base de données.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Récupérer les détails du menu à modifier
    $query = "SELECT * FROM menus WHERE id = :id";
    $stmt = $pdo->prepare($query); // Préparer la requête
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $menu = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'];
        $lien = $_POST['lien'];
        $ordre = $_POST['ordre'];
        $actif = isset($_POST['actif']) ? 1 : 0;

        // Mettre à jour le menu dans la base de données avec une requête préparée
        $query = "UPDATE menus SET nom = :nom, lien = :lien, ordre = :ordre, actif = :actif WHERE id = :id";
        $stmt = $pdo->prepare($query); // Préparer la requête

        // Lier les paramètres à la requête préparée
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':lien', $lien);
        $stmt->bindParam(':ordre', $ordre);
        $stmt->bindParam(':actif', $actif);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Exécuter la requête et vérifier si elle a réussi
        if ($stmt->execute()) {
            echo "Menu mis à jour avec succès!";
            header("Location: admin_menus.php"); // Rediriger vers la page des menus
            exit; // Assurer que le code s'arrête après la redirection
        } else {
            echo "Erreur : Impossible de mettre à jour le menu.";
        }
    }
}
?>

<form method="POST">
    <label for="nom">Nom du menu:</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($menu['nom']) ?>" required><br>
    
    <label for="lien">Lien du menu:</label>
    <input type="text" name="lien" value="<?= htmlspecialchars($menu['lien']) ?>" required><br>
    
    <label for="ordre">Ordre du menu:</label>
    <input type="number" name="ordre" value="<?= htmlspecialchars($menu['ordre']) ?>" required><br>
    
    <label for="actif">Menu actif:</label>
    <input type="checkbox" name="actif" <?= $menu['actif'] == 1 ? 'checked' : '' ?>><br>
    
    <button type="submit">Modifier le menu</button>
</form>
