<?php
session_start();

// Connexion à la base de données
$host = 'localhost';
$dbname = 'ejms_ci';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Récupérer l'URL du logo
$query = "SELECT logo_url FROM parametres WHERE id = 1";
$stmt = $pdo->query($query);
$logoUrl = $stmt->fetch(PDO::FETCH_ASSOC)['logo_url'] ?? '';

// Récupérer les menus actifs
$menusQuery = "SELECT * FROM menus WHERE actif = 1 ORDER BY ordre";
$menusStmt = $pdo->query($menusQuery);
$menus = $menusStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Feuilles de style externes -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/styles.css">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-custom">
  <div class="container d-flex justify-content-between align-items-center">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center gap-2 animated-logo" href="#">
      <img src="../EJMS/<?= htmlspecialchars($logoUrl) ?>" alt="Logo" style="height: 80px; margin-right: 10px;">
      <span class="brand-name">EJMS CI</span>
    </a>

    <!-- Bouton responsive -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarEJMS">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Liens du menu -->
    <div class="collapse navbar-collapse animated-menu" id="navbarEJMS">
      <ul class="navbar-nav ms-auto">
        <?php foreach ($menus as $menu): ?>
          <?php
            // Récupération des sous-menus
            $sousMenusStmt = $pdo->prepare("SELECT * FROM sous_menus WHERE menu_id = ? AND actif = 1 ORDER BY ordre");
            $sousMenusStmt->execute([$menu['id']]);
            $sousMenus = $sousMenusStmt->fetchAll(PDO::FETCH_ASSOC);
          ?>
          <?php if (count($sousMenus) > 0): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown<?= $menu['id'] ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <?= htmlspecialchars($menu['nom']) ?> <i class="fas fa-chevron-down ms-2"></i>
              </a>
              <ul class="dropdown-menu animated-dropdown" aria-labelledby="navbarDropdown<?= $menu['id'] ?>">
                <?php foreach ($sousMenus as $sous): ?>
                  <li>
                    <a class="dropdown-item" href="<?= $sous['lien'] ?>">
                      <i class="fas fa-plus me-2"></i><?= htmlspecialchars($sous['nom']) ?>
                    </a>
                  </li>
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

      <!-- Zone utilisateur -->
      <div class="ms-lg-3 mt-3 mt-lg-0 mx-auto">
        <?php if (!isset($_SESSION['user'])): ?>
          <a href="inscription&connexion/connexion.php" class="btn btn-login d-block mx-auto">SE CONNECTER</a>
        <?php else: ?>
          <?php
            $userId = $_SESSION['user']['id'] ?? null;
            $initiales = '';

            if ($userId) {
              $stmt = $pdo->prepare("SELECT nom, prenom FROM inscription WHERE id = ?");
              $stmt->execute([$userId]);
              $user = $stmt->fetch(PDO::FETCH_ASSOC);

              if (!empty($user['prenom'])) $initiales .= strtoupper(substr($user['prenom'], 0, 1));
              if (!empty($user['nom'])) $initiales .= strtoupper(substr($user['nom'], 0, 1));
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
            </ul>
          </div>
          <script>
            function confirmLogout() {
              return confirm("Voulez-vous vraiment vous déconnecter ?");
            }
          </script>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- Script pour cacher/afficher la navbar en fonction du scroll -->
<script>
  let lastScrollTop = 0;
  const navbar = document.querySelector('.navbar');

  window.addEventListener('scroll', () => {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop > lastScrollTop) {
      navbar.style.transform = 'translateY(-100%)';
      navbar.style.transition = 'transform 0.3s ease';
    } else {
      navbar.style.transform = 'translateY(0)';
      navbar.style.transition = 'transform 0.3s ease';
    }
    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
  });
</script>
