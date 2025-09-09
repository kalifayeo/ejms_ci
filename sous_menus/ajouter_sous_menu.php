<?php
include('../includes/db.php'); // Inclure la connexion à la base de données

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $menu_id = $_POST['menu_id'];
    $nom = $_POST['nom'];
    $lien = $_POST['lien'];
    $ordre = $_POST['ordre'];
    $actif = isset($_POST['actif']) ? 1 : 0;

    // Ajouter le sous-menu dans la base de données
    $query = "INSERT INTO sous_menus (menu_id, nom, lien, ordre, actif) VALUES (:menu_id, :nom, :lien, :ordre, :actif)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':menu_id', $menu_id);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':lien', $lien);
    $stmt->bindParam(':ordre', $ordre);
    $stmt->bindParam(':actif', $actif);

    if ($stmt->execute()) {
        echo "Sous-menu ajouté avec succès!";
        header("Location: sous_menus.php"); // Rediriger vers la page des sous-menus
        exit;
    } else {
        echo "Erreur : Impossible d'ajouter le sous-menu.";
    }
}

// Récupérer tous les menus pour lier un sous-menu à un menu
$query = "SELECT * FROM menus";
$stmt = $pdo->query($query);
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="POST">
    <label for="menu_id">Menu :</label>
    <select name="menu_id" required>
        <?php foreach ($menus as $menu): ?>
            <option value="<?= $menu['id'] ?>"><?= $menu['nom'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <label for="nom">Nom du sous-menu :</label>
    <input type="text" name="nom" required><br>

    <label for="lien">Lien du sous-menu :</label>
    <input type="text" name="lien" required><br>

    <label for="ordre">Ordre du sous-menu :</label>
    <input type="number" name="ordre" required><br>

    <label for="actif">Sous-menu actif :</label>
    <input type="checkbox" name="actif" checked><br>

    <button type="submit">Ajouter le sous-menu</button>
</form>
