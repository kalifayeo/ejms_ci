<?php
require_once '../includes/db.php';

// Ajout ou modification
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$editMode = false;
$stat = ['chiffre' => '', 'titre' => '', 'message' => ''];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM nos_statistiques WHERE id = ?");
    $stmt->execute([$id]);
    $stat = $stmt->fetch();
    $editMode = true;
}

// Enregistrement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chiffre = $_POST['chiffre'];
    $titre = $_POST['titre'];
    $message = $_POST['message'];

    if (isset($_POST['id']) && $_POST['id'] > 0) {
        $stmt = $pdo->prepare("UPDATE nos_statistiques SET chiffre = ?, titre = ?, message = ? WHERE id = ?");
        $stmt->execute([$chiffre, $titre, $message, $_POST['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO nos_statistiques (chiffre, titre, message) VALUES (?, ?, ?)");
        $stmt->execute([$chiffre, $titre, $message]);
    }

}

// Suppression
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM nos_statistiques WHERE id = ?");
    $stmt->execute([intval($_GET['delete'])]);
   
}

// Récupération
$statistiques = $pdo->query("SELECT * FROM nos_statistiques ORDER BY id DESC")->fetchAll();
?>

<!-- Section CSS -->
<style>
    :root {
        --primary: #f57c00;
        --primary-dark: #ef6c00;
        --accent: #388e3c;
        --accent-dark: #2e7d32;
        --danger: #e53935;
        --danger-dark: #c62828;
        --background: #f2f2f2;
        --white: #ffffff;
        --gray-light: #fafafa;
        --gray-medium: #ccc;
        --text-main: #333;
        --text-light: #666;
        --font: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        background: var(--background);
        font-family: var(--font);
        margin: 0;
        padding: 0;
    }

    .admin-container {
        max-width: 1100px;
        margin: auto;
        padding: 30px 20px;
    }

    .admin-title {
        font-size: 2.4rem;
        margin-bottom: 10px;
        color: var(--primary);
        text-align: center;
        font-weight: 700;
    }

    .intro-message {
        font-size: 1.1rem;
        color: var(--text-light);
        background: #fffde7;
        padding: 18px 24px;
        border-left: 6px solid var(--primary);
        border-radius: 8px;
        margin: 20px auto 40px;
        line-height: 1.7;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    .form-section {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 50px;
    }

    .form-section h3 {
        font-size: 1.4rem;
        color: var(--text-main);
        margin-bottom: 20px;
    }

    .form-section label {
        display: block;
        margin-top: 18px;
        font-weight: 600;
        color: #444;
    }

    .form-section input[type="text"],
    .form-section textarea {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid var(--gray-medium);
        border-radius: 6px;
        font-size: 1rem;
        background-color: var(--gray-light);
        transition: border-color 0.3s;
    }

    .form-section input:focus,
    .form-section textarea:focus {
        border-color: var(--primary);
        outline: none;
    }

    .form-section button {
        margin-top: 28px;
        background-color: var(--accent);
        color: white;
        padding: 12px 28px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        transition: background-color 0.3s, transform 0.2s;
    }

    .form-section button:hover {
        background-color: var(--accent-dark);
        transform: translateY(-1px);
    }

    .stat-cards-container {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        justify-content: center;
    }

    .stat-card {
        background: var(--white);
        border-radius: 12px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        padding: 24px 20px;
        width: 300px;
        transition: transform 0.25s ease;
        position: relative;
    }

    .stat-card:hover {
        transform: translateY(-8px);
    }

    .stat-chiffre {
        font-size: 2.2rem;
        color: var(--primary);
        font-weight: 800;
        margin-bottom: 12px;
    }

    .stat-titre {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 10px;
    }

    .stat-message {
        color: var(--text-light);
        font-size: 1rem;
        margin-bottom: 22px;
    }

    .stat-actions {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .btn-edit, .btn-delete {
        padding: 8px 14px;
        text-decoration: none;
        color: #fff;
        border-radius: 6px;
        font-size: 0.9rem;
        font-weight: 500;
        transition: background 0.3s;
    }

    .btn-edit {
        background-color: var(--primary);
    }

    .btn-edit:hover {
        background-color: var(--primary-dark);
    }

    .btn-delete {
        background-color: var(--danger);
    }

    .btn-delete:hover {
        background-color: var(--danger-dark);
    }

    .alert-success {
        background: #d4edda;
        border-left: 6px solid #28a745;
        color: #155724;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>

<!-- Contenu -->
<div class="admin-container">
    <h2 class="admin-title">Gestion des Statistiques</h2>

    <?php if (isset($_GET['deleted'])): ?>
        <div class="alert-success">✅ Statistique supprimée avec succès.</div>
    <?php endif; ?>

    <p class="intro-message">
        Bienvenue dans l’espace de gestion des statistiques de votre site. Ici, vous pouvez ajouter, modifier ou supprimer des données 
        clés qui s'affichent sur votre page d’accueil. Veillez à ce que chaque statistique soit concise, pertinente et facile à comprendre 
        pour vos visiteurs.
    </p>

    <div class="form-section">
        <h3><?= $editMode ? "Modifier" : "Ajouter" ?> une statistique</h3>
        <form method="post">
            <input type="hidden" name="id" value="<?= $id ?>">

            <label for="chiffre">Chiffre</label>
            <input type="text" name="chiffre" id="chiffre" value="<?= htmlspecialchars($stat['chiffre']) ?>" required>

            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($stat['titre']) ?>" required>

            <label for="message">Message</label>
            <textarea name="message" id="message" rows="4" required><?= htmlspecialchars($stat['message']) ?></textarea>

            <button type="submit"><?= $editMode ? "Mettre à jour" : "Enregistrer" ?></button>
        </form>
    </div>

    <h3 style="margin-bottom: 20px; color: #333;">Liste des Statistiques</h3>

    <div class="stat-cards-container">
        <?php foreach ($statistiques as $s): ?>
            <div class="stat-card">
                <div class="stat-chiffre"><?= htmlspecialchars($s['chiffre']) ?></div>
                <div class="stat-titre"><?= htmlspecialchars($s['titre']) ?></div>
                <div class="stat-message"><?= htmlspecialchars($s['message']) ?></div>
                <div class="stat-actions">
                    <a href="admin.php?page=nos_statistique/admin_statistique&id=<?= $s['id'] ?>" class="btn-edit">✏️ Modifier</a>
                    <a href="admin.php?page=nos_statistique/admin_statistique&delete=<?= $s['id'] ?>" class="btn-delete" onclick="return confirm('Confirmer la suppression ?')">🗑️ Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
