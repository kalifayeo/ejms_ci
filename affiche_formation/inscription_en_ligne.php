<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION)) session_start();
// Récupérer l'URL du logo depuis la base de données
$query = "SELECT logo_url FROM parametres WHERE id = 1";
$stmt = $pdo->query($query);
$logoUrl = $stmt->fetch(PDO::FETCH_ASSOC)['logo_url'];

// Récupérer les menus depuis la base de données
$menusQuery = "SELECT * FROM menus WHERE actif = 1 ORDER BY ordre";
$menusStmt = $pdo->query($menusQuery);
$menus = $menusStmt->fetchAll(PDO::FETCH_ASSOC);


// Redirection si l'utilisateur n'est pas connecté
if (!isset($_SESSION['user']['id'])) {
    $msg = urlencode("Veuillez vous connecter pour pouvoir vous inscrire à nos différentes formations. Merci !");
    header("Location: ../inscription&connexion/connexion.php?message=$msg");
    exit();
}

// Récupérer les formations disponibles
$sql = "SELECT id, titre, description FROM catalogue_formations ORDER BY titre ASC";
$stmt = $pdo->query($sql);
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_complet     = $_POST['nom_complet'] ?? '';
    $email           = $_POST['email'] ?? '';
    $telephone       = $_POST['telephone'] ?? '';
    $niveau_etude    = $_POST['niveau_etude'] ?? '';
    $profession      = $_POST['profession'] ?? '';
    $commentaire     = $_POST['commentaire'] ?? '';
    $formation_id    = $_POST['formation_id'] ?? '';
    $date_inscription = date('Y-m-d H:i:s');

    // Vérifier si l'email est déjà inscrit à cette formation
    $stmt = $pdo->prepare("SELECT * FROM inscriptions WHERE email = :email AND formation_id = :formation_id");
    $stmt->execute(['email' => $email, 'formation_id' => $formation_id]);

    if ($stmt->rowCount() > 0) {
        $message = "⚠️ Vous êtes déjà inscrit à cette formation.";
    } else {
        $sql = "INSERT INTO inscriptions (nom_complet, email, telephone, niveau_etude, profession, commentaire, formation_id, date_inscription)
                VALUES (:nom_complet, :email, :telephone, :niveau_etude, :profession, :commentaire, :formation_id, :date_inscription)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nom_complet'      => $nom_complet,
            'email'            => $email,
            'telephone'        => $telephone,
            'niveau_etude'     => $niveau_etude,
            'profession'       => $profession,
            'commentaire'      => $commentaire,
            'formation_id'     => $formation_id,
            'date_inscription' => $date_inscription
        ]);

        $message = "✅ Inscription réussie ! Vous allez recevoir un email de confirmation.";
    }
}





// newleter*/

$alert_script = "";
// Traitement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['full_name']);
  $email = trim($_POST['email']);

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $_SESSION['alert'] = [
          'icon' => 'error',
          'title' => 'Oops...',
          'text' => 'Adresse email invalide.',
          'color' => '#f57c00'
      ];
  } else {
      $stmt = $pdo->prepare("SELECT * FROM newsletter WHERE email = ?");
      $stmt->execute([$email]);

      if ($stmt->rowCount() > 0) {
          $_SESSION['alert'] = [
              'icon' => 'warning',
              'title' => 'Déjà inscrit',
              'text' => 'Cet email est déjà inscrit.',
              'color' => '#f57c00'
          ];
      } else {
          $stmt = $pdo->prepare("INSERT INTO newsletter (full_name, email) VALUES (?, ?)");
          $inserted = $stmt->execute([$name, $email]);

          $_SESSION['alert'] = $inserted
              ? [
                  'icon' => 'success',
                  'title' => "Merci $name!",
                  'text' => 'Vous êtes bien inscrit à la newsletter.',
                  'color' => '#388e3c'
              ]
              : [
                  'icon' => 'error',
                  'title' => 'Erreur',
                  'text' => 'Une erreur s’est produite. Veuillez réessayer.',
                  'color' => '#f57c00'
              ];
      }
  }

  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// Affichage du pop-up si alerte
