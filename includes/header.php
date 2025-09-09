<?php
// Connexion à la base de données
$host = 'localhost'; // Adresse du serveur
$dbname = 'ejms_ci'; // Nom de la base de données
$username = 'root'; // Nom d'utilisateur
$password = ''; // Mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer les images depuis la base de données
    $stmt = $pdo->query("SELECT * FROM header_images ORDER BY created_at DESC");
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header avec Carrousel Dynamique</title>
    
    <!-- Lien vers le fichier CSS -->
    <link rel="stylesheet" href="styles.css">
    <!-- Lien vers Bootstrap pour une meilleure gestion du carrousel -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Style spécifique pour le carrousel */
        .carousel-item img {
            width: 100%; /* Faire en sorte que les images s'adaptent à la largeur du conteneur */
            height: 500px; /* Fixer la hauteur des images du carrousel */
            object-fit: cover; /* Garder le ratio de l'image et remplir le conteneur sans déformation */
        }

        .carousel-control-prev-icon, .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.5); /* Couleur des boutons de navigation */
            border-radius: 50%;
        }

        /* Style du carrousel */
        #headerCarousel {
            position: relative;
            overflow: hidden;
        }

        .carousel-caption {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
    </style>
</head>
<body>

    <!-- Section Header avec Carrousel -->
    <div id="headerCarousel" class="carousel slide" data-ride="carousel" data-interval="3000">
        <div class="carousel-inner" id="carousel-images">
            <!-- PHP pour afficher les images -->
            <?php
            $isFirst = true;
            foreach ($images as $image) {
                $activeClass = $isFirst ? 'active' : ''; // La première image est active
                echo "<div class='carousel-item $activeClass'>";
                echo "<img src='" . $image['image_url'] . "' class='d-block w-100' alt='" . $image['description'] . "'>";
                echo "<div class='carousel-caption d-none d-md-block'>";
                echo "<h5>" . $image['description'] . "</h5>";
                echo "</div>";
                echo "</div>";
                $isFirst = false;
            }
            ?>
        </div>
        
        <!-- Contrôles du carrousel -->
        <a class="carousel-control-prev" href="#headerCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#headerCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>

    <!-- Lien vers jQuery et Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
