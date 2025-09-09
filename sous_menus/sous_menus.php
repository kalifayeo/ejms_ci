<?php
include('../includes/db.php'); // Inclure la connexion à la base de données

// Vérifier si la connexion PDO est bien établie
if (!isset($pdo)) {
    die("Erreur de connexion à la base de données.");
}

// Afficher le bouton pour ajouter un sous-menu
echo "<a href='ajouter_sous_menu.php'><button>Ajouter un sous-menu</button></a>";

// Récupérer tous les sous-menus avec le nom du menu auquel ils appartiennent
$query = "SELECT sm.id, sm.nom, sm.lien, sm.ordre, sm.actif, m.nom AS menu_nom 
          FROM sous_menus sm 
          INNER JOIN menus m ON sm.menu_id = m.id 
          ORDER BY sm.ordre";
$stmt = $pdo->query($query); // Utiliser PDO pour exécuter la requête

echo "<h2>Liste des Sous-Menus</h2>";
echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>Menu</th>
            <th>Nom</th>
            <th>Lien</th>
            <th>Ordre</th>
            <th>Actif</th>
            <th>Actions</th>
        </tr>";

// Afficher les résultats
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
            <td>" . $row['id'] . "</td>
            <td>" . $row['menu_nom'] . "</td>
            <td>" . $row['nom'] . "</td>
            <td>" . $row['lien'] . "</td>
            <td>" . $row['ordre'] . "</td>
            <td>" . ($row['actif'] == 1 ? 'Oui' : 'Non') . "</td>
            <td>
                <a href='modifier_sous_menu.php?id=" . $row['id'] . "'>Modifier</a> | 
                <a href='supprimer_sous_menu.php?id=" . $row['id'] . "'>Supprimer</a>
            </td>
        </tr>";
}

echo "</table>";

// Fermer la connexion PDO (optionnel car PDO ferme la connexion automatiquement à la fin du script)
$pdo = null;
?>
