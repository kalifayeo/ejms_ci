<?php
include('../includes/db.php');

if (!isset($pdo)) {
    die("Erreur de connexion à la base de données.");
}

// Requête
$query = "SELECT sm.id, sm.nom, sm.lien, sm.ordre, sm.actif, m.nom AS menu_nom 
          FROM sous_menus sm 
          INNER JOIN menus m ON sm.menu_id = m.id 
          ORDER BY sm.ordre";
$stmt = $pdo->query($query);
?>

<style>
    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #fff3e0;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .top-bar h2 {
        color: #ff6f00;
        margin: 0;
    }

    .btn-add {
        background-color: #43a047;
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 15px;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-add:hover {
        background-color: #2e7d32;
    }

    .intro {
        margin-bottom: 20px;
        background-color: #e8f5e9;
        padding: 15px;
        border-left: 5px solid #43a047;
        border-radius: 8px;
        color: #2e7d32;
        font-size: 16px;
    }

    .container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .card {
        background-color: #fffdf6;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        flex: 1 1 300px;
        max-width: 350px;
        border-left: 6px solid #ff9800;
    }

    .card h3 {
        color: #ff6f00;
        margin-top: 0;
    }

    .card p {
        color: #444;
        margin: 5px 0;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 15px;
        font-size: 13px;
        font-weight: bold;
        display: inline-block;
    }

    .badge.actif {
        background-color: #c8e6c9;
        color: #2e7d32;
    }

    .badge.inactif {
        background-color: #ffccbc;
        color: #d84315;
    }

    .actions {
        margin-top: 15px;
    }

    .btn-edit, .btn-delete {
        margin-right: 10px;
        padding: 5px 10px;
        font-weight: bold;
        font-size: 14px;
        text-decoration: none;
        border-radius: 4px;
    }

    .btn-edit {
        background-color: #ffe0b2;
        color: #ff6f00;
    }

    .btn-edit:hover {
        background-color: #ffcc80;
    }

    .btn-delete {
        background-color: #ffcdd2;
        color: #c62828;
    }

    .btn-delete:hover {
        background-color: #ef9a9a;
    }
</style>

<div class="top-bar">
    <h2>📂 Gestion des Sous-Menus</h2>
    <a href="admin.php?page=sous_menus/ajouter_sous_menu" class="btn-add">➕ Ajouter un sous-menu</a>
</div>

<div class="intro">
    Ici vous pouvez consulter, modifier ou supprimer les sous-menus liés à vos menus principaux.
</div>

<div class="container">
    <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
        <div class="card">
            <h3><?= htmlspecialchars($row['nom']) ?></h3>
            <p><strong>Menu Parent :</strong> <?= htmlspecialchars($row['menu_nom']) ?></p>
            <p><strong>Lien :</strong> <?= htmlspecialchars($row['lien']) ?></p>
            <p><strong>Ordre :</strong> <?= $row['ordre'] ?></p>
            <p>
                <strong>Statut :</strong>
                <span class="badge <?= $row['actif'] ? 'actif' : 'inactif' ?>">
                    <?= $row['actif'] ? 'Actif' : 'Inactif' ?>
                </span>
            </p>
            <div class="actions">
                <a href="admin.php?page=sous_menus/modifier_sous_menu&id=<?= $row['id'] ?>" class="btn-edit">✏️ Modifier</a>
                <a href="admin.php?page=sous_menus/supprimer_sous_menu&id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce sous-menu ?');">🗑️ Supprimer</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>
