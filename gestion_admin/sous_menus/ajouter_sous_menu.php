<?php 
include('../includes/db.php');

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $menu_id = $_POST['menu_id'];
    $nom = $_POST['nom'];
    $lien = $_POST['lien'];
    $ordre = $_POST['ordre'];
    $actif = isset($_POST['actif']) ? 1 : 0;

    $query = "INSERT INTO sous_menus (menu_id, nom, lien, ordre, actif) 
              VALUES (:menu_id, :nom, :lien, :ordre, :actif)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':menu_id', $menu_id);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':lien', $lien);
    $stmt->bindParam(':ordre', $ordre);
    $stmt->bindParam(':actif', $actif);

    if ($stmt->execute()) {
        $message = "<div class='success'>✅ Sous-menu ajouté avec succès !</div>";
        header("refresh:2;url=admin.php?page=sous_menus/sous_menus");
        exit; // toujours exit après header refresh
    } else {
        $message = "<div class='error'>❌ Une erreur est survenue lors de l'ajout du sous-menu.</div>";
    }
}

// Récupération des menus disponibles
$query = "SELECT * FROM menus";
$stmt = $pdo->query($query);
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    /* Ne PAS toucher au body ici, seulement la zone de formulaire */
    .form-container {
        max-width: 700px;
        margin: 0 auto;
        background-color: #fffdf6;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .form-container h2 {
        margin-top: 0;
        color: #ff6f00;
    }

    .form-description {
        margin-bottom: 20px;
        background-color: #e8f5e9;
        padding: 15px;
        border-left: 6px solid #43a047;
        border-radius: 8px;
        color: #2e7d32;
        font-size: 15px;
    }

    form label {
        display: block;
        margin-top: 15px;
        font-weight: bold;
        color: #444;
    }

    form input[type="text"],
    form input[type="number"],
    form select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        margin-top: 5px;
        font-size: 15px;
    }

    form input[type="checkbox"] {
        margin-top: 10px;
    }

    form button {
        margin-top: 25px;
        background-color: #43a047;
        color: white;
        padding: 12px 25px;
        font-size: 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    form button:hover {
        background-color: #2e7d32;
    }

    .success {
        background-color: #c8e6c9;
        color: #2e7d32;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }

    .error {
        background-color: #ffcdd2;
        color: #c62828;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }

    .back-link {
        display: inline-block;
        margin-top: 20px;
        color: #ff6f00;
        text-decoration: none;
        font-weight: bold;
    }

    .back-link:hover {
        text-decoration: underline;
    }
</style>

<div class="form-container">
    <h2>➕ Ajouter un nouveau sous-menu</h2>

    <div class="form-description">
        Remplissez le formulaire ci-dessous pour créer un nouveau sous-menu. 
        Chaque sous-menu est associé à un menu principal, a un nom, un lien, un ordre d'affichage et un statut (actif ou non).
    </div>

    <?= $message ?>

    <form method="POST">
        <label for="menu_id">Menu principal :</label>
        <select name="menu_id" required>
            <option value="" disabled selected>-- Choisissez un menu --</option>
            <?php foreach ($menus as $menu): ?>
                <option value="<?= $menu['id'] ?>"><?= htmlspecialchars($menu['nom']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="nom">Nom du sous-menu :</label>
        <input type="text" name="nom" required placeholder="Exemple : Produits, Services, Contact...">

        <label for="lien">Lien du sous-menu :</label>
        <input type="text" name="lien" required placeholder="Exemple : pages/contact.php">

        <label for="ordre">Ordre d’affichage :</label>
        <input type="number" name="ordre" required placeholder="Exemple : 1, 2, 3...">

        <label for="actif">Sous-menu actif :</label>
        <input type="checkbox" name="actif" checked> Oui

        <button type="submit">✅ Ajouter le sous-menu</button>
    </form>

    <a href="admin.php?page=sous_menus/sous_menus" class="back-link">← Retour à la liste des sous-menus</a>
</div>
