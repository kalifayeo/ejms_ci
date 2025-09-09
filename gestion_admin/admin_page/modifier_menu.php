<?php
include('../includes/db.php');

if (!isset($pdo)) {
    die("Erreur de connexion à la base de données.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM menus WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $menu = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$menu) {
        echo "<p style='color:red; font-weight:bold;'>Menu introuvable.</p>";
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'];
        $lien = $_POST['lien'];
        $ordre = $_POST['ordre'];
        $actif = isset($_POST['actif']) ? 1 : 0;

        $query = "UPDATE menus SET nom = :nom, lien = :lien, ordre = :ordre, actif = :actif WHERE id = :id";
        $stmt = $pdo->prepare($query);

        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':lien', $lien);
        $stmt->bindParam(':ordre', $ordre);
        $stmt->bindParam(':actif', $actif);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: admin.php?page=admin_page/admin_menus");
            exit;
        } else {
            echo "<p style='color:red; font-weight:bold;'>Erreur : Impossible de mettre à jour le menu.</p>";
        }
    }
} else {
    echo "<p style='color:red; font-weight:bold;'>Aucun menu sélectionné pour modification.</p>";
    exit;
}
?>

<style>
    .edit-menu-container {
        font-family: 'Segoe UI', sans-serif;
        padding: 40px 0;
        color: #333;
        max-width: 600px;
        margin: auto;
    }

    .edit-menu-container h2 {
        color: #4CAF50;
        font-size: 28px;
        margin-bottom: 10px;
        position: relative;
    }

    .edit-menu-container h2::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background-color: #ff7f00;
        margin-top: 8px;
        border-radius: 2px;
    }

    .intro {
        margin-bottom: 30px;
        font-size: 16px;
        color: #555;
        line-height: 1.6;
    }

    form {
        background-color: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: 600;
        color: #333;
    }

    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        background-color: #fafafa;
        box-sizing: border-box;
    }

    input[type="checkbox"] {
        margin-top: 8px;
    }

    button {
        background: linear-gradient(to right, #ff7f00, #ffa733);
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        margin-top: 25px;
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        width: 100%;
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 18px rgba(0,0,0,0.15);
    }

    .back-link {
        display: inline-block;
        margin-top: 30px;
        text-decoration: none;
        color: #4CAF50;
        font-weight: bold;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>

<div class="edit-menu-container">
    <h2>✏️ Modifier un menu</h2>
    <p class="intro">
        Vous pouvez ici modifier les informations du menu sélectionné. Veillez à bien vérifier les champs avant de valider les changements.
    </p>

    <form method="POST">
        <label for="nom">Nom du menu :</label>
        <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($menu['nom']) ?>" required>

        <label for="lien">Lien du menu :</label>
        <input type="text" name="lien" id="lien" value="<?= htmlspecialchars($menu['lien']) ?>" required>

        <label for="ordre">Ordre du menu :</label>
        <input type="number" name="ordre" id="ordre" value="<?= htmlspecialchars($menu['ordre']) ?>" required>

        <label for="actif">Menu actif :</label>
        <input type="checkbox" name="actif" id="actif" <?= $menu['actif'] == 1 ? 'checked' : '' ?>>

        <button type="submit">💾 Mettre à jour le menu</button>
    </form>

    <a href="admin.php?page=admin_page/admin_menus" class="back-link">⬅️ Retour à la liste des menus</a>
</div>
