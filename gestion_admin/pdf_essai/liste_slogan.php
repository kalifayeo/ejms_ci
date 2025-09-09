<?php
require_once '../includes/db.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM ejms_config WHERE id = ?")->execute([$id]);
    header("Location: admin.php?page=pdf_essai/liste_slogan");
    exit;
}

$slogans = $pdo->query("SELECT * FROM ejms_config")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    h2 {
        color: #4CAF50;
        font-size: 28px;
        margin-bottom: 10px;
        position: relative;
    }

    h2::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background-color: #ff7f00;
        margin-top: 8px;
        border-radius: 2px;
    }

    .slogan-list {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
    }

    .slogan-card {
        background-color: white;
        border-left: 6px solid #4CAF50;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.07);
        padding: 20px;
        width: calc(33.333% - 20px);
        min-width: 280px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .slogan-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }

    .slogan-id {
        font-size: 14px;
        color: #aaa;
        margin-bottom: 5px;
    }

    .slogan-text {
        font-size: 16px;
        font-weight: 500;
        color: #333;
        margin-bottom: 10px;
    }

    .pdf-link {
        font-size: 14px;
        color: #4caf50;
        margin-bottom: 15px;
        text-decoration: none;
    }

    .pdf-link:hover {
        text-decoration: underline;
    }

    .menu-actions {
        margin-top: auto;
    }

    .menu-actions a {
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 5px;
        margin-right: 10px;
        font-size: 14px;
        display: inline-block;
        transition: background-color 0.3s ease, transform 0.2s ease;
        color: white;
    }

    .btn-edit {
        background-color: #4CAF50;
    }

    .btn-edit:hover {
        background-color: #43a047;
        transform: scale(1.05);
    }

    .btn-delete {
        background-color: #f44336;
    }

    .btn-delete:hover {
        background-color: #e53935;
        transform: scale(1.05);
    }

    @media (max-width: 900px) {
        .slogan-card {
            width: 100%;
        }
    }
</style>

<h2>📢 Gestion des Slogans</h2>

<div class="slogan-list">
    <?php foreach ($slogans as $slogan): ?>
        <div class="slogan-card">
            <div class="slogan-id">ID : <?= $slogan['id'] ?></div>
            <div class="slogan-text"><?= htmlspecialchars($slogan['slogan']) ?></div>
            <a class="pdf-link" href="<?= htmlspecialchars($slogan['pdf_url']) ?>" target="_blank">📄 Voir le fichier PDF</a>

            <div class="menu-actions">
                <a href="admin.php?page=pdf_essai/modifier_slogan&id=<?= $slogan['id'] ?>" class="btn-edit">✏️ Modifier</a>
                <a href="admin.php?page=pdf_essai/liste_slogan&delete=<?= $slogan['id'] ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce slogan ?');">🗑️ Supprimer</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
