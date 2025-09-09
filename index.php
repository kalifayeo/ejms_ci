<?php
require_once 'includes/db.php';

if (!isset($_SESSION)) session_start();

// Récupérer l'URL du logo depuis la base de données
$query = "SELECT logo_url FROM parametres WHERE id = 1";
$stmt = $pdo->query($query);
$logoUrl = $stmt->fetch(PDO::FETCH_ASSOC)['logo_url'] ?? ''; // Ajout d'un fallback si le logo n'est pas trouvé

// Récupérer les menus depuis la base de données
$menusQuery = "SELECT * FROM menus WHERE actif = 1 ORDER BY ordre";
$menusStmt = $pdo->query($menusQuery);
$menus = $menusStmt->fetchAll(PDO::FETCH_ASSOC);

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

// Récupérer les services depuis la base de données
$stmt = $pdo->query("SELECT * FROM services ORDER BY date_ajout DESC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les réalisations depuis la base de données
$realisations = [];
$query = $pdo->query("SELECT * FROM nos_realisation ORDER BY date_creation DESC");
if ($query) {
    $realisations = $query->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer les statistiques depuis la base de données
$statistiques = [];
try {
    $stmt = $pdo->query("SELECT * FROM nos_statistiques");
    $statistiques = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

// Récupérer les partenaires depuis la base de données
$partenaires = [];
try {
    $stmt = $pdo->query("SELECT * FROM partenaires ORDER BY date_ajout DESC");
    $partenaires = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

// Récupérer les actualités depuis la base de données
$stmt = $pdo->query("SELECT * FROM actualites ORDER BY date_publication DESC LIMIT 6");
$actualites = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil - EJMS CI</title>

  <!-- Feuilles de style externes -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/styles.css">
  <link rel="stylesheet" href="assets/css/style_header.css">
  <link rel="stylesheet" href="assets/css/style_service.css">
  <link rel="stylesheet" href="assets/css/style_partenaire.css">

<!-- Style -->
<style>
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
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: linear-gradient(to right, #f39c12, #27ae60);
  display: flex;
  align-items: center;
  justify-content: center;
  animation: spin 1s linear infinite;
  box-shadow: 0 0 20px rgba(0,0,0,0.1);
  padding: 10px;
}

.logo-loader {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  object-fit: cover;
  background: white;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}



body {
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
      transition: background-color 0.3s ease;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
      transition: background-color 0.6s ease;
    }


</style>

</head>

<body>
<!-- Navbar de navigation principale -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-custom">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand d-flex align-items-center gap-2 animated-logo" href="#">
      <img src="EJMS/<?= htmlspecialchars($logoUrl) ?>" alt="Logo" style="height: 80px; margin-right: 10px;">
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
          <a href="inscription&connexion/connexion.php" class="btn btn-login d-block mx-auto">SE CONNECTER</a>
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
              <li><a class="dropdown-item" href="mon_profil/mon_profil.php">Mon compte</a></li>
              <li><a class="dropdown-item" href="mes_formation.php">Mes Formations</a></li>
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


<!-- Section Header avec Carrousel d'images -->
<div id="headerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner" id="carousel-images">
    <?php
      $isFirst = true;
      foreach ($images as $image):
        $activeClass = $isFirst ? 'active' : '';
    ?>
      <div class="carousel-item <?= $activeClass ?>">
        <img src="EJMS/<?= $image['image_url'] ?>" class="d-block w-100" alt="">
      </div>
    <?php
        $isFirst = false;
      endforeach;
    ?>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Précédent</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Suivant</span>
  </button>
</div>


    <iframe src="gestion_admin/pdf_essai/pdf.php" loading="lazy" title="Document EJMS"></iframe>
  <!-- services -->




  <style>


/* ============ SECTION SERVICES ============ */
/* ============ SECTION SERVICES ============ */
/* ============ SECTION SERVICES GLOBALE ============ */
.services-section {
  position: relative;
  padding: 60px 20px;
  color: #fff;
  background-image: url('EJMS/index.jpg'); /* 🔄 Image de fond */
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  overflow: hidden;
  z-index: 0;
}

.services-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.55);
  z-index: 0;
}

.services-section > * {
  position: relative;
  z-index: 1;
}

/* Titre principal */
.services-section h2 {
  text-align: center;
  font-size: 2.4rem;
  margin-bottom: 20px;
  color: #fff;
  animation: fadeInDown 0.8s ease-out;
}

/* Texte d'intro */
.services-section .intro,
.services-section p.intro {
  text-align: center;
  color: #eee;
  max-width: 700px;
  margin: 0 auto 40px;
  font-size: 1.1rem;
  line-height: 1.6;
  animation: fadeIn 1.2s ease-out;
}

/* Message s'il n'y a pas de services */
.services-section .no-service {
  text-align: center;
  margin-top: 40px;
  padding: 20px;
  background-color: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 12px;
  max-width: 700px;
  margin-left: auto;
  margin-right: auto;
  color: #f2f2f2;
  font-size: 1.1rem;
}

/* Grille des cartes */
.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 30px;
  animation: fadeInUp 1.3s ease-out;
}

/* Carte service (bloc) */
.service-card {
  background-color: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.15);
  border-radius: 18px;
  padding: 25px;
  text-align: center;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
  backdrop-filter: blur(6px);
  transition: none; /* Transition instantanée */
  transform: translateY(0);
}