if (isset($_SESSION['alert'])) {
  $a = $_SESSION['alert'];
  $alert_script = "<script>
      Swal.fire({
          icon: '{$a['icon']}',
          title: '{$a['title']}',
          text: '{$a['text']}',
          confirmButtonColor: '{$a['color']}'
      });
  </script>";
  unset($_SESSION['alert']);
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription en ligne</title>
    <link rel="stylesheet" href="css/style_catalogue.css"> <!-- Ton CSS global ici -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <!-- Feuilles de style externes -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../header_footer/style.css">


  
  <style>
   /* === NAVBAR CUSTOM STYLE === */
.navbar {
  background-color: #079212 !important;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
  transition: background-color 0.5s ease;
  padding: 8px 0;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 1000;
  overflow: visible;
}

/* Logo */
.navbar-brand {
  color: white !important;
  font-weight: bold;
  transition: transform 0.3s ease;
  font-size: 1.5rem;
  margin-right: 10px;
}

.navbar-brand:hover {
  transform: scale(1.05);
  color: #ffa500 !important;
}

/* Liens de navigation */
.navbar-nav {
  display: flex;
  justify-content: center;
  list-style: none;
  padding-left: 0;
  margin-bottom: 0;
  overflow: visible;
}

.navbar-nav .nav-link {
  position: relative;
  color: white !important;
  margin-right: 6px;
  font-weight: 500;
  font-size: 0.9rem;
  transition: color 0.3s ease;
  cursor: pointer;
}

.navbar-nav .nav-link::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0%;
  height: 2px;
  background-color: #ffa500;
  transition: width 0.4s ease;
}

.navbar-nav .nav-link:hover {
  color: #ffa500 !important;
}

.navbar-nav .nav-link:hover::after {
  width: 100%;
}

/* Dropdown wrapper */
.dropdown {
  position: relative;
  overflow: visible;
}

/* Dropdown menu */
.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 250px;
  background-color: #ffffff;
  border: none;
  box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
  animation: fadeInDown 0.3s ease-in-out;
  border-radius: 0;
  display: none;
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.5s ease-out, opacity 0.5s ease-out;
  z-index: 9999;
  opacity: 0;
}

/* Affichage du dropdown */
.dropdown:hover .dropdown-menu {
  display: block;
  max-height: 400px;
  opacity: 1;
}

/* Contenu centré à l'intérieur */
.dropdown-menu .container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 15px 20px;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

/* Items dans le dropdown */
.dropdown-menu .dropdown-item {
  color: #079212;
  font-weight: 500;
  padding: 10px 20px;
  transition: all 0.3s ease;
  flex: 1 1 200px;
}

.dropdown-menu .dropdown-item:hover {
  background-color: #ffa500;
  color: white;
  padding-left: 25px;
}

/* Navbar-toggler */
.navbar-toggler {
  border-color: #ffa500;
  display: block;  /* Modifié de 'none' à 'block' */
}

