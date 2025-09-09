<?php
require '../includes/db.php';

$sql = "SELECT 
            i.id, 
            i.nom_complet, 
            i.email, 
            i.telephone, 
            i.niveau_etude, 
            i.profession, 
            i.commentaire, 
            i.date_inscription, 
            f.titre AS formation
        FROM inscriptions i
        JOIN catalogue_formations f ON i.formation_id = f.id
        ORDER BY i.date_inscription DESC";

$stmt = $pdo->query($sql);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 style="text-align: center; color: #2e7d32; margin-bottom: 30px; font-weight: 700;">Liste des inscriptions aux formations</h2>

<a href="ajouter_inscription.php" style="display: block; margin: 0 auto 30px; padding: 12px 20px; background: #4caf50; color: white; text-align: center; border-radius: 8px; text-decoration: none; font-weight: 600; width: 220px; transition: background-color 0.3s ease;">➕ Ajouter une inscription</a>

<div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
    <?php if (count($inscriptions) > 0): ?>
        <?php foreach ($inscriptions as $inscription): ?>
            <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.07); width: 100%; max-width: 400px; transition: transform 0.2s ease;">
                <h3 style="margin-top: 0; color: #222;"><?= htmlspecialchars($inscription['nom_complet']) ?></h3>
                <div style="margin-bottom: 10px; font-size: 14px;"><strong style="color: #555;">Email :</strong> <?= htmlspecialchars($inscription['email']) ?></div>
                <div style="margin-bottom: 10px; font-size: 14px;"><strong style="color: #555;">Téléphone :</strong> <?= htmlspecialchars($inscription['telephone']) ?></div>
                <div style="margin-bottom: 10px; font-size: 14px;"><strong style="color: #555;">Niveau d’étude :</strong> <?= htmlspecialchars($inscription['niveau_etude']) ?></div>
                <div style="margin-bottom: 10px; font-size: 14px;"><strong style="color: #555;">Profession :</strong> <?= htmlspecialchars($inscription['profession']) ?></div>
                <div style="margin-bottom: 10px; font-size: 14px;"><strong style="color: #555;">Commentaire :</strong> <?= nl2br(htmlspecialchars($inscription['commentaire'])) ?></div>
                <div style="margin-bottom: 10px; font-size: 14px;"><strong style="color: #555;">Formation :</strong> <?= htmlspecialchars($inscription['formation']) ?></div>
                <div style="margin-bottom: 10px; font-size: 14px;"><strong style="color: #555;">Inscrit le :</strong> <?= htmlspecialchars($inscription['date_inscription']) ?></div>

                <div style="margin-top: 15px; display: flex; justify-content: space-between;">
                    <a href='admin.php?page=admin_formation/modifier_inscription&id=<?= $inscription['id'] ?>' style="padding: 8px 14px; background-color: #2196f3; color: white; border-radius: 6px; font-weight: 600; font-size: 14px; text-decoration: none;">✏️ Modifier</a>
                    <a href='supprimer_inscription.php?id=<?= $inscription['id'] ?>' onclick="return confirm('Voulez-vous vraiment supprimer cette inscription ?');" style="padding: 8px 14px; background-color: #f44336; color: white; border-radius: 6px; font-weight: 600; font-size: 14px; text-decoration: none;">🗑️ Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; font-size: 16px; color: #666;">Aucune inscription enregistrée pour le moment.</p>
    <?php endif; ?>
</div>
