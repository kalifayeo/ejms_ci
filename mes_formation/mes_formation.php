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



// Vérifie que l'utilisateur est connecté
if (!isset($_SESSION['user']['email'])) {
    header("Location: ../inscription&connexion/connexion.php");
    exit();
}

$user_email = $_SESSION['user']['email'];

// Requête pour récupérer les inscriptions de l'utilisateur
$stmt = $pdo->prepare("
    SELECT i.*, f.titre AS formation_titre, f.date_validite, f.description, f.niveau, f.duree
    FROM inscriptions i
    JOIN catalogue_formations f ON i.formation_id = f.id
    WHERE i.email = :email
    ORDER BY i.date_inscription DESC
");
$stmt->execute(['email' => $user_email]);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);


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
    <title>Mes Formations</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Feuilles de style externes -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../header_footer/style.css">
  <link rel="stylesheet" href="formation.css">


  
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
              <li><a class="dropdown-item" href="#">Formations</a></li>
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
  /* === Section avec fond global === */
/* === Section avec fond flou + image === */
#formation-section {
  position: relative;
  padding: 60px 20px;
  color: #333;
  z-index: 1;
  overflow: hidden;
}

#formation-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image: url('../EJMS/ph.jpg'); /* 🔁 votre image de fond */
  background-size: cover;
  background-position: center;
  filter: blur(8px) brightness(0.5);
  z-index: -1;
  transform: scale(1.05); /* légèrement agrandie pour couvrir après le blur */
}


/* === Intro (avec image bandeau) === */
.formation-intro {
  text-align: center;
  margin-bottom: 40px;
}

.formation-banner {
  max-width: 100%;
  height: auto;
  border-radius: 12px;
  box-shadow: 0 6px 14px rgba(0, 0, 0, 0.3);
  margin-bottom: 20px;
}

.formation-message {
  font-size: 1.2rem;
  background-color: rgba(255, 255, 255, 0.85);
  padding: 15px 20px;
  border-radius: 8px;
  max-width: 800px;
  margin: 0 auto;
}

/* === Titre principal === */
.formation-heading {
  text-align: center;
  font-size: 2.5rem;
  color: #2e7d32;
  margin-bottom: 30px;
  text-transform: uppercase;
}

/* === Message aucune formation === */
.no-formation {
  text-align: center;
  background-color: #fff3cd;
  color: #856404;
  padding: 15px;
  border-radius: 8px;
  margin: 20px auto;
  max-width: 800px;
}

/* === Carte de formation === */
.formation-card {
  background-color: #ffffff;
  padding: 25px;
  border-radius: 12px;
  margin: 20px auto;
  box-shadow: 0 6px 14px rgba(0, 0, 0, 0.1);
  max-width: 900px;
  border-left: 6px solid #4CAF50;
}

.formation-card-title {
  font-size: 1.6rem;
  font-weight: bold;
  color: #2e7d32;
  margin-bottom: 15px;
  border-bottom: 2px solid #4CAF50;
  padding-bottom: 5px;
}

.formation-card-details p {
  margin: 8px 0;
  font-size: 1rem;
}

/* === Statut actif/inactif === */
.formation-active {
  color: #388E3C;
  font-weight: bold;
  background-color: #e8f5e9;
  padding: 10px;
  border-radius: 6px;
  margin-top: 15px;
}

.formation-inactive {
  color: #D32F2F;
  font-weight: bold;
  background-color: #ffebee;
  padding: 10px;
  border-radius: 6px;
  margin-top: 15px;
}

/* === Lien vers les détails === */
.formation-link {
  display: inline-block;
  margin-top: 10px;
  background-color: #4CAF50;
  color: white;
  padding: 10px 16px;
  text-decoration: none;
  border-radius: 6px;
  transition: background 0.3s ease;
}

.formation-link:hover {
  background-color: #388E3C;
}

/* === Responsive === */
@media screen and (max-width: 768px) {
  .formation-heading {
    font-size: 1.8rem;
  }
  .formation-message {
    font-size: 1rem;
    padding: 12px;
  }
  .formation-card {
    padding: 20px;
  }
}

</style>




<div id="formation-section">
  <!-- === Bandeau d’introduction === -->
  <div class="formation-intro">
    <img src="../IMG/acc2.jpg" alt="Illustration de formations" class="formation-banner">
    <p class="formation-message">
      Découvrez les formations auxquelles vous êtes inscrit et suivez votre progression avec sérénité !
    </p>
  </div>

  <!-- === Titre principal === -->
  <h1 class="formation-heading">Mes Formations</h1>

  <!-- === Aucune formation === -->
  <?php if (count($inscriptions) === 0): ?>
    <p class="no-formation">Aucune formation inscrite pour le moment.</p>

  <!-- === Liste des formations inscrites === -->
  <?php else: ?>
    <?php foreach ($inscriptions as $inscription): 
      $current_date = new DateTime();
      $valid_until = new DateTime($inscription['date_validite']);
      $is_active = $current_date <= $valid_until;
    ?>
      <div class="formation-card">
        <div class="formation-card-title"><?= htmlspecialchars($inscription['formation_titre']) ?></div>
        <div class="formation-card-details">
          <p><strong>Date d'inscription :</strong> <?= htmlspecialchars($inscription['date_inscription']) ?></p>
          <p><strong>Niveau d'étude :</strong> <?= htmlspecialchars($inscription['niveau_etude']) ?></p>
          <p><strong>Profession :</strong> <?= htmlspecialchars($inscription['profession']) ?></p>

          <?php if (!empty($inscription['commentaire'])): ?>
            <p><strong>Commentaire :</strong> <?= nl2br(htmlspecialchars($inscription['commentaire'])) ?></p>
          <?php endif; ?>

          <p><strong>Valide jusqu'au :</strong> <?= htmlspecialchars($inscription['date_validite']) ?></p>

          <?php if ($is_active): ?>
            <p class="formation-active">Cette formation est toujours active.</p>
            <a href="formation_details.php?id=<?= $inscription['formation_id'] ?>" class="formation-link">📘 Voir les détails de la formation</a>
          <?php else: ?>
            <p class="formation-inactive">Cette formation n'est plus valide.</p>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>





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