.navbar-toggler-icon {
  background-image: url("data:image/svg+xml,%3csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3e%3cpath stroke='orange' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

/* Animation dropdown */
@keyframes fadeInDown {
  from {
    opacity: 0;
    transform: translateY(-15px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* === Responsive Design === */
@media (max-width: 768px) {
  .navbar {
    flex-direction: column;
    padding: 1px 0; /* Taille réduite du cadre pour petits écrans */
    align-items: flex-start;
  }

  .navbar-brand {
    font-size: 1.8rem;
    margin: 0 0 1px 1px; /* Rapproche le logo de la gauche */
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 8px;
  }

  .navbar-nav {
    flex-direction: column;
    align-items: center;
    margin-top: 10px;
    width: 100%;
  }

  .navbar-nav .nav-link {
    font-size: 1rem;
    margin-right: 0;
    margin-bottom: 15px;
  }

  .dropdown-menu {
    position: static;
    width: 100%;
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    transition: max-height 0.5s ease-out, opacity 0.5s ease-out;
    box-shadow: none;
  }

  .dropdown-menu.show {
    max-height: 500px;
    opacity: 1;
  }

  .dropdown-menu .container {
    flex-direction: column;
    align-items: center;
    padding: 10px 0;
  }

  .dropdown-menu .dropdown-item {
    font-size: 1rem;
    text-align: center;
  }

  /* Affichage du bouton burger sur les petits écrans */
  .navbar-toggler {
    display: block; /* Assurez-vous que le bouton burger soit visible */
  }
}

/* Style de base du bouton */
.btn-login {
  background-color: orange;
  color: white;
  border: 2px solid orange;
  border-radius: 5px;
  text-decoration: none;
  transition: all 0.3s ease;
  display: inline-block;
  text-align: center;
  font-weight: 500;
}

/* Petit écran (téléphones - <576px) */
@media (max-width: 575.98px) {
  .btn-login {
    padding: 6px 12px;
    font-size: 13px;
  }
}

/* Écran moyen (tablettes - ≥576px et <992px) */
@media (min-width: 576px) and (max-width: 991.98px) {
  .btn-login {
    padding: 8px 16px;
    font-size: 14px;
  }
}

/* Grand écran (ordinateurs - ≥992px) */
@media (min-width: 992px) {
  .btn-login {
    padding: 8px 18px;
    font-size: 14px;
  }
}

/* Effet au survol (pour tous les écrans) */
.btn-login:hover {
  background-color: white;
  color: orange;
  border-color: orange;
}


    </style>
</head>
<body>
  
<!-- Navbar de navigation principale -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-custom">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand d-flex align-items-center gap-2 animated-logo" href="#">
      <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" style="height: 80px; margin-right: 10px;">
      <span class="brand-name">EJMS CI</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarEJMS">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse animated-menu" id="navbarEJMS">
      <ul class="navbar-nav ms-auto">
        <?php foreach ($menus as $menu): ?>
          <?php
            $sousMenus = $pdo->prepare("SELECT * FROM sous_menus WHERE menu_id = ? AND actif = 1 ORDER BY ordre");
            $sousMenus->execute([$menu['id']]);
            $sousMenus = $sousMenus->fetchAll(PDO::FETCH_ASSOC);
          ?>
          <?php if (count($sousMenus) > 0): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown<?= $menu['id'] ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= htmlspecialchars($menu['nom']) ?>
                <i class="fas fa-chevron-down ms-2"></i>
              </a>
              <ul class="dropdown-menu animated-dropdown" aria-labelledby="navbarDropdown<?= $menu['id'] ?>">
                <?php foreach ($sousMenus as $sous): ?>
                  <li><a class="dropdown-item" href="<?= $sous['lien'] ?>">
                    <i class="fas fa-plus me-2"></i><?= htmlspecialchars($sous['nom']) ?>
                  </a></li>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="<?= $menu['lien'] ?>"><?= htmlspecialchars($menu['nom']) ?></a>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>

      <!-- se connecter -->
      <div class="ms-lg-3 mt-3 mt-lg-0 mx-auto">
        <?php if (!isset($_SESSION['user'])): ?>
          <a href="../inscription&connexion/connexion.php" class="btn btn-login d-block mx-auto">SE CONNECTER</a>
        <?php else: ?>
          <?php
            $userId = $_SESSION['user']['id'] ?? null;

            if ($userId) {
              $stmt = $pdo->prepare("SELECT nom, prenom FROM inscription WHERE id = ?");
              $stmt->execute([$userId]);
              $user = $stmt->fetch(PDO::FETCH_ASSOC);

              $prenom = $user['prenom'] ?? '';
              $nom = $user['nom'] ?? '';
              $initiales = '';
              if (!empty($prenom)) $initiales .= strtoupper(substr($prenom, 0, 1));
              if (!empty($nom)) $initiales .= strtoupper(substr($nom, 0, 1));
            }
          ?>
          <div class="dropdown">
            <button class="btn btn-login dropdown-toggle d-block mx-auto" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              Bonjour <?= htmlspecialchars($initiales) ?>
            </button>
             <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li><a class="dropdown-item" href="../mon_profil/mon_profil.php">Mon compte</a></li>
              <li><a class="dropdown-item" href="../mes_formation/mes_formation.php">Formations</a></li>
              <li><hr class="dropdown-divider"></li>
             <li><a class="dropdown-item" href="../includes/logout.php" onclick="return confirmLogout()">Déconnexion</a></li>
<script>
  function confirmLogout() {
    return confirm("Voulez-vous vraiment vous déconnecter ?");
  }
</script>
            </ul>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>


<script>
  let lastScrollTop = 0;
  const navbar = document.querySelector('.navbar');

  window.addEventListener('scroll', () => {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop > lastScrollTop) {
      // On descend => cacher la navbar
      navbar.style.transform = 'translateY(-100%)';
      navbar.style.transition = 'transform 0.3s ease';
    } else {
      // On remonte => afficher la navbar
      navbar.style.transform = 'translateY(0)';
      navbar.style.transition = 'transform 0.3s ease';
    }
    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // Pour éviter valeurs négatives
  });
</script>






<style>
  .catalogue-search {
    width: 100%;
    max-width: 600px;
    margin: 20px auto;
    display: block;
    padding: 14px;
    font-size: 1rem;
    border-radius: 8px;
    border: 1px solid #ccc;
    transition: box-shadow 0.3s ease;
}
.catalogue-search:focus {
    outline: none;
    box-shadow: 0 0 8px rgba(76, 175, 80, 0.5);
}

/* Bloc individuel pour chaque session */
.catalogue-block {
    background-color: rgba(255, 255, 255, 0.95);
    padding: 25px;
    margin: 20px auto;
    border-radius: 10px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    max-width: 900px;
}

.catalogue-session-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2e7d32;
    margin-bottom: 10px;
    border-bottom: 2px solid #4CAF50;
    padding-bottom: 5px;
}

.print-btn-container {
    text-align: center;
    margin-top: 10px;
}

.print-btn {
    background-color: #f57c00;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
}
.print-btn:hover {
    background-color: #e65100;
}
/* === Reset & Base === */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-image: url('../EJMS/ph.jpg');
    background-size: cover;
    background-attachment: fixed;
    background-repeat: no-repeat;
    background-position: center;
    color: #333;
    line-height: 1.6;
    padding: 20px;
    backdrop-filter: blur(3px); /* pour lisibilité */
}

/* === Overlay sombre sur tout le body si besoin === */
/* Vous pouvez ajouter un overlay dans le HTML avec une <div class="overlay"></div> positionnée en fixed si c’est trop clair */

/* === Introduction du catalogue === */
.catalogue-intro {
    text-align: center;
    padding: 60px 20px;
    border-radius: 16px;
    margin-bottom: 50px;
    margin-top: 7%;
    background-color: rgba(0, 0, 0, 0.6); /* voile sombre semi-transparent */
    color: white;
    box-shadow: 0 6px 24px rgba(0, 0, 0, 0.4);
}

.catalogue-intro img {
    max-width: 100%;
    width: 100%;
    height: auto;
    border-radius: 16px;
    display: block;
    margin: 30px auto 20px;
    object-fit: cover;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
}

.catalogue-intro h1 {
    font-size: 3rem;
    font-weight: bold;
    text-transform: uppercase;
    margin-bottom: 20px;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.8);
}

.catalogue-intro p {
    font-size: 1.3rem;
    max-width: 900px;
    margin: 0 auto;
}

/* === Titre secondaire === */
h2.catalogue-subtitle {
    text-align: center;
    color: #ffffff;
    font-size: 2rem;
    margin-bottom: 30px;
    font-weight: 600;
    text-transform: uppercase;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);
}

