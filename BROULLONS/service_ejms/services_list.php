<?php include '../includes/db.php'; ?>

<h2>Liste des Services</h2>
<a href="add_service.php">+ Ajouter un service</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Description</th>
        <th>Icône</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    <?php
    $stmt = $pdo->query("SELECT * FROM services ORDER BY date_ajout DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['titre']}</td>
            <td>" . substr($row['description'], 0, 50) . "...</td>
            <td><img src='uploads/{$row['icone']}' width='40'></td>
            <td>{$row['date_ajout']}</td>
            <td>
                <a href='edit_service.php?id={$row['id']}'>Modifier</a> |
                <a href='delete_service.php?id={$row['id']}' onclick=\"return confirm('Supprimer ce service ?')\">Supprimer</a>
            </td>
        </tr>";
    }
    ?>
</table>