.service-card:hover {
  transform: translateY(-10px) scale(1.02);
  background-color: rgba(255, 255, 255, 0.08);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
}

/* Texte en blanc au survol */
.service-card:hover h3,
.service-card:hover p,
.service-card:hover .btn {
  color: #fff !important;
}

/* Icone / image */
.service-icon img {
  display: inline-block;
  max-width: 100%;
  height: auto;
  margin-bottom: 20px;
  object-fit: contain;
  transition: none; /* Transition instantanée */
}

.service-card:hover .service-icon img {
  transform: scale(1.05);
}

/* Titre du service */
.service-card h3 {
  font-size: 1.4rem;
  color: #fff;
  margin-bottom: 12px;
}

/* Description du service */
.service-card p {
  font-size: 1rem;
  color: #e0e0e0;
  line-height: 1.6;
  margin-bottom: 20px;
}

/* Bouton Voir plus */
.service-card .btn {
  display: inline-block;
  background-color: #00c292;
  color: #fff;
  padding: 10px 22px;
  border-radius: 10px;
  font-weight: 500;
  text-decoration: none;
  transition: none; /* Transition instantanée */
}

.service-card .btn:hover {
  background-color: #009e75;
  transform: scale(1.05);
}

/* Texte intro en blanc pour la section réalisations */
.intro-blanche {
  text-align: center;
  color: #fff;
  font-size: 1.1rem;
  max-width: 700px;
  margin: 10px auto 40px;
  line-height: 1.6;
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}



  </style>