/* === Bloc de formation === */
.catalogue-formation {
    background-color: rgba(255, 255, 255, 0.95);
    border-left: 6px solid #4CAF50;
    padding: 30px;
    margin: 30px auto;
    border-radius: 12px;
    width: 100%;
    max-width: 1000px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.catalogue-formation:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
}

.catalogue-formation-title {
    font-size: 1.8rem;
    color: #2e7d32;
    font-weight: 700;
    margin-bottom: 20px;
    border-bottom: 2px solid #4CAF50;
    display: inline-block;
    padding-bottom: 8px;
}

.catalogue-formation p {
    font-size: 1rem;
    color: #444;
    margin: 12px 0;
}

/* === Formulaire === */
.form-style label {
    display: block;
    margin-top: 15px;
    font-weight: 600;
    color: #2e7d32;
}
.form-style input,
.form-style select,
.form-style textarea {
    width: 100%;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-top: 6px;
    font-size: 1rem;
    transition: border-color 0.3s;
}
.form-style input:focus,
.form-style select:focus,
.form-style textarea:focus {
    border-color: #4CAF50;
    outline: none;
}

/* === Bouton inscription === */
.catalogue-btn {
    background-color: #4CAF50;
    color: white;
    padding: 12px 24px;
    margin-top: 20px;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s ease;
}

.catalogue-btn:hover {
    background-color: #388E3C;
}

/* === Messages généraux === */
p.catalogue-message {
    color: #2e7d32;
    background-color: #e8f5e9;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    margin-top: 20px;
    font-weight: 500;
}

.catalogue-inactive {
    color: #D32F2F;
    font-weight: bold;
    background-color: #ffebee;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    margin-top: 20px;
}

.catalogue-active {
    color: #2e7d32;
    font-weight: bold;
    background-color: #e8f5e9;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    margin-top: 20px;
}

