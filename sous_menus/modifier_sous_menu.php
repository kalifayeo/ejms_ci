<?php
include('../includes/db.php'); // Inclure la connexion à la base de données

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Récupérer les détails du sous-menu à modifier
    $query = "SELECT * FROM sous_menus WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $sous_menu = $stmt->fetch(PDO::FETCH_ASSOC);

    // Récupérer tous les menus pour lier un sous-menu à un menu
    $query = "SELECT * FROM menus";
    $stmt = $pdo->query($query);
    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $menu_id = $_POST['menu_id'];
        $nom = $_POST['nom'];
        $lien = $_POST['lien'];
        $ordre = $_POST['ordre'];
        $actif = isset($_POST['actif']) ? 1 : 0;

        // Mettre à jour le sous-menu dans la base de données
        $query = "UPDATE sous_menus SET menu_id = :menu_id, nom = :nom, lien = :lien, ordre = :ordre, actif = :actif WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':menu_id', $menu_id);
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':lien', $lien);
        $stmt->bindParam(':ordre', $ordre);
        $stmt->bindParam(':actif', $actif);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            echo "Sous-menu mis à jour avec succès!";
            header("Location: sous_menus.php"); // Rediriger vers la page des sous-menus
            exit;
        } else {
            echo "Erreur : Impossible de mettre à jour le sous-menu.";
        }
    }
}
?>

<form method="POST">
    <label for="menu_id">Menu :</label>
    <select name="menu_id" required>
        <?php foreach ($menus as $menu): ?>
            <option value="<?= $menu['id'] ?>" <?= $menu['id'] == $sous_menu['menu_id'] ? 'selected' : '' ?>><?= $menu['nom'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <label for="nom">Nom du sous-menu :</label>
    <input type="text" name="nom" value="<?= $sous_menu['nom'] ?>" required><br>

    <label for="lien">Lien du sous-menu :</label>
    <input type="text" name="lien" value="<?= $sous_menu['lien'] ?>" required><br>

    <label for="ordre">Ordre du sous-menu :</label>
    <input type="number" name="ordre" value="<?= $sous_menu['ordre'] ?>" required><br>

    <label for="actif">Sous-menu actif :</label>
    <input type="checkbox" name="actif" <?= $sous_menu['actif'] == 1 ? 'checked' : '' ?>><br>

    <button type="submit">Modifier le sous-menu</button>
</form>
