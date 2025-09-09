<?php
require_once '../includes/db.php';

// Suppression si demandé
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $pdo->prepare("SELECT logo, image_presentation FROM a_propos WHERE id = ?");
    $stmt->execute([$id]);
    $apropos = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($apropos) {
        if (!empty($apropos['logo']) && file_exists('uploads/' . $apropos['logo'])) {
            unlink('uploads/' . $apropos['logo']);
        }
        if (!empty($apropos['image_presentation']) && file_exists('uploads/' . $apropos['image_presentation'])) {
            unlink('uploads/' . $apropos['image_presentation']);
        }

        $stmt = $pdo->prepare("DELETE FROM a_propos WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: admin.php?page=admin_apropos/apropos/admin_liste_apropos");
    exit;
}

$stmt = $pdo->query("SELECT * FROM a_propos ORDER BY id DESC");
$liste_apropos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    :root {
        --orange: #f57c00;
        --orange-dark: #e65100;
        --green: #43a047;
        --green-dark: #2e7d32;
        --text-color: #333;
        --bg-color: #fdfdfd;
        --card-bg: #fff;
        --shadow: 0 3px 12px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        color: var(--orange-dark);
        margin-bottom: 10px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .intro {
        max-width: 700px;
        margin: 0 auto 30px;
        text-align: center;
        font-size: 1.1em;
        line-height: 1.6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: var(--text-color);
    }
    .btn {
        display: inline-block;
        margin: 0 auto 30px;
        padding: 12px 25px;
        background-color: var(--green);
        color: #fff;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
        transition: background 0.3s ease;
        cursor: pointer;
        text-align: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .btn:hover {
        background-color: var(--green-dark);
    }
    .card-container {
        display: grid;
        grid-template-columns: repeat(auto-fit,minmax(340px,1fr));
        gap: 20px;
        max-width: 1200px;
        margin: 0 auto;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: var(--text-color);
    }
    .card {
        background: var(--card-bg);
        border-radius: 10px;
        box-shadow: var(--shadow);
        padding: 20px;
        border-top: 5px solid var(--orange);
        transition: transform 0.2s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    .card h3 {
        margin-top: 0;
        color: var(--orange-dark);
        font-size: 1.3em;
    }
    .card p {
        margin: 6px 0;
        white-space: pre-wrap;
    }
    .card img {
        max-width: 100px;
        margin-top: 10px;
        border-radius: 6px;
        align-self: center;
        box-shadow: var(--shadow);
    }
    .actions {
        margin-top: 15px;
        text-align: center;
    }
    .actions a {
        margin: 0 8px;
        text-decoration: none;
        font-weight: bold;
        padding: 8px 14px;
        border-radius: 4px;
        color: #fff;
        display: inline-block;
        min-width: 90px;
        transition: background-color 0.3s ease;
        cursor: pointer;
    }
    .edit {
        background-color: var(--orange);
    }
    .edit:hover {
        background-color: var(--orange-dark);
    }
    .delete {
        background-color: var(--green);
    }
    .delete:hover {
        background-color: var(--green-dark);
    }
    @media (max-width: 600px) {
        .card-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<h1>📘 Gestion de la page À Propos</h1>

<p class="intro">
    Cette section vous permet de gérer les informations affichées sur la page <strong>À Propos</strong> de votre site web.<br>
    Consultez, modifiez ou supprimez les présentations de votre entreprise.
</p>

<div style="text-align:center;">
    <a href="admin.php?page=admin_apropos/apropos/admin_modifier_apropos" class="btn">➕ Ajouter un contenu</a>
</div>

<div class="card-container">
    <?php foreach ($liste_apropos as $item): ?>
        <div class="card">
            <h3><?= htmlspecialchars($item['nom_entreprise']) ?></h3>
            <p><strong>Slogan :</strong> <?= nl2br(htmlspecialchars($item['slogan'])) ?></p>
            <p><strong>Présentation :</strong> <?= nl2br(htmlspecialchars($item['presentation'])) ?></p>
            <p><strong>Date de création :</strong> <?= htmlspecialchars($item['date_creation']) ?></p>
            <p><strong>Vision :</strong> <?= nl2br(htmlspecialchars($item['vision'])) ?></p>
            <p><strong>Mission :</strong> <?= nl2br(htmlspecialchars($item['mission'])) ?></p>
            <p><strong>Valeurs :</strong> <?= nl2br(htmlspecialchars($item['valeurs'])) ?></p>

            <?php if (!empty($item['logo'])): ?>
                <p><strong>Logo :</strong><br><img src="uploads/<?= htmlspecialchars($item['logo']) ?>" alt="Logo"></p>
            <?php endif; ?>

            <?php if (!empty($item['image_presentation'])): ?>
                <p><strong>Image de Présentation :</strong><br><img src="uploads/<?= htmlspecialchars($item['image_presentation']) ?>" alt="Image Présentation"></p>
            <?php endif; ?>

            <div class="actions">
                <a href="admin.php?page=admin_apropos/apropos/admin_modifier_apropos&id=<?= $item['id'] ?>" class="edit">✏️ Modifier</a>
                <a href="admin.php?page=admin_apropos/apropos/admin_liste_apropos&delete=<?= $item['id'] ?>" class="delete" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