/* === Responsive === */
@media screen and (max-width: 768px) {
    .catalogue-intro h1 {
        font-size: 2rem;
    }
    .catalogue-intro p {
        font-size: 1.1rem;
    }
    .catalogue-formation {
        padding: 20px;
        margin: 20px;
    }
    .catalogue-btn {
        width: 100%;
    }
}

.catalogue-intro img {
  max-width: 100%;
  width: 100%;
  height: auto;
  border-radius: 16px;
  display: block;
  margin: 30px auto 20px;
  object-fit: cover;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
}

</style>

<!-- === Section d’introduction === -->
<section class="catalogue-intro">
  <h1>Formulaire d'inscription en ligne</h1>
   
  <p>Veuillez remplir les informations ci-dessous pour vous inscrire à la formation de votre choix.</p>
</section>

<!-- === Liste des Formations === -->
<section class="catalogue-formation">
  <h2 class="catalogue-formation-title">Nos Formations</h2>
  <ul style="list-style: disc; padding-left: 20px;">
    <?php foreach ($formations as $formation): ?>
      <li style="margin-bottom: 10px;">
        <strong><?= htmlspecialchars($formation['titre']) ?></strong><br>
        <small><?= htmlspecialchars($formation['description']) ?></small>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- === Formulaire d'inscription === -->
<section class="catalogue-formation">
  <div class="form-style">
    <h2 class="catalogue-formation-title">Inscription</h2>
    <form method="post">

      <label for="nom_complet">Nom complet</label>
      <input type="text" name="nom_complet" id="nom_complet" required>

      <label for="email">Adresse email</label>
      <input type="email" name="email" id="email" required>

      <label for="telephone">Téléphone</label>
      <input type="text" name="telephone" id="telephone" required>

      <label for="niveau_etude">Niveau d’étude</label>
      <select name="niveau_etude" id="niveau_etude" required>
        <option value="">-- Sélectionner --</option>
        <option value="CEP">CEP</option>
        <option value="BEPC">BEPC</option>
        <option value="BAC">BAC</option>
        <option value="BTS">BTS</option>
        <option value="Licence">Licence</option>
        <option value="Master">Master</option>
        <option value="Doctorat">Doctorat</option>
        <option value="Autre">Autre</option>
      </select>

      <label for="profession">Profession</label>
      <select name="profession" id="profession" required>
        <option value="">-- Sélectionner --</option>
        <option value="Élève">Élève</option>
        <option value="Étudiant">Étudiant</option>
        <option value="Fonctionnaire">Fonctionnaire</option>
        <option value="Entrepreneur">Entrepreneur</option>
        <option value="Sans emploi">Sans emploi</option>
        <option value="Autre">Autre</option>
      </select>

      <label for="commentaire">Commentaire (facultatif)</label>
      <textarea name="commentaire" id="commentaire" rows="4"></textarea>

      <label for="formation_id">Formation souhaitée</label>
      <select name="formation_id" id="formation_id" required>
        <option value="">-- Sélectionner --</option>
        <?php foreach ($formations as $formation): ?>
          <option value="<?= $formation['id'] ?>"><?= htmlspecialchars($formation['titre']) ?></option>
        <?php endforeach; ?>
      </select>

      <button type="submit" class="catalogue-btn">S’inscrire</button>

      <!-- === Message de confirmation === -->
      <?php if ($message): ?>
        <p class="<?= str_contains($message, 'réussie') ? 'catalogue-message' : 'catalogue-inactive' ?>">
          <?= $message ?>
        </p>
      <?php endif; ?>

    </form>
  </div>
</section>


<footer class="site-footer bg-green text-light py-5">
    <div class="container">
        <div class="row gy-4">
        <!-- Logo + description -->
<div class="col-md-3">
    <?php
    $stmt = $pdo->query("SELECT * FROM footer_company_info LIMIT 1");
    $company = $stmt->fetch();
    ?>
    <!-- Vérification du chemin d'accès avec taille réduite -->
    <img src="../tableau_bord/<?= $company['logo_url'] ?>" class="img-fluid mb-2" alt="Logo" style="max-width: 150px; height: auto;" />
    <p><?= $company['description'] ?></p>
