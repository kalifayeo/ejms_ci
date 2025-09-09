<?php
// Connexion à la base de données
require_once 'includes/db.php';

// Vérifier si la colonne 'titre' existe dans la table 'menus'
// Sinon, remplacer par le nom exact de la colonne (par exemple : 'nom' ou 'libelle')
$menus = [];
try {
  $sql = "SELECT id, titre FROM menus WHERE actif = 1 ORDER BY ordre";
  $stmt = $pdo->query($sql);
  $menus = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  // En cas d'erreur (ex: colonne inexistante), afficher un message
  $menus = [];
  error_log("Erreur SQL : " . $e->getMessage());
}

// Si une requête AJAX est faite pour charger dynamiquement le contenu
if (isset($_GET['content'])) {
  if ($_GET['content'] === 'home') {
    ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-xl font-semibold mb-2">Pages du site</h3>
        <p class="text-gray-600 mb-4">Ajouter ou modifier les pages : Accueil, À propos, etc.</p>
        <a href="#" onclick="loadContent('pages')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Gérer les pages</a>
      </div>
      <!-- Tu peux ajouter ici d'autres blocs -->
    </div>
    <?php
    exit;
  }

  // Autres contenus dynamiques...
  exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Administrateur - EJMS_CI</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="flex">
    <!-- Barre latérale -->
    <aside class="w-64 bg-blue-900 text-white min-h-screen p-6">
      <h1 class="text-2xl font-bold mb-8">EJMS_CI Admin</h1>
      <nav class="space-y-4">
        <a href="#" onclick="loadContent('home')" class="block hover:text-yellow-400">🏠 Accueil</a>

        <!-- Menu déroulant dynamique -->
        <div class="group relative">
          <button class="block w-full text-left hover:text-yellow-400 focus:outline-none">
            📝 Gérer les pages ▼
          </button>
          <div class="hidden group-hover:block absolute z-10 bg-white text-black rounded shadow-md mt-2 ml-4 w-56">
            <?php foreach ($menus as $menu): ?>
              <a href="#" onclick="loadContent('page&id=<?= $menu['id'] ?>')" class="block px-4 py-2 hover:bg-blue-100 border-b"><?= htmlspecialchars($menu['titre']) ?></a>
            <?php endforeach; ?>
          </div>
        </div>

        <a href="#" onclick="loadContent('lieux')" class="block hover:text-yellow-400">📍 Gérer les lieux</a>
        <a href="#" onclick="loadContent('stats')" class="block hover:text-yellow-400">📊 Statistiques</a>
        <a href="#" onclick="loadContent('parametres')" class="block hover:text-yellow-400">⚙️ Paramètres</a>
      </nav>
    </aside>

    <!-- Contenu principal -->
    <main class="flex-1 p-8">
      <h2 class="text-3xl font-semibold mb-6">Bienvenue, Administrateur</h2>
      <div id="dashboard-content" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow p-6">
          <h3 class="text-xl font-semibold mb-2">Pages du site</h3>
          <p class="text-gray-600 mb-4">Ajouter ou modifier les pages : Accueil, À propos, etc.</p>
          <a href="#" onclick="loadContent('pages')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Gérer les pages</a>
        </div>
        <!-- autres blocs ici -->
      </div>
    </main>
  </div>

  <!-- Script AJAX -->
  <script>
    function loadContent(page) {
      const container = document.getElementById("dashboard-content");
      container.innerHTML = '<div class="text-center text-gray-500">Chargement...</div>';

      fetch(`dashboard.php?content=${page}`)
        .then(response => {
          if (!response.ok) throw new Error("Erreur lors du chargement");
          return response.text();
        })
        .then(data => {
          container.innerHTML = data;
        })
        .catch(error => {
          container.innerHTML = '<div class="text-red-500">Erreur : ' + error.message + '</div>';
        });
    }
  </script>
</body>
</html>
