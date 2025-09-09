<?php
require '../includes/db.php'; // Assure-toi que le fichier établit bien la connexion $pdo

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Adresse email invalide.";
        exit;
    }

    // Vérifier si l’email est déjà inscrit
    $stmt = $pdo->prepare("SELECT * FROM newsletter WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        echo "Cet email est déjà inscrit.";
        exit;
    }

    // Insérer l'utilisateur
    $stmt = $pdo->prepare("INSERT INTO newsletter (full_name, email) VALUES (?, ?)");
    $inserted = $stmt->execute([$name, $email]);

    if ($inserted) {
        echo "Merci pour votre inscription à la newsletter, $name !";
        // Option : rediriger vers une page de succès
        // header('Location: success.php');
        // exit;
    } else {
        echo "Une erreur s’est produite. Veuillez réessayer.";
    }
}
?>
