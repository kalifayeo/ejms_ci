<?php
// Connexion à la base de données (à adapter à ton projet)
require_once '../includes/db.php'; // suppose que ce fichier gère la connexion PDO
if (!isset($_SESSION)) session_start();
// Récupérer l'URL du logo depuis la base de données
$query = "SELECT logo_url FROM parametres WHERE id = 1";
$stmt = $pdo->query($query);
$logoUrl = $stmt->fetch(PDO::FETCH_ASSOC)['logo_url'];

// Récupérer les menus depuis la base de données
$menusQuery = "SELECT * FROM menus WHERE actif = 1 ORDER BY ordre";
$menusStmt = $pdo->query($menusQuery);
$menus = $menusStmt->fetchAll(PDO::FETCH_ASSOC);

// Récupération des informations générales de la société
$stmt = $pdo->query("SELECT * FROM a_propos LIMIT 1");
$apropos = $stmt->fetch();

// Mot du fondateur
$stmt = $pdo->query("SELECT * FROM mot_fondateur LIMIT 1");
$mot_fondateur = $stmt->fetch();

// Domaines d’activité
$stmt = $pdo->query("SELECT * FROM domaines_activite");
$domaines = $stmt->fetchAll();

// Statistiques
$stmt = $pdo->query("SELECT * FROM stats_apropos");
$stats = $stmt->fetchAll();

// Équipe
$stmt = $pdo->query("SELECT * FROM equipe");
$equipe = $stmt->fetchAll();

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
    <title>À propos - <?= htmlspecialchars($apropos['nom_entreprise']) ?></title>
    <link rel="stylesheet" href="css/a_propos.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    

 <!-- Feuilles de style externes -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../header_footer/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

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





    /* === A PROPOS CUSTOM STYLE === */
/* ============ CONTENEUR GLOBAL ============ */
/* Comme la section .a-propos-container a été supprimée,
   on supprime ou commente ses styles pour éviter effet résidu */

/* .a-propos-container {
  position: relative;
  background: url('../IMG/35276DEE-2721-48FB-A051-7A7F1E6F931C.PNG') no-repeat center center / cover;
  padding: 40px 20px;
}

.a-propos-container::before {
  content: "";
  position: absolute;
  inset: 0;
  background-color: rgba(255, 255, 255, 0.92);
  z-index: 0;
}

.a-propos-container > * {
  position: relative;
  z-index: 1;
} */

/* ============ SECTION À PROPOS ============ */
/* Suppression des styles liés à .apropos-section puisque la section est retirée
   Si tu gardes certains éléments, adapte la classe dans le HTML et CSS */

.apropos-section {
  /* inutile si la section n'existe plus */
  /* Si tu utilises ce style ailleurs, garde-le */
  position: relative;
  overflow: hidden;
  padding: 40px;
  color: #fff;
}

.apropos-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: url('../EJMS/apropos2.jpg');
  background-size: cover;
  background-position: center;
  opacity: 0.4;
  filter: brightness(0.6) blur(3px);
  z-index: 0;
}

.apropos-section > * {
  position: relative;
  z-index: 1;
}

.apropos-section .presentation p {
  color: #000; /* texte noir */
}

/* ============ MOT DU FONDATEUR ============ */
.mot-fondateur {
  position: relative;
  overflow: hidden;
  padding: 40px;
  color: #fff;
}

.mot-fondateur::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: url('../EJMS/4.jpg');
  background-size: cover;
  background-position: center;
  opacity: 0.3;
  filter: brightness(0.9) blur(2px);
  z-index: 0;
}

.mot-fondateur > * {
  position: relative;
  z-index: 1;
}

/* ============ DOMAINES D'ACTIVITÉ ============ */
.domaines {
  position: relative;
  overflow: hidden;
  padding: 40px;
  color: #fff;
}

.domaines::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: url('../EJMS/aproposvert.jpg');
  background-size: cover;
  background-position: center;
  opacity: 0.6;
  filter: brightness(0.8) blur(2px);
  z-index: 0;
}

.domaines > * {
  position: relative;
  z-index: 1;
}

.domaines-liste {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 20px;
}

.domaine {
  background-color: rgba(0, 0, 0, 0.4);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(2px);
  transition: transform 0.3s, box-shadow 0.3s;
}

.domaine:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
}

/* ============ STATISTIQUES ============ */
.stats {
  position: relative;
  overflow: hidden;
  padding: 40px 20px;
  color: #fff;
  text-align: center;
}

.stats::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: url('../EJMS/stats.jpg'); /* Remplace ce chemin si besoin */
  background-size: cover;
  background-position: center;
  opacity: 0.5;
  filter: brightness(0.8) blur(2px);
  z-index: 0;
}

.stats > * {
  position: relative;
  z-index: 1;
}