</div>



            <!-- Contact -->
            <div class="col-md-3">
                <?php
                $stmt = $pdo->query("SELECT * FROM footer_contacts LIMIT 1");
                $contact = $stmt->fetch();
                ?>
                <h5 class="text-orange">Contact</h5>
                <p><strong>Adresse :</strong> <?= $contact['address'] ?></p>
                <p><strong>Téléphone :</strong> <?= $contact['phone'] ?></p>
                <p><strong>WhatsApp :</strong> <?= $contact['whatsapp'] ?></p>
                <p><strong>Email :</strong> <a href="mailto:<?= $contact['email'] ?>" class="text-light"><?= $contact['email'] ?></a></p>
                <a href="<?= $contact['google_map_link'] ?>" target="_blank" class="text-warning">Voir sur Google Maps</a>
            </div>

            <!-- Liens -->
            <div class="col-md-3">
                <h5 class="text-orange">Liens</h5>
                <div class="row">
                    <?php
                    $types = ['service', 'support', 'legal', 'sitemap'];
                    foreach ($types as $type):
                        $stmt = $pdo->prepare("SELECT * FROM footer_links WHERE type = ? ORDER BY position ASC");
                        $stmt->execute([$type]);
                        $links = $stmt->fetchAll();
                        if (count($links)):
                    ?>
                    <div class="col-6">
                        <h6><?= ucfirst($type) ?></h6>
                        <ul class="list-unstyled">
                            <?php foreach ($links as $link): ?>
                                <li><a href="<?= $link['url'] ?>" class="text-light text-decoration-none"><?= $link['label'] ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </div>
            </div>

            <!-- Réseaux sociaux + Newsletter -->
            <div class="col-md-3">
                <!-- Réseaux -->
                <?php
                $stmt = $pdo->query("SELECT * FROM footer_socials");
                $socials = $stmt->fetchAll();
                ?>
                <h5 class="text-orange">Suivez-nous</h5>
                <div class="mb-3">
                    <?php foreach ($socials as $s): ?>
                        <a href="<?= $s['url'] ?>" target="_blank" class="text-light me-3 fs-5">
                            <i class="<?= $s['icon_class'] ?>"></i>
                        </a>
                    <?php endforeach; ?>
                </div>

               

<!-- Newsletter -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<h5 class="text-orange">Newsletter</h5>

<form action="#" method="post" class="newsletter-form">
    <input type="text" name="full_name" class="form-control mb-3" placeholder="Votre nom" required>
    <input type="email" name="email" class="form-control mb-3" placeholder="Votre email" required>
    <button type="submit" class="btn btn-orange w-100">S’inscrire</button>
</form>

<?= $alert_script ?>

            </div>
        </div>

        <hr class="my-4 border-light">

        <div class="row text-center">
            <!-- Mentions légales -->
            <div class="col-md-6 mb-2">
                <?php
                $stmt = $pdo->query("SELECT * FROM footer_legal LIMIT 1");
                $legal = $stmt->fetch();
                ?>
                <p class="small"><?= $legal['legal_mentions'] ?> | <?= $legal['privacy_policy'] ?></p>
            </div>

            <!-- Langues -->
            <div class="col-md-6 mb-2">
                <?php
                $stmt = $pdo->query("SELECT * FROM footer_languages");
                $languages = $stmt->fetchAll();
                ?>
                <p class="small mb-0">
                    Langue :
                    <?php foreach ($languages as $lang): ?>
                        <a href="?lang=<?= $lang['code'] ?>" class="text-light mx-1<?= $lang['is_default'] ? ' fw-bold' : '' ?>">
                            <?= $lang['label'] ?>
                        </a>
                    <?php endforeach; ?>
                </p>
            </div>

            <!-- Copyright -->
            <div class="col-12 mt-3">
                <p class="text-muted small mb-0"><?= $company['copyright'] ?></p>
            </div>
        </div>
    </div>
</footer>







  <!-- Popper.js + Bootstrap 5.3.2 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MRCZgzUn2m6aMLZIjU2iL5VPzEjXwBeV9+i6nKXnKp6r6kIigRFa+JWv0CW1zA2d" crossorigin="anonymous"></script>

  
  <!-- Script : Activation des dropdowns sur mobile -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      if (window.innerWidth <= 768) {
        const dropdowns = document.querySelectorAll('.dropdown');

        dropdowns.forEach(dropdown => {
          const toggleLink = dropdown.querySelector('.nav-link');
          toggleLink.addEventListener('click', function (e) {
            e.preventDefault();
            dropdowns.forEach(d => {
              if (d !== dropdown) d.classList.remove('active');
            });
            dropdown.classList.toggle('active');
          });
        });
      }
    });
  </script>


</body>
</html>
