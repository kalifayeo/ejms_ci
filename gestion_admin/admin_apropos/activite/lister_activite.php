<?php
require_once '../includes/db.php';

// Suppression
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $stmt = $pdo->prepare("DELETE FROM domaines_activite WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php?page=admin_apropos&view=liste_activite");
    exit;
}

// Récupération des domaines
$stmt = $pdo->query("SELECT * FROM domaines_activite ORDER BY id DESC");
$domaines = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    :root {
        --orange: #ff6f00;
        --orange-dark: #e65100;
        --green: #43a047;
        --green-dark: #2e7d32;
        --white: #ffffff;
        --light-gray: #f4f4f4;
        --text-color: #2e2e2e;
        --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    h1 {
        text-align: center;
        color: var(--orange-dark);
        font-size: 2em;
        margin-bottom: 30px;
    }

    .btn {
        display: inline-block;
        background-color: var(--orange);
        color: var(--white);
        padding: 12px 24px;
        font-weight: 600;
        text-decoration: none;
        border-radius: 8px;
        transition: background-color 0.3s;
        box-shadow: var(--shadow);
    }

    .btn:hover {
        background-color: var(--orange-dark);
    }

    .btn-retour {
        background-color: var(--green);
    }

    .btn-retour:hover {
        background-color: var(--green-dark);
    }

    .actions a {
        text-decoration: none;
        font-weight: 600;
        margin-right: 12px;
        color: var(--green);
        transition: color 0.3s;
    }

    .actions a:hover {
        color: var(--green-dark);
    }

    .domaines-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 25px;
        margin-top: 40px;
    }

    .domaine-card {
        background: var(--white);
        padding: 25px 20px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        border-left: 6px solid var(--orange);
        position: relative;
        transition: transform 0.2s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .domaine-card:hover {
        transform: translateY(-5px);
    }

    .domaine-card h3 {
        color: var(--orange-dark);
        margin: 0 0 10px;
        font-size: 1.2em;
    }

    .domaine-card p {
        font-size: 0.95em;
        margin: 10px 0 15px;
        color: #555;
        white-space: pre-wrap;
    }

    .icone-img {
        max-width: 60px;
        max-height: 60px;
        margin-bottom: 15px;
        object-fit: contain;
    }

    .icone-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff3e0;
        border-radius: 50%;
        padding: 15px;
        width: 80px;
        height: 80px;
        margin-bottom: 15px;
        flex-shrink: 0;
    }

    .retour {
        text-align: center;
        margin-top: 50px;
    }

    .top-bar {
        text-align: center;
        margin-bottom: 30px;
    }

    @media (max-width: 600px) {
        .domaine-card {
            padding: 20px;
        }

        .icone-img {
            max-width: 50px;
            max-height: 50px;
        }
    }
</style>

<h1>📋 Domaines d’Activité</h1>

<div class="top-bar">
    <a href="admin.php?page=admin_apropos/activite/modifier_activite" class="btn">➕ Ajouter un domaine</a>
</div>

<div class="domaines-container">
    <?php foreach ($domaines as $domaine): ?>
        <div class="domaine-card">
            <?php if (!empty($domaine['icone'])): ?>
                <div class="icone-wrapper">
                    <img src="uploads/<?= htmlspecialchars($domaine['icone']) ?>" alt="Icône" class="icone-img">
                </div>
            <?php else: ?>
                <div class="icone-wrapper" style="font-size: 2rem; color: #e65100; display: flex; align-items:center; justify-content:center;">
                    ❌
                </div>
            <?php endif; ?>

            <h3><?= htmlspecialchars($domaine['titre']) ?></h3>
            <p><?= nl2br(htmlspecialchars($domaine['description'])) ?></p>

            <div class="actions">
                <a href="admin.php?page=admin_apropos/activite/modifier_activite&view=modifier_activite&id=<?= $domaine['id'] ?>">✏️ Modifier</a>
                <a href="admin.php?page=admin_apropos&view=liste_activite&supprimer=<?= $domaine['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="retour">
    <a href="admin.php?page=admin_apropos/activite/liste_activite.php" class="btn btn-retour">↩️ Retour</a>
</div>