<section class="services-section" id="services-section">
  <div class="container">
    <h2>Nos solutions pour un réseau performant</h2>

    <!-- Message introductif -->
    <p class="intro">
      Explorez nos services spécialement conçus pour optimiser la performance, la sécurité et la fiabilité de votre réseau.
    </p>

    <?php if (empty($services)): ?>
      <div class="no-service">
        <p>
          😕 Aucun service n’est encore disponible.<br>
          Revenez plus tard pour découvrir nos solutions professionnelles.
        </p>
      </div>
    <?php else: ?>
      <div class="services-grid">
        <?php foreach ($services as $service): ?>
          <article class="service-card">
            <div class="service-icon">
              <img 
                src="gestion_admin/service_ejms/uploads/<?= htmlspecialchars($service['icone']) ?>" 
                alt="<?= htmlspecialchars($service['titre']) ?>" 
                loading="lazy"
              >
            </div>
            <h3><?= htmlspecialchars($service['titre']) ?></h3>
            <p><?= mb_substr(htmlspecialchars($service['description']), 0, 100) ?>...</p>
            <a href="service_detail/service_details.php?id=<?= $service['id'] ?>&from=index" class="btn">
              Voir plus
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Section des réalisations -->
<section class="services-section" id="realisations-section">
    <div class="container">
        <h2>Nos réalisations assurent connectivité et performance</h2>

        <!-- ✅ Texte introductif ajouté -->
        <p class="intro-blanche">
            Parcourez quelques-uns de nos projets réalisés avec succès, témoins de notre expertise en réseau et infrastructure IT.
        </p>

        <?php if (empty($realisations)): ?>
            <div style="text-align: center; margin-top: 40px; padding: 20px; background-color: #f8f9fa; border: 1px solid #ddd; border-radius: 10px;">
                <p style="font-size: 1.2rem; color: #555;">
                    😕 Aucune réalisation n’a encore été ajoutée.<br>
                    Revenez bientôt pour découvrir nos projets impressionnants !
                </p>
            </div>
        <?php else: ?>
            <div class="services-grid">
                <?php foreach ($realisations as $realisation): ?>
                    <div class="service-card">
                        <div class="service-icon">
                            <img src="gestion_admin/<?= htmlspecialchars($realisation['icone']) ?>" alt="<?= htmlspecialchars($realisation['titre']) ?>">
                        </div>
                        <h3><?= htmlspecialchars($realisation['titre']) ?></h3>
                        <p><?= mb_substr(htmlspecialchars($realisation['description']), 0, 100) ?>...</p>
                        <a href="realisation_detail/realisation_details.php?id=<?= $realisation['id'] ?>&from=index" 
                           class="btn"
                           aria-label="Voir la réalisation <?= htmlspecialchars($realisation['titre']) ?>">
                            Voir plus
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<!-- Section des statistiques --> 
<section class="services-section" style="padding: 60px 20px; background-color: #fdfdfd;">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
        <!-- ✅ Titre en blanc -->
        <h2 style="text-align: center; font-size: 3rem; margin-bottom: 10px; color: #fff;">
            Nos statistiques
        </h2>

        <!-- ✅ Phrase introductive en blanc -->
        <p style="text-align: center; font-size: 1.1rem; color: #fff; max-width: 700px; margin: 0 auto 40px; line-height: 1.5;">
            Découvrez les chiffres clés qui illustrent notre expertise, notre impact, et notre engagement à toujours vous offrir le meilleur.
        </p>

        <style>
            .service-card {
                background-color: #fff;
                border-radius: 12px;
                padding: 25px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
                text-align: center;
                transition: transform 0.3s, color 0.3s;
            }

            .service-card:hover {
                transform: scale(1.05);
            }

            .service-card:hover .message-text {
                color: #000; /* ✅ Message devient noir au survol */
            }
        </style>

        <div class="services-grid" style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        ">
            <?php if (empty($statistiques)): ?>
                <p style="font-size: 1.2rem; color: #fff; text-align: center; grid-column: 1 / -1;">
                    😕 Aucune statistique n’a encore été ajoutée.<br>
                    Revenez bientôt pour découvrir nos chiffres impressionnants !
                </p>
            <?php else: ?>
                <?php foreach ($statistiques as $stat): ?>
                    <div class="service-card">
                        <h3 style="font-size: 2.5rem; color: #FF6600; margin-bottom: 10px;">
                            <?= htmlspecialchars($stat['chiffre']) ?>
                        </h3>
                        <p style="font-weight: bold; font-size: 1.2rem; color: #2e8b57; margin-bottom: 8px;">
                            <?= htmlspecialchars($stat['titre']) ?>
                        </p>
                        <p class="message-text" style="color: #555; font-size: 0.95rem;">
                            <?= htmlspecialchars($stat['message']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- Nos partenaires -->
<section class="partenaires-section" style="
    position: relative;
    padding: 80px 20px;
    background: url('EJMS/partenaire-bg.jpg') center/cover no-repeat;
    overflow: hidden;
">

  <!-- Voile sombre avec flou -->
  <div style="
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    z-index: 0;
  "></div>

  <div style="position: relative; z-index: 1; max-width: 1200px; margin: auto; text-align: center;">
    <h2 style="color: #fff; font-size: 2.8rem; margin-bottom: 20px; font-weight: 700;">
      Nos partenaires de confiance
    </h2>

    <p style="
        color: #ccc;
        font-size: 1.15rem;
        margin-bottom: 50px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.6;
    ">
      Nous collaborons avec des marques reconnues pour vous offrir des solutions fiables et durables.
    </p>

    <div class="slider-container" style="
        overflow: hidden;
        padding: 10px 0;
        position: relative;
    ">
      <div class="slider-track" style="
          display: flex;
          gap: 40px;
          width: max-content;
          animation: defilement 30s linear infinite;
      ">
        <?php
        if (empty($partenaires)):
            echo '<p style="color: white; font-size: 1.2rem;">😕 Aucun partenaire pour l’instant. Revenez bientôt !</p>';
        else:
            for ($i = 0; $i < 2; $i++):
                foreach ($partenaires as $p): ?>
                    <div class="partenaire-card">
                      <img src="gestion_admin/partenaire_ejms/partenaires/<?= htmlspecialchars($p['logo']) ?>"
                           alt="<?= htmlspecialchars($p['nom']) ?>">
                    </div>
                <?php endforeach;
            endfor;
        endif;
        ?>
      </div>
    </div>
  </div>
</section>

<!-- CSS intégré -->
<style>
  @keyframes defilement {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }

  .partenaire-card {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 160px;
    height: 100px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    transition: transform 0.4s ease, background 0.4s;
    backdrop-filter: blur(5px);
  }

  .partenaire-card:hover {
    transform: scale(1.08);
    background: rgba(255, 255, 255, 0.25);
  }

  .partenaire-card img {
    max-width: 100px;
    max-height: 60px;
    object-fit: contain;
    filter: brightness(1.1);
  }

  @media (max-width: 768px) {
    .partenaire-card {
      width: 120px;
      height: 80px;
    }

    .partenaire-card img {
      max-width: 80px;
    }

    .partenaires-section h2 {
      font-size: 2rem;
    }

    .partenaires-section p {
      font-size: 1rem;
    }
  }
</style>

    <!-- Animation CSS -->
    <style>
        @keyframes defilement {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .partenaire-logo:hover {
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .slider-track {
                gap: 30px !important;
                animation-duration: 50s !important;
            }
        }
    </style>
</section>

<!-- Section des actualités -->
<section class="services-section" id="actualites-section" style="padding: 60px 20px; position: relative; background-image: url('EJMS/actualite-bg.jpg'); background-size: cover; background-position: center;">
  <style>
    .actualites-container {
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .services-section::before {
      content: "";
      position: absolute;
      inset: 0;
      background-color: rgba(0, 0, 0, 0.5); /* Voile sombre */
      z-index: 0;
    }

    .actualites-title {
      text-align: center;
      font-size: 2.8em;
      margin-bottom: 10px;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }

    .actualites-description {
      text-align: center;
      font-size: 1.1em;
      margin-bottom: 40px;
      color: #fff;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .service-card {
      background: #f9f9f9;
      border-radius: 12px;
      box-shadow: 0 6px 14px rgba(0, 0, 0, 0.05);
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border-top: 5px solid #f57c00;
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 0.8s ease forwards;
    }

    .service-card:nth-child(1) { animation-delay: 0.1s; }
    .service-card:nth-child(2) { animation-delay: 0.2s; }
    .service-card:nth-child(3) { animation-delay: 0.3s; }
    .service-card:nth-child(4) { animation-delay: 0.4s; }
    .service-card:nth-child(5) { animation-delay: 0.5s; }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .service-icon {
      text-align: center;
      margin-bottom: 15px;
    }

    .service-icon img {
      max-width: 100%;
      max-height: 180px;
      border-radius: 8px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .service-icon img:hover {
      transform: scale(1.03);
    }

    .service-card h3 {
      font-size: 1.3em;
      color: #388e3c;
      margin: 10px 0 5px;
      text-align: center;
    }

    .service-card small {
      color: #888;
      text-align: center;
      display: block;
    }

    .service-card p {
      margin: 15px 0;
      font-size: 0.95em;
      color: #333;
      text-align: center;
    }

    .service-card .btn {
      background-color: #f57c00;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      display: inline-block;
      margin: 0 auto;
      transition: background-color 0.3s ease, transform 0.3s ease;
      text-align: center;
    }

    .service-card .btn:hover {
      background-color: #e65100;
      transform: scale(1.05);
    }

    .no-actualite {
      grid-column: 1 / -1;
      text-align: center;
      font-size: 1.2em;
      color: #fff;
    }

    @media (max-width: 500px) {
      .actualites-title {
        font-size: 2em;
      }

      .actualites-description {
        font-size: 1em;
      }
    }
  </style>

  <div class="actualites-container">
    <h2 class="actualites-title">Notre Actualité</h2>
    <p class="actualites-description">
      Découvrez les dernières nouvelles, événements, et projets que nous menons avec passion et engagement.
    </p>

    <div class="services-grid">
      <?php if (empty($actualites)): ?>
        <p class="no-actualite">
          😕 Aucune actualité n’a encore été publiée.<br>
          Revenez bientôt pour en découvrir !
        </p>
      <?php else: ?>
        <?php foreach ($actualites as $actu): ?>
          <div class="service-card">
            <div class="service-icon">
              <img src="gestion_admin/actualite_ejms/actualites/<?= htmlspecialchars($actu['image']) ?>" 
                   alt="<?= htmlspecialchars($actu['titre']) ?>">
            </div>
            <h3><?= htmlspecialchars($actu['categorie']) ?></h3>
            <small><?= date('d F Y', strtotime($actu['date_publication'])) ?></small>
            <p><?= substr(htmlspecialchars($actu['contenu']), 0, 100) ?>...</p>
            <a href="actualite_detail/actualite_details.php?id=<?= $actu['id'] ?>&from=../index.php" class="btn">Lire plus</a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>


<!-- Script : Activation du menu mobile et des dropdowns -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const navbarToggler = document.querySelector(".navbar-toggler");
    const navbarNav = document.querySelector(".navbar-nav");

    // Toggle du menu principal (hamburger)
    if (navbarToggler && navbarNav) {
      navbarToggler.addEventListener("click", function () {
        navbarNav.classList.toggle("show");
      });
    }

    // Activation des dropdowns (surtout en mobile)
    const dropdowns = document.querySelectorAll(".dropdown");

    dropdowns.forEach(dropdown => {
      const toggleLink = dropdown.querySelector(".nav-link");

      toggleLink.addEventListener("click", function (e) {
        // Permet d'éviter de suivre le lien
        e.preventDefault();

        // Fermer les autres dropdowns s’ils sont ouverts
        dropdowns.forEach(d => {
          if (d !== dropdown) {
            d.classList.remove("active");
            const menu = d.querySelector(".dropdown-menu");
            if (menu) menu.classList.remove("show");
          }
        });

        // Toggle le dropdown actuel
        const dropdownMenu = dropdown.querySelector(".dropdown-menu");
        if (dropdownMenu) {
          dropdown.classList.toggle("active");
          dropdownMenu.classList.toggle("show");
        }
      });
    });
  });
</script>

  <!-- Script : Animation à l'apparition des services -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const cards = document.querySelectorAll('.service-card');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                    entry.target.style.animation = `fadeUp 0.8s ease-out forwards`;
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });

        cards.forEach((card, index) => {
            card.style.transitionDelay = `${index * 0.2}s`;
            observer.observe(card);
        });
    });
