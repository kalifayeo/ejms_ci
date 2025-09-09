<?php
require_once '../includes/db.php';

// Détection du mode
$mode = 'ajouter';
$partenaire = [
    'nom' => '',
    'lien_site' => '',
    'logo' => ''
];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $mode = 'modifier';
    $id = (int) $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM partenaires WHERE id = ?");
    $stmt->execute([$id]);
    $partenaire = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$partenaire) {
        die("Partenaire introuvable !");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $lien_site = $_POST['lien_site'];
    $logo = $partenaire['logo'];

    if (!empty($_FILES['logo']['name'])) {
        $fichier_tmp = $_FILES['logo']['tmp_name'];
        $nom_fichier = time() . '_' . $_FILES['logo']['name'];
        move_uploaded_file($fichier_tmp, 'partenaire_ejms/partenaires/' . $nom_fichier);
        $logo = $nom_fichier;
    }

    if ($mode === 'modifier') {
        $stmt = $pdo->prepare("UPDATE partenaires SET nom = ?, lien_site = ?, logo = ? WHERE id = ?");
        $stmt->execute([$nom, $lien_site, $logo, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO partenaires (nom, lien_site, logo, date_ajout) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$nom, $lien_site, $logo]);
    }

}
?>

<style>
    .form-wrapper {
        max-width: 600px;
        margin: 40px auto;
        background: #ffffff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.07);
        font-family: 'Segoe UI', sans-serif;
    }

    .form-wrapper h2 {
        text-align: center;
        font-size: 24px;
        margin-bottom: 25px;
        color: #333;
    }

    .form-wrapper label {
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
        margin-top: 15px;
        color: #444;
    }

    .form-wrapper input[type="text"],
    .form-wrapper input[type="url"],
    .form-wrapper input[type="file"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 15px;
        transition: border 0.3s ease;
    }

    .form-wrapper input:focus {
        border-color: #007bff;
        outline: none;
    }

    .form-wrapper button {
        margin-top: 25px;
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        color: white;
        font-weight: bold;
        font-size: 15px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .form-wrapper button:hover {
        background-color: #0056b3;
    }

    .form-wrapper .retour {
        display: block;
        margin-bottom: 20px;
        text-align: left;
        text-decoration: none;
        color: #007bff;
        font-size: 14px;
        transition: color 0.3s;
    }

    .form-wrapper .retour:hover {
        color: #0056b3;
        text-decoration: underline;
    }

    .form-wrapper .logo-actuel img {
        margin-top: 10px;
        max-height: 60px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #f9f9f9;
        padding: 5px;
    }
</style>

<div class="form-wrapper">
    <a class="retour" href="admin.php?page=partenaire_ejms/partenaire_ejms">← Retour à la liste</a>

    <h2><?= ucfirst($mode) ?> un partenaire</h2>

    <form method="post" enctype="multipart/form-data">
        <label for="nom">Nom du partenaire :</label>
        <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($partenaire['nom']) ?>" required>

        <label for="lien_site">Lien vers le site :</label>
        <input type="url" name="lien_site" id="lien_site" value="<?= htmlspecialchars($partenaire['lien_site']) ?>" required>

        <label for="logo">Logo :</label>
        <input type="file" name="logo" id="logo">

        <?php if ($mode === 'modifier' && !empty($partenaire['logo'])): ?>
            <div class="logo-actuel">
                <p>Logo actuel :</p>
                <img src="partenaire_ejms/partenaires/<?= htmlspecialchars($partenaire['logo']) ?>" alt="Logo">
            </div>
        <?php endif; ?>

        <button type="submit"><?= $mode === 'modifier' ? 'Modifier' : 'Ajouter' ?> le partenaire</button>
    </form>
</div>
