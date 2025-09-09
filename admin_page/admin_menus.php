<?php
include('../includes/db.php'); // Inclure la connexion à la base de données

// Vérifier si la connexion PDO est bien établie
if (!isset($pdo)) {
    die("Erreur de connexion à la base de données.");
}

// Afficher le bouton pour ajouter un menu
echo "<a href='ajouter_menu.php'><button>Ajouter un menu</button></a>";

// Récupérer tous les menus
$query = "SELECT * FROM menus ORDER BY ordre";
$stmt = $pdo->query($query); // Utiliser PDO pour exécuter la requête

echo "<h2>Liste des Menus</h2>";
echo "<table border='1'>
        <tr>
            <th>ID</th>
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
            <td>" . $row['nom'] . "</td>
            <td>" . $row['lien'] . "</td>
            <td>" . $row['ordre'] . "</td>
            <td>" . ($row['actif'] == 1 ? 'Oui' : 'Non') . "</td>
            <td>
                <a href='modifier_menu.php?id=" . $row['id'] . "'>Modifier</a> | 
                <a href='supprimer_menu.php?id=" . $row['id'] . "'>Supprimer</a>
            </td>
        </tr>";
}

echo "</table>";

// Fermer la connexion PDO (optionnel car PDO ferme la connexion automatiquement à la fin du script)
$pdo = null;
?>