</script>





<link rel="stylesheet" href="header_footer/style.css">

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
    <img src="tableau_bord/<?= $company['logo_url'] ?>" class="img-fluid mb-2" alt="Logo" style="max-width: 150px; height: auto;" />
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





<!-- Bouton Scroll -->
<div id="scrollButton">
  <span id="scrollIcon">⬇️</span>
</div>

<style>
  #scrollButton {
    position: fixed;
    bottom: 20px; /* un peu plus bas */
    right: 20px;
    background: linear-gradient(135deg, #FF7F00, #4CAF50);
    color: white;
    padding: 10px; /* réduit la taille du cercle */
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 6px 12px rgba(0,0,0,0.25);
    transition: background 0.3s, transform 0.3s;
    animation: pulse 2s infinite;
    z-index: 1000;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  #scrollButton:hover {
    transform: scale(1.15);
    background: linear-gradient(135deg, #FFA500, #45a049);
  }

  #scrollIcon {
    font-size: 20px; /* réduit aussi l'icône */
  }

  @keyframes pulse {
    0% {
      box-shadow: 0 0 0 0 rgba(255, 127, 0, 0.7);
    }
    70% {
      box-shadow: 0 0 0 8px rgba(255, 127, 0, 0);
    }
    100% {
      box-shadow: 0 0 0 0 rgba(255, 127, 0, 0);
    }
  }
</style>

<script>
  const scrollButton = document.getElementById('scrollButton');
  const scrollIcon = document.getElementById('scrollIcon');

  let goingDown = true;

  scrollButton.addEventListener('click', () => {
    if (goingDown) {
      window.scrollTo({
        top: document.body.scrollHeight,
        behavior: 'smooth'
      });
    } else {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }
    goingDown = !goingDown;
    scrollIcon.textContent = goingDown ? '⬇️' : '⬆️';
  });
</script>









  <!-- Popper.js + Bootstrap 5.3.2 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MRCZgzUn2m6aMLZIjU2iL5VPzEjXwBeV9+i6nKXnKp6r6kIigRFa+JWv0CW1zA2d" crossorigin="anonymous"></script>

</body>
</html>
