<?php
// Connexion à la base de données
require_once '../includes/db.php'; // Assurez-vous que ce fichier existe et contient la connexion PDO

// Initialisation
$mode = 'ajouter';
$partenaire = [
    'nom' => '',
    'lien_site' => '',
    'logo' => ''
];

// Vérification si c’est une modification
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

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $lien_site = $_POST['lien_site'];
    $logo = $partenaire['logo'];

    // Upload du logo s’il y en a un
    if (!empty($_FILES['logo']['name'])) {
        $fichier_tmp = $_FILES['logo']['tmp_name'];
        $nom_fichier = time() . '_' . $_FILES['logo']['name'];
        move_uploaded_file($fichier_tmp, 'partenaires/' . $nom_fichier);
        $logo = $nom_fichier;
    }

    if ($mode === 'modifier') {
        $stmt = $pdo->prepare("UPDATE partenaires SET nom = ?, lien_site = ?, logo = ? WHERE id = ?");
        $stmt->execute([$nom, $lien_site, $logo, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO partenaires (nom, lien_site, logo, date_ajout) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$nom, $lien_site, $logo]);
    }

    header("Location: partenaire_ejms.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= ucfirst($mode) ?> un partenaire</title>
    <style>
        form {
            max-width: 500px;
            margin: 30px auto;
            background-color: #f7f7f7;
            padding: 20px;
            border-radius: 10px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="url"],
        input[type="file"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
        }

        button {
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .retour {
            display: block;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<a class="retour" href="partenaire_ejms.php">← Retour à la liste</a>

<h2 style="text-align:center;"><?= ucfirst($mode) ?> un partenaire</h2>

<form method="post" enctype="multipart/form-data">
    <label for="nom">Nom du partenaire :</label>
    <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($partenaire['nom']) ?>" required>

    <label for="lien_site">Lien vers le site :</label>
    <input type="url" name="lien_site" id="lien_site" value="<?= htmlspecialchars($partenaire['lien_site']) ?>" required>

    <label for="logo">Logo :</label>
    <input type="file" name="logo" id="logo">
    <?php if ($mode === 'modifier' && !empty($partenaire['logo'])): ?>
        <p>Logo actuel :<br>
            <img src="partenaires/<?= htmlspecialchars($partenaire['logo']) ?>" alt="Logo" style="max-height: 60px;">
        </p>
    <?php endif; ?>

    <button type="submit"><?= $mode === 'modifier' ? 'Modifier' : 'Ajouter' ?> le partenaire</button>
</form>

</body>
</html>
