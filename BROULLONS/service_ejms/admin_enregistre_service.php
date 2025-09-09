<?php
// Connexion à la base de données avec PDO
require_once '../includes/db.php';

// Traitement de l'ajout d'un service
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajouter_service'])) {
    $stmt = $pdo->prepare("INSERT INTO services (
        titre, description, icone, video_presentation, date_ajout, liste_fonctionnalites, avantages, galerie_images,
        temoignages, documents_telechargeables, section_FAQ, appel_action, formulaire_contact_service,
        tags, technologies_utilisees, statistiques_impacts
    ) VALUES (
        :titre, :description, :icone, :video_presentation, NOW(), :liste_fonctionnalites, :avantages, :galerie_images,
        :temoignages, :documents_telechargeables, :section_FAQ, :appel_action, :formulaire_contact_service,
        :tags, :technologies_utilisees, :statistiques_impacts
    )");

    $stmt->execute([
        ':titre' => $_POST['titre'],
        ':description' => $_POST['description'],
        ':icone' => $_POST['icone'],
        ':video_presentation' => $_POST['video_presentation'],
        ':liste_fonctionnalites' => $_POST['liste_fonctionnalites'],
        ':avantages' => $_POST['avantages'],
        ':galerie_images' => $_POST['galerie_images'],
        ':temoignages' => $_POST['temoignages'],
        ':documents_telechargeables' => $_POST['documents_telechargeables'],
        ':section_FAQ' => $_POST['section_FAQ'],
        ':appel_action' => $_POST['appel_action'],
        ':formulaire_contact_service' => $_POST['formulaire_contact_service'],
        ':tags' => $_POST['tags'],
        ':technologies_utilisees' => $_POST['technologies_utilisees'],
        ':statistiques_impacts' => $_POST['statistiques_impacts'],
    ]);

    echo "✅ Service ajouté avec succès !<br><br>";
}

// Suppression d’un service
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = :id");
    $stmt->execute([':id' => $id]);
    echo "🗑️ Service supprimé.<br><br>";
}

// Récupération des services
$services = $pdo->query("SELECT * FROM services ORDER BY date_ajout DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Services</title>
    <style>
        body { font-family: Arial; margin: 30px; background: #f7f7f7; }
        h2 { text-align: center; }
        form, table { margin: auto; width: 80%; background: #fff; padding: 20px; border-radius: 8px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px 20px; background: green; color: white; border: none; cursor: pointer; }
        table { border-collapse: collapse; margin-top: 30px; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 10px; text-align: left; }
        a.btn { padding: 6px 12px; background: #007BFF; color: white; border-radius: 4px; text-decoration: none; margin-right: 5px; }
        a.btn-danger { background: red; }
    </style>
</head>
<body>

<h2>Formulaire d'enregistrement d'un service</h2>

<form method="POST">
    <input type="hidden" name="ajouter_service" value="1">

    <label for="titre">Titre du service</label>
    <input type="text" name="titre" required>

    <label for="description">Description</label>
    <textarea name="description" rows="4" required></textarea>

    <label for="icone">Icône (Font Awesome ou lien image)</label>
    <input type="text" name="icone">

    <label for="video_presentation">Lien vidéo</label>
    <input type="text" name="video_presentation">

    <label for="liste_fonctionnalites">Fonctionnalités</label>
    <textarea name="liste_fonctionnalites"></textarea>

    <label for="avantages">Avantages</label>
    <textarea name="avantages"></textarea>

    <label for="galerie_images">Galerie (URLs séparées par virgule)</label>
    <textarea name="galerie_images"></textarea>

    <label for="temoignages">Témoignages (JSON recommandé)</label>
    <textarea name="temoignages">[{"nom":"Client X","avis":"Super travail","note":5}]</textarea>

    <label for="documents_telechargeables">Documents (liens PDF)</label>
    <textarea name="documents_telechargeables"></textarea>

    <label for="section_FAQ">FAQ (JSON recommandé)</label>
    <textarea name="section_FAQ">[{"question":"Comment s’inscrire ?","reponse":"Via le formulaire en ligne."}]</textarea>

    <label for="appel_action">Appel à l’action</label>
    <input type="text" name="appel_action">

    <label for="formulaire_contact_service">Formulaire (JSON ou texte)</label>
    <textarea name="formulaire_contact_service">{"nom":"text","email":"email","message":"textarea"}</textarea>

    <label for="tags">Tags</label>
    <input type="text" name="tags" placeholder="informatique, énergie...">

    <label for="technologies_utilisees">Technologies utilisées</label>
    <textarea name="technologies_utilisees"></textarea>

    <label for="statistiques_impacts">Statistiques / Impacts</label>
    <textarea name="statistiques_impacts">{"clients":250,"projets":18}</textarea>

    <button type="submit">✅ Enregistrer le service</button>
</form>


<h2>📋 Liste des services enregistrés</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Icône</th>
            <th>Vidéo</th>
            <th>Fonctionnalités</th>
            <th>Avantages</th>
            <th>Galerie</th>
            <th>Témoignages</th>
            <th>Documents</th>
            <th>FAQ</th>
            <th>Appel à l’action</th>
            <th>Formulaire</th>
            <th>Tags</th>
            <th>Technologies</th>
            <th>Statistiques</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($services as $service): ?>
            <tr>
                <td><?= $service['id'] ?></td>
                <td><?= htmlspecialchars($service['titre']) ?></td>
                <td><?= substr(htmlspecialchars($service['description']), 0, 50) ?>...</td>
                <td><?= htmlspecialchars($service['icone']) ?></td>
                <td><?= htmlspecialchars($service['video_presentation']) ?></td>
                <td><?= htmlspecialchars($service['liste_fonctionnalites']) ?></td>
                <td><?= htmlspecialchars($service['avantages']) ?></td>
                <td><?= htmlspecialchars($service['galerie_images']) ?></td>
                <td><?= htmlspecialchars($service['temoignages']) ?></td>
                <td><?= htmlspecialchars($service['documents_telechargeables']) ?></td>
                <td><?= htmlspecialchars($service['section_FAQ']) ?></td>
                <td><?= htmlspecialchars($service['appel_action']) ?></td>
                <td><?= htmlspecialchars($service['formulaire_contact_service']) ?></td>
                <td><?= htmlspecialchars($service['tags']) ?></td>
                <td><?= htmlspecialchars($service['technologies_utilisees']) ?></td>
                <td><?= htmlspecialchars($service['statistiques_impacts']) ?></td>
                <td><?= htmlspecialchars($service['date_ajout']) ?></td>
                <td>
                    <a class="btn" href="admin_modifier_service.php?id=<?= $service['id'] ?>">✏️ Modifier</a>
                    <a class="btn btn-danger" href="?supprimer=<?= $service['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>