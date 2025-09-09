<?php
session_start(); // Démarrer la session
require_once '../includes/db.php'; // Connexion à la base de données

function enregistrerConnexion($pdo, $utilisateur_id, $statut) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'inconnue';
    $navigateur = $_SERVER['HTTP_USER_AGENT'] ?? 'inconnu';

    $stmt = $pdo->prepare("INSERT INTO connexion (utilisateur_id, adresse_ip, navigateur, statut_connexion)
                           VALUES (?, ?, ?, ?)");
    $stmt->execute([$utilisateur_id, $ip, $navigateur, $statut]);
}

if (isset($_POST['connexion'])) {
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM inscription WHERE email = ?");
    $stmt->execute([$email]);
    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
        // Enregistrement de l'utilisateur connecté
        $_SESSION['user'] = [
            'id' => $utilisateur['id'],
            'nom_complet' => $utilisateur['nom_complet'],
            'email' => $utilisateur['email'],
        ];

        // Mettre à jour la date de dernière connexion
        $pdo->prepare("UPDATE inscription SET derniere_connexion = NOW() WHERE id = ?")->execute([$utilisateur['id']]);
        enregistrerConnexion($pdo, $utilisateur['id'], 'réussie');

        // Redirection vers une page d'accueil ou dashboard
        header('Location: ../index.php'); // ou la page principale du site
        exit();
    } else {
        if ($utilisateur) {
            enregistrerConnexion($pdo, $utilisateur['id'], 'échouée');
        }
        echo "❌ Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion | EJMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    :root {
      --orange: #f39c12;
      --green: #27ae60;
      --light-gray: #f7f9fa;
      --dark-gray: #2c3e50;
    }

    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      height: 100vh;
      background-color: var(--light-gray);
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .loader {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      transition: opacity 0.5s ease-out;
    }

    .loader.hidden {
      opacity: 0;
      pointer-events: none;
    }

    .spinner {
      border: 8px solid #f3f3f3;
      border-top: 8px solid var(--orange);
      border-bottom: 8px solid var(--green);
      border-radius: 50%;
      width: 60px;
      height: 60px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .container {
      display: flex;
      width: 90%;
      max-width: 1000px;
      height: 600px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      border-radius: 15px;
      overflow: hidden;
      background-color: white;
      animation: fadeSlideIn 1s ease forwards;
    }

    @keyframes fadeSlideIn {
      0% {
        opacity: 0;
        transform: translateY(30px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .left {
      flex: 1;
      background: linear-gradient(135deg, var(--orange), var(--green));
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      animation: fadeInLeft 1.2s ease;
      text-align: center;
    }

    .left img {
      width: 120px;
      height: auto;
      margin-bottom: 20px;
      animation: fadeIn 1s ease;
    }

    @keyframes fadeInLeft {
      from { opacity: 0; transform: translateX(-50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }

    .left h1 {
      font-size: 2.5rem;
      margin-bottom: 15px;
    }

    .left p {
      font-size: 1.1rem;
      max-width: 400px;
      line-height: 1.6;
    }

    .right {
      flex: 1;
      padding: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: fadeInRight 1.2s ease;
    }

    @keyframes fadeInRight {
      from { opacity: 0; transform: translateX(50px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .form-box {
      width: 100%;
      max-width: 400px;
    }

    .form-box .logo-connexion {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-bottom: 25px;
    }

    .form-box .logo-connexion img {
      width: 40px;
      height: auto;
    }

    .form-box h2 {
      color: var(--dark-gray);
      font-size: 1.8rem;
    }

    .form-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 1rem;
    }

    .form-box button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      background: linear-gradient(90deg, var(--green), var(--orange));
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .form-box button:hover {
      background: linear-gradient(90deg, var(--orange), var(--green));
    }

    .form-box p {
      margin-top: 15px;
      text-align: center;
    }

    .form-box a {
      color: var(--orange);
      text-decoration: none;
    }

    .form-box a:hover {
      text-decoration: underline;
    }

    .forgot-link {
      text-align: right;
      margin-top: -8px;
      margin-bottom: 12px;
    }

    .error-message {
      color: red;
      text-align: center;
      margin-bottom: 15px;
      font-weight: bold;
    }

    @media screen and (max-width: 768px) {
      .container {
        flex-direction: column;
        height: auto;
      }

      .left, .right {
        width: 100%;
        padding: 30px;
      }

      .left img {
        margin-top: 20px; /* descend le logo */
        margin-bottom: 20px;
      }

      .left h1 {
        font-size: 2rem;
      }

      .left p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

<div class="loader" id="loader">
  <div class="spinner"></div>
</div>

<div class="container">
  <div class="left">
    <img src="../IMG/logoejms.png" alt="Logo EJMS">
    <h1>EJMS</h1>
    <p>Optimisez votre quotidien avec notre plateforme de gestion moderne. Simple, rapide et efficace. Connectez-vous pour accéder à votre espace sécurisé.</p>
  </div>

  <div class="right">
    <div class="form-box">

      <div class="logo-connexion">
        
        <h2>🔐 Connexion</h2>
      </div>
      <?php if (isset($_GET['message'])): ?>
    <p style="color:red; font-weight:bold;"><?= htmlspecialchars($_GET['message']) ?></p>
<?php endif; ?>

      <?php if (!empty($erreur)) : ?>
        <div class="error-message"><?= $erreur ?></div>
      <?php endif; ?>

      <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>

        <div class="forgot-link">
          <a href="mot-de-passe-oublie.php">Mot de passe oublié ?</a>
        </div>

        <button type="submit" name="connexion">Se connecter</button>
      </form>

      <p>Pas encore inscrit ? <a href="inscription.php">Créer un compte</a></p>
    </div>
  </div>
</div>

<script>
  window.addEventListener("load", () => {
    document.getElementById("loader").classList.add("hidden");
  });
</script>

</body>
</html>
