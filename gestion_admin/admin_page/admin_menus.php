<?php
include('../includes/db.php'); // Connexion à la base de données

if (!isset($pdo)) {
    die("Erreur de connexion à la base de données.");
}
?>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f7f6;
        color: #333;
    }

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

    .intro {
        margin-bottom: 30px;
        font-size: 16px;
        color: #555;
        line-height: 1.6;
    }

    .btn-add {
        display: inline-block;
        background: linear-gradient(to right, #ff7f00, #ffa733);
        color: white;
        padding: 12px 24px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    }

    .menu-list {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
    }

    .menu-card {
        background-color: white;
        border-left: 6px solid #4CAF50;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.07);
        padding: 20px;
        width: calc(33.333% - 20px);
        min-width: 280px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }

    .menu-card h3 {
        margin-top: 0;
        color: #ff7f00;
        font-size: 20px;
    }

    .menu-info p {
        margin: 6px 0;
        font-size: 15px;
        color: #555;
    }

    .menu-info p strong {
        color: #333;
    }

    .menu-actions {
        margin-top: 20px;
    }

    .menu-actions a {
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 5px;
        margin-right: 10px;
        font-size: 14px;
        display: inline-block;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-edit {
        background-color: #4CAF50;
        color: white;
    }

    .btn-edit:hover {
        background-color: #43a047;
        transform: scale(1.05);
    }

    .btn-delete {
        background-color: #f44336;
        color: white;
    }

    .btn-delete:hover {
        background-color: #e53935;
        transform: scale(1.05);
    }

    @media (max-width: 900px) {
        .menu-card {
            width: 100%;
        }
    }
</style>

<h2>🧾 Gestion des Menus</h2>
<p class="intro">
    Retrouvez ci-dessous la liste des menus actuellement enregistrés. Vous pouvez en ajouter de nouveaux, modifier ou supprimer ceux déjà existants.
</p>

<a href="admin.php?page=admin_page/ajouter_menu" class="btn-add">➕ Ajouter un menu</a>

<div class="menu-list">
    <?php
    $query = "SELECT * FROM menus ORDER BY ordre";
    $stmt = $pdo->query($query);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "
        <div class='menu-card'>
            <h3>{$row['nom']}</h3>
            <div class='menu-info'>
                <p><strong>Lien :</strong> {$row['lien']}</p>
                <p><strong>Ordre :</strong> {$row['ordre']}</p>
                <p><strong>Actif :</strong> " . ($row['actif'] ? 'Oui' : 'Non') . "</p>
            </div>
            <div class='menu-actions'>
                <a href='admin.php?page=admin_page/modifier_menu&id={$row['id']}' class='btn-edit'>✏️ Modifier</a>
                <a href='supprimer_menu.php?id={$row['id']}' class='btn-delete' onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce menu ?');\">🗑️ Supprimer</a>
            </div>
        </div>";
    }
    ?>
</div>
