<?php
require '../includes/db.php';

$message = '';

// Gérer l'ajout de formation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $niveau = $_POST['niveau'];
    $duree = $_POST['duree'];
    $date_validite = $_POST['date_validite'];

    $sql = "INSERT INTO catalogue_formations (titre, description, niveau, duree, date_validite)
            VALUES (:titre, :description, :niveau, :duree, :date_validite)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'titre' => $titre,
        'description' => $description,
        'niveau' => $niveau,
        'duree' => $duree,
        'date_validite' => $date_validite
    ]);

    $message = "Formation ajoutée avec succès !";
}

// Récupérer les formations existantes
$sql_formations = "SELECT * FROM catalogue_formations ORDER BY titre ASC";
$stmt_formations = $pdo->query($sql_formations);
$formations = $stmt_formations->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 style="text-align: center; color: #333;">Liste des formations existantes</h2>

<div style="max-width: 1200px; margin: 0 auto 40px;">
    <?php if (empty($formations)): ?>
        <p style="text-align: center;">Aucune formation enregistrée.</p>
    <?php else: ?>
        <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
            <?php foreach ($formations as $formation): 
                $current_date = new DateTime();
                $valid_until = new DateTime($formation['date_validite']);
                $is_active = $current_date <= $valid_until;
            ?>
                <div style="background: white; flex: 1 1 calc(33.333% - 20px); min-width: 280px; max-width: 380px; padding: 20px; border-radius: 8px; border-left: 5px solid #007bff; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <p><strong><?= htmlspecialchars($formation['titre']) ?></strong></p>
                    <p><strong>Niveau :</strong> <?= htmlspecialchars($formation['niveau']) ?></p>
                    <p><strong>Durée :</strong> <?= htmlspecialchars($formation['duree']) ?></p>
                    <p><strong>Valide jusqu'au :</strong> <?= htmlspecialchars($formation['date_validite']) ?></p>
                    <p><strong>Statut :</strong> 
                        <span style="color: <?= $is_active ? 'green' : 'red' ?>; font-weight: bold;">
                            <?= $is_active ? 'Formation active' : 'Formation expirée' ?>
                        </span>
                    </p>
                    <a href="modifier_formation.php?id=<?= $formation['id'] ?>" style="color: #007bff;">Modifier cette formation</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<h2 style="text-align: center; color: #333;">Ajouter une nouvelle formation</h2>

<?php if ($message): ?>
    <p style="text-align: center; color: green; margin-bottom: 20px;"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post" style="background: white; padding: 20px; max-width: 600px; margin: auto; border-radius: 8px; box-shadow: 0 0 8px rgba(0,0,0,0.1);">
    <label for="titre" style="display: block; margin-top: 10px; font-weight: bold;">Titre de la formation</label>
    <input type="text" name="titre" id="titre" required style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc;">

    <label for="description" style="display: block; margin-top: 10px; font-weight: bold;">Description</label>
    <textarea name="description" id="description" rows="5" required style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc;"></textarea>

    <label for="niveau" style="display: block; margin-top: 10px; font-weight: bold;">Niveau</label>
    <select name="niveau" id="niveau" required style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc;">
        <option value="Débutant">Débutant</option>
        <option value="Intermédiaire">Intermédiaire</option>
        <option value="Avancé">Avancé</option>
    </select>

    <label for="duree" style="display: block; margin-top: 10px; font-weight: bold;">Durée (ex : 2 semaines)</label>
    <input type="text" name="duree" id="duree" required style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc;">

    <label for="date_validite" style="display: block; margin-top: 10px; font-weight: bold;">Date de validité</label>
    <input type="date" name="date_validite" id="date_validite" required style="width: 100%; padding: 10px; margin-top: 5px; border-radius: 4px; border: 1px solid #ccc;">

    <button type="submit" style="margin-top: 15px; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Enregistrer la formation</button>
</form>
