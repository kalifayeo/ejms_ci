<?php
include('../includes/db.php');

$message = "";
$erreur = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM sous_menus WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $sous_menu = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$sous_menu) {
        $erreur = "Sous-menu introuvable.";
    } else {
        $menus = $pdo->query("SELECT * FROM menus")->fetchAll(PDO::FETCH_ASSOC);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $menu_id = $_POST['menu_id'];
            $nom = trim($_POST['nom']);
            $lien = trim($_POST['lien']);
            $ordre = $_POST['ordre'];
            $actif = isset($_POST['actif']) ? 1 : 0;

            if ($nom && $lien && $ordre) {
                $query = "UPDATE sous_menus SET menu_id = :menu_id, nom = :nom, lien = :lien, ordre = :ordre, actif = :actif WHERE id = :id";
                $stmt = $pdo->prepare($query);
                $stmt->bindParam(':menu_id', $menu_id);
                $stmt->bindParam(':nom', $nom);
                $stmt->bindParam(':lien', $lien);
                $stmt->bindParam(':ordre', $ordre);
                $stmt->bindParam(':actif', $actif);
                $stmt->bindParam(':id', $id);

                if ($stmt->execute()) {
                    $message = "✅ Le sous-menu a été mis à jour avec succès.";
                    header("Refresh:2;url=admin.php?page=sous_menus/sous_menus");
                    exit; // important après header refresh
                } else {
                    $erreur = "❌ Erreur lors de la mise à jour.";
                }
            } else {
                $erreur = "❗ Tous les champs doivent être remplis.";
            }
        }
    }
} else {
    $erreur = "Aucun ID de sous-menu fourni.";
}
?>

<style>
    /* Pas de style body ici */
    .form-container {
        background-color: #fff;
        max-width: 600px;
        margin: 0 auto;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
        color: #e67e22;
        text-align: center;
        margin-bottom: 25px;
    }

    label {
        display: block;
        margin-top: 15px;
        font-weight: 600;
        color: #2d3436;
    }

    input[type="text"],
    input[type="number"],
    select {
        width: 100%;
        padding: 10px 12px;
        margin-top: 6px;
        border: 1px solid #ccc;
        border-radius: 6px;
        transition: border 0.3s ease;
    }

    input:focus, select:focus {
        border-color: #27ae60;
        outline: none;
    }

    input[type="checkbox"] {
        margin-top: 8px;
    }

    button {
        margin-top: 25px;
        padding: 12px;
        width: 100%;
        background: linear-gradient(45deg, #27ae60, #2ecc71);
        color: #fff;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    button:hover {
        background: linear-gradient(45deg, #2ecc71, #27ae60);
    }

    .success, .error {
        padding: 12px;
        margin-bottom: 20px;
        border-radius: 6px;
        font-weight: bold;
    }

    .success {
        background-color: #d4edda;
        color: #155724;
    }

    .error {
        background-color: #f8d7da;
        color: #721c24;
    }

    .back-link {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: #e67e22;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .back-link:hover {
        color: #d35400;
    }
</style>

<div class="form-container">
    <h2>✏️ Modifier un sous-menu</h2>

    <?php if ($message): ?>
        <div class="success"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <div class="error"><?= $erreur ?></div>
    <?php endif; ?>

    <?php if (!empty($sous_menu)): ?>
    <form method="POST">
        <label for="menu_id">Menu parent :</label>
        <select name="menu_id" required>
            <?php foreach ($menus as $menu): ?>
                <option value="<?= $menu['id'] ?>" <?= $menu['id'] == $sous_menu['menu_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($menu['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="nom">Nom du sous-menu :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($sous_menu['nom']) ?>" required>

        <label for="lien">Lien du sous-menu :</label>
        <input type="text" name="lien" value="<?= htmlspecialchars($sous_menu['lien']) ?>" required>

        <label for="ordre">Ordre :</label>
        <input type="number" name="ordre" value="<?= $sous_menu['ordre'] ?>" required>

        <label for="actif">Activer ce sous-menu :</label>
        <input type="checkbox" name="actif" <?= $sous_menu['actif'] == 1 ? 'checked' : '' ?>>

        <button type="submit">💾 Enregistrer les modifications</button>
    </form>
    <?php endif; ?>

    <a href="admin.php?page=sous_menus/sous_menus" class="back-link">← Retour à la liste des sous-menus</a>
</div>
