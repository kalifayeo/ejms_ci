<?php 
require_once '../includes/db.php';

if (isset($_POST['inscription'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];
    $telephone = $_POST['telephone'] ?? null;
    $adresse = $_POST['adresse'] ?? null;
    $ville = $_POST['ville'] ?? null;
    $pays = $_POST['pays'] ?? null;
    $date_naissance = $_POST['date_naissance'] ?? null;

    $photo = null;
    $cv = null;

    if ($mot_de_passe !== $confirmation) {
        $message = "❌ Les mots de passe ne correspondent pas.";
    } else {
        if (!empty($_FILES['photo']['name'])) {
            $photoName = uniqid() . "_" . basename($_FILES['photo']['name']);
            $photoPath = 'uploads/photos/' . $photoName;
            move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
            $photo = $photoPath;
        }

        if (!empty($_FILES['cv']['name'])) {
            $cvName = uniqid() . "_" . basename($_FILES['cv']['name']);
            $cvPath = 'uploads/cv/' . $cvName;
            move_uploaded_file($_FILES['cv']['tmp_name'], $cvPath);
            $cv = $cvPath;
        }

        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO inscription 
            (nom, prenom, email, mot_de_passe, telephone, adresse, date_naissance, photo, cv, ville, pays) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([ 
            $nom, $prenom, $email, $mot_de_passe_hash, $telephone, $adresse, 
            $date_naissance, $photo, $cv, $ville, $pays
        ]);

        $message = "✅ Inscription réussie !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription | EJMS</title>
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
      background-color: var(--light-gray);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 20px;
      min-height: 100vh;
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
      flex-direction: row;
      flex-wrap: wrap;
      width: 100%;
      max-width: 1000px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      border-radius: 15px;
      overflow: hidden;
      background-color: white;
      animation: fadeSlideIn 1s ease forwards;
    }

    @keyframes fadeSlideIn {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .left, .right {
      flex: 1 1 100%;
      padding: 30px;
    }

    @media screen and (min-width: 768px) {
      .left, .right {
        flex: 1;
      }
    }

    .left {
      background: linear-gradient(135deg, var(--orange), var(--green));
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
    }

    .left img {
      width: 120px;
      margin-bottom: 20px;
    }

    .left h1 {
      font-size: 2.5rem;
      margin-bottom: 15px;
    }

    .left p {
      font-size: 1.1rem;
      max-width: 400px;
    }

    .right {
      display: flex;
      justify-content: center;
      align-items: flex-start;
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

    .form-box h2 {
      color: var(--dark-gray);
      font-size: 1.8rem;
    }

    .form-box input, .form-box label {
      width: 100%;
      display: block;
    }

    .form-box input {
      padding: 12px;
      margin: 8px 0;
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

    .error-message {
      color: red;
      text-align: center;
      margin-bottom: 15px;
      font-weight: bold;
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
    <p>Rejoignez notre plateforme et simplifiez la gestion de vos activités. Remplissez le formulaire pour créer votre compte.</p>
  </div>

  <div class="right">
    <div class="form-box">
      <div class="logo-connexion">
        <h2>📝 Inscription</h2>
      </div>

      <?php if (!empty($message)) : ?>
        <div class="error-message"><?= $message ?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
        <input type="password" name="confirmation" placeholder="Confirmer le mot de passe" required>
        <input type="text" name="telephone" placeholder="Téléphone">
        <input type="text" name="adresse" placeholder="Adresse">
        <input type="date" name="date_naissance">
        <input type="text" name="ville" placeholder="Ville">
        <input type="text" name="pays" placeholder="Pays">

        <label>Photo (facultatif)</label>
        <input type="file" name="photo">

        <label>CV (facultatif)</label>
        <input type="file" name="cv">
        
        <button type="submit" name="inscription">S'inscrire</button>
        <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
      </form>
    </div>
  </div>
</div>

<script>
  const loader = document.getElementById("loader");
  window.addEventListener("load", () => {
    loader.classList.add("hidden");
  });
</script>

</body>
</html>
