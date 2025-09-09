<?php
require_once 'db.php';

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
  <link rel="stylesheet" href="../assets/css/styles.css">
  <link rel="stylesheet" href="../assets/css/style_header.css">
  <link rel="stylesheet" href="../assets/css/style_service.css">
  <link rel="stylesheet" href="../assets/css/style_partenaire.css">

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
              <li><a class="dropdown-item" href="../mes_formation/mes_formation.php">Mes Formations</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Déconnexion</a></li>
            </ul>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>


<!-- Section Header avec Carrousel d'images -->
<div id="headerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
  <div class="carousel-inner" id="carousel-images">
    <?php
      $isFirst = true;
      foreach ($images as $image):
        $activeClass = $isFirst ? 'active' : '';
    ?>
      <div class="carousel-item <?= $activeClass ?>">
        <img src="<?= $image['image_url'] ?>" class="d-block w-100" alt="">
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
<iframe src="../pdf_essai/pdf.php" style="border: none; width: 100%; height: 200px;" loading="lazy"></iframe>

<!-- Section des services -->
<section class="services-section" id="services-section">
    <div class="container">
        <h2>Nos solutions pour un réseau performant</h2>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
                <article class="service-card">
                    <div class="service-icon">
                        <img 
                            src="../service_ejms/uploads/<?= htmlspecialchars($service['icone']) ?>" 
                            alt="<?= htmlspecialchars($service['titre']) ?>" 
                            loading="lazy"
                        >
                    </div>
                    <h3><?= htmlspecialchars($service['titre']) ?></h3>
                    <p><?= mb_substr(htmlspecialchars($service['description']), 0, 100) ?>...</p>
                    <a href="../service_detail/service_details.php?id=<?= $service['id'] ?>&from=nav"
                       class="btn"
                       aria-label="En savoir plus sur <?= htmlspecialchars($service['titre']) ?>">
                        Voir plus
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- nos realisations -->

<!-- Section des réalisations -->
<section class="services-section" id="realisations-section">
    <div class="container">
        <h2>Nos réalisations assurent connectivité et performance</h2>
        <div class="services-grid">
            <?php foreach ($realisations as $realisation): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <img src="../nos_realisation/<?= htmlspecialchars($realisation['icone']) ?>" alt="<?= htmlspecialchars($realisation['titre']) ?>">
                    </div>
                    <h3><?= htmlspecialchars($realisation['titre']) ?></h3>
                    <p><?= mb_substr(htmlspecialchars($realisation['description']), 0, 100) ?>...</p>
                    <a href="../realisation_detail/realisation_details.php?id=<?= $realisation['id'] ?>&from=nav" 
                       class="btn"
                       aria-label="Voir la réalisation <?= htmlspecialchars($realisation['titre']) ?>">
                        Voir plus
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Section des statistiques -->
<section class="services-section" style="padding: 60px 20px; background-color: #fdfdfd;">
    <div class="container" style="max-width: 1200px; margin: 0 auto;">
        <h2 style="text-align: center; font-size: 3rem; margin-bottom: 40px; color: #2e8b57;">Nos statistiques</h2>

        <div class="services-grid" style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        ">
            <?php foreach ($statistiques as $stat): ?>
                <div class="service-card" style="
                    background-color: #fff;
                    border-radius: 12px;
                    padding: 25px;
                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
                    text-align: center;
                    transition: transform 0.3s;
                " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <h3 style="font-size: 2.5rem; color: #FF6600; margin-bottom: 10px;">
                        <?= htmlspecialchars($stat['chiffre']) ?>
                    </h3>
                    <p style="font-weight: bold; font-size: 1.2rem; color: #2e8b57; margin-bottom: 8px;">
                        <?= htmlspecialchars($stat['titre']) ?>
                    </p>
                    <p style="color: #555; font-size: 0.95rem;">
                        <?= htmlspecialchars($stat['message']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>



<!-- Nos partenaires -->
<section class="partenaires-section" style="padding: 40px 20px; background-color: #f9f9f9; overflow: hidden;">
    <h2 style="text-align: center; font-size: 3em; margin-bottom: 10px;">Nos partenaires de confiance</h2>
    <p class="partenaire-desc" style="text-align: center; font-size: 1em; margin-bottom: 30px;">
        Nous collaborons avec des entreprises reconnues pour garantir des solutions fiables et performantes.
    </p>

    <div class="partenaires-slider" style="overflow: hidden; position: relative;">
        <div class="slider-track" style="
            display: flex;
            width: max-content;
            animation: defilement 30s linear infinite;
            gap: 60px;
        ">
            <?php
            // On double les logos pour un effet de boucle fluide
            for ($i = 0; $i < 2; $i++):
                foreach ($partenaires as $p): ?>
                    <div class="partenaire-logo" style="
                        flex: 0 0 auto;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        height: 100px;
                        min-width: 150px;
                        padding: 10px;
                        background-color: #fff;
                        border-radius: 8px;
                        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                        transition: transform 0.3s;
                    ">
                        <img src="../partenaire_ejms/partenaires/<?= htmlspecialchars($p['logo']) ?>"
                             alt="<?= htmlspecialchars($p['nom']) ?>"
                             style="max-height: 80px; max-width: 120px;">
                    </div>
                <?php endforeach;
            endfor;
            ?>
        </div>
    </div>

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

<!-- notre actualité-->
<!-- Section des actualités --> 
<section class="services-section" id="actualites-section">
    <div class="container">
        <h2>Notre Actualité</h2>
        <div class="services-grid">
            <?php foreach ($actualites as $actu): ?>
                <div class="service-card">
                    <div class="service-icon">
                        <img src="../actualite_ejms/actualites/<?= htmlspecialchars($actu['image']) ?>" alt="<?= htmlspecialchars($actu['titre']) ?>">
                    </div>
                    <h3><?= htmlspecialchars($actu['categorie']) ?></h3>
                    <small><?= date('d F Y', strtotime($actu['date_publication'])) ?></small>
                    <p><?= substr(htmlspecialchars($actu['contenu']), 0, 100) ?>...</p>
                    <a href="../actualite_detail/actualite_details.php?id=<?= $actu['id'] ?>&from=../includes/nav.php" class="btn">Lire plus</a>
                </div>
            <?php endforeach; ?>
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


<!-- Loader -->
<div class="loader" id="loader">
  <div class="spinner">
    <img src="../IMG/logoejms.png" alt="Logo EJMS" class="logo-loader">
  </div>
</div>

<!-- Script -->
<script>
  window.addEventListener("load", () => {
    document.getElementById("loader").classList.add("hidden");
  });
</script>





<link rel="stylesheet" href="../header_footer/style.css">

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




</body>
</html>