/* Liste des stats en Flexbox */
.stats-liste {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
}

/* Bloc individuel */
.stat {
  flex: 0 1 250px;
  max-width: 300px;
  background-color: rgba(0, 0, 0, 0.4);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(2px);
  transition: transform 0.3s, box-shadow 0.3s;
}

.stat:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
}

.stat i {
  font-size: 40px;
  margin-bottom: 10px;
  display: block;
}

/* Responsive mobile */
@media (max-width: 600px) {
  .stat {
    flex: 0 1 100%;
    max-width: 90%;
  }
}

/* ============ ÉQUIPE ============ */
.equipe {
  position: relative;
  overflow: hidden;
  padding: 40px;
  color: #fff;

  /* Image de fond */
  background-image: url('../EJMS/eq.jpeg'); /* remplace par le chemin correct */
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}

/* Voile sombre semi-transparent pour meilleure lisibilité */
.equipe::before {
  content: "";
  position: absolute;
  inset: 0;
  background-color: rgba(0, 0, 0, 0.5); /* voile noir translucide */
  filter: blur(2px);
  z-index: 0;
}

.equipe > * {
  position: relative;
  z-index: 1;
}

/* Le reste reste inchangé */
.membres {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 25px;
}

.membre {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 20px;
  padding: 25px;
  text-align: center;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
  backdrop-filter: blur(8px);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.membre:hover {
  transform: translateY(-8px) scale(1.03);
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.6);
}

.membre img {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border-radius: 50%;
  margin-bottom: 15px;
  border: 4px solid #fff;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

.membre h4 {
  color: #000;
  margin: 10px 0 5px;
  font-size: 20px;
  font-weight: 600;
}

.membre p {
  font-size: 15px;
  line-height: 1.5;
}

/* ============ preentation ============ */

.presentation {
  position: relative;
  padding: 40px 30px;
  color: #000;
  background-image: url('../EJMS/apropos.jpg'); /* Remplace avec ton image */
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  border-radius: 15px;
  overflow: hidden;
  margin-bottom: 40px;
}

/* Voile blanc transparent */
.presentation::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(1.5px);
  z-index: 0;
  border-radius: 15px;
}

/* Contenu au-dessus du voile */
.presentation-content {
  position: relative;
  z-index: 1;
  max-width: 800px;
  margin: 0 auto;
  text-align: center;
}

.presentation-content h2 {
  font-size: 32px;
  margin-bottom: 20px;
  font-weight: 700;
  color: #000;
}

.presentation-content p {
  font-size: 16px;
  line-height: 1.6;
  color: #000;
}

.presentation-content .details p {
  margin-top: 15px;
  font-weight: 500;
  color: #222;
}




.apropos-header {
  text-align: center;
  margin-top: 50px; /* Ajuste cette valeur selon l'espacement souhaité */
}

.apropos-header img {
  max-width: 180px;
  height: auto;
  margin-bottom: 15px;
}

.apropos-header h1 {
  font-size: 36px;
  font-weight: bold;
  margin-bottom: 10px;
}

.apropos-header .slogan {
  font-size: 18px;
  font-style: italic;
  color: #333;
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
    <!-- En-tête de présentation -->
    <div class="apropos-header">
      <img src="../admin_apropos/apropos/uploads/<?= htmlspecialchars($apropos['image_presentation']) ?>" alt="Présentation EJMS">
      <h1><?= htmlspecialchars($apropos['nom_entreprise']) ?></h1>
      <p class="slogan"><?= htmlspecialchars($apropos['slogan']) ?></p>
    </div>
<!-- Présentation générale -->
<div class="presentation">
  <div class="presentation-content">
    <h2>QUI SOMMES-NOUS ?</h2>
    <p><?= nl2br(htmlspecialchars($apropos['presentation'])) ?></p>
    <div class="details">
      <p><strong>Date de création :</strong> <?= date('d F Y', strtotime($apropos['date_creation'])) ?></p>
    </div>
  </div>
</div>


    <!-- Vision, mission, valeurs -->

    <style>
      .vision-mission {
  position: relative;
  padding: 40px 30px;
  color: #fff;
  background-image: url('../EJMS/apropos2.jpg'); /* mets ici le chemin de ton image */
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  filter: brightness(0.85);
  border-radius: 15px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
  overflow: hidden;
  z-index: 0;
}

/* Voile sombre léger sur l'image pour lisibilité */
.vision-mission::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 0;
  border-radius: 15px;
}

/* Contenu devant le voile */
.vision-mission > * {
  position: relative;
  z-index: 1;
}

/* Accordéon styles */
.accordion-item {
  margin-bottom: 15px;
  border-radius: 10px;
  background-color: rgba(255, 255, 255, 0.1);
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  overflow: hidden;
  transition: background-color 0.3s ease;
}

.accordion-item.active {
  background-color: rgba(255, 255, 255, 0.25);
}

.accordion-header {
  width: 100%;
  padding: 15px 20px;
  background: transparent;
  border: none;
  text-align: left;
  font-size: 1.3rem;
  font-weight: 600;
  color: #fff;
  cursor: pointer;
  outline: none;
  transition: color 0.3s ease;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.accordion-header:hover {
  color: #ffd700; /* doré au survol */
}

.accordion-header::after {
  content: "▼";
  font-size: 1rem;
  transition: transform 0.3s ease;
  color: #fff;
}

.accordion-item.active .accordion-header::after {
  transform: rotate(-180deg);
}

.accordion-content {
  max-height: 0;
  overflow: hidden;
  padding: 0 20px;
  color: #eee;
  font-size: 1rem;
  line-height: 1.5;
  transition: max-height 0.4s ease;
}

.accordion-item.active .accordion-content {
  padding: 15px 20px;
  max-height: 500px; /* hauteur max pour animation */
}

/* iframe styling */
.vision-mission iframe {
  margin-top: 25px;
  border-radius: 12px;
  box-shadow: 0 4px 16px rgba(0,0,0,0.3);
}

    </style>
    <div class="vision-mission">
      <div class="accordion-item">
        <button class="accordion-header">Notre Vision</button>
        <div class="accordion-content">
          <p><?= nl2br(htmlspecialchars($apropos['vision'])) ?></p>
        </div>
      </div>
      <div class="accordion-item">
        <button class="accordion-header">Notre Mission</button>
        <div class="accordion-content">
          <p><?= nl2br(htmlspecialchars($apropos['mission'])) ?></p>
        </div>
      </div>
      <div class="accordion-item">
        <button class="accordion-header">Nos Valeurs</button>
        <div class="accordion-content">
          <p><?= nl2br(htmlspecialchars($apropos['valeurs'])) ?></p>
        </div>
      </div>
      <iframe src="../gestion_admin/pdf_essai/pdf.php" style="border: none; width: 100%; height: 200px;" loading="lazy"></iframe>
    </div>

    <!-- Mot du fondateur -->
    <div class="mot-fondateur">
      <h2>Mot du fondateur</h2>
      <div class="fondateur">
        <img src="../admin_apropos/mot_fondateur/uploads/<?= htmlspecialchars($mot_fondateur['photo']) ?>" alt="<?= htmlspecialchars($mot_fondateur['nom']) ?>">
        <div class="texte-fondateur">
          <h3><?= htmlspecialchars($mot_fondateur['nom']) ?></h3>
          <p class="fonction"><em><?= htmlspecialchars($mot_fondateur['fonction']) ?></em></p>
          <blockquote><?= nl2br(htmlspecialchars($mot_fondateur['message'])) ?></blockquote>
        </div>
      </div>
    </div>

    <!-- Domaines d'activité -->
    <div class="domaines">
      <h2>Nos domaines d’activité</h2>
      <div class="domaines-liste">
        <?php foreach ($domaines as $d): ?>
          <div class="domaine">
            <img src="../admin_apropos/activite/uploads/<?= htmlspecialchars($d['icone']) ?>" alt="<?= htmlspecialchars($d['titre']) ?>">
            <h4><?= htmlspecialchars($d['titre']) ?></h4>
            <p><?= nl2br(htmlspecialchars($d['description'])) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Statistiques -->
    <div class="stats">
      <h2>Quelques chiffres</h2>
      <div class="stats-liste">
        <?php foreach ($stats as $s): ?>
          <div class="stat">
            <i class="<?= htmlspecialchars($s['icone']) ?>"></i>
            <h3><?= htmlspecialchars($s['valeur']) ?></h3>
            <p><?= htmlspecialchars($s['titre']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Équipe -->
    <div class="equipe">
      <h2>Notre équipe</h2>
      <div class="membres">
        <?php foreach ($equipe as $m): ?>
          <div class="membre">
            <img src="../admin_apropos/equipe/uploads/<?= htmlspecialchars($m['photo']) ?>" alt="<?= htmlspecialchars($m['nom']) ?>">
            <h4><?= htmlspecialchars($m['nom']) ?></h4>
            <p><strong><?= htmlspecialchars($m['poste']) ?></strong></p>
            <p><?= nl2br(htmlspecialchars($m['bio'])) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>

<!-- Script Accordéon -->
<script>
document.querySelectorAll('.accordion-header').forEach(header => {
  header.addEventListener('click', () => {
    const item = header.parentElement;
    item.classList.toggle('active');
    document.querySelectorAll('.accordion-item').forEach(other => {
      if (other !== item) other.classList.remove('active');
    });
  });
});
</script>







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
