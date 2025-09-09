<?php
// admin.php

// Sécurité : Nettoyage de la variable 'page'
$page = htmlspecialchars($_GET['page'] ?? 'dashboard');

// Définition des pages
$pages = [
    'dashboard' => null,
    'menus' => 'admin_page/admin_menus.php',
    'services' => 'service_ejms/services_list.php',
    'actualites' => 'actualite_ejms/admin_liste_actualite.php',
    'a_propos' => 'admin_apropos/apropos/admin_liste_apropos.php',
    'activite' => 'admin_apropos/activite/lister_activite.php',
    'equipe' => 'admin_apropos/equipe/liste_equipe.php',
    'fondateur' => 'admin_apropos/mot_fondateur/admin_liste_fondateur.php',
    'stats' => 'admin_apropos/stats/liste_stats.php',
    'sous_menus' => 'sous_menus/sous_menus.php',
    'pdf_essai' => 'pdf_essai/liste_slogan.php',
    'logo_img' => 'logo_img/logo_img.php',
    'nos_realisation' => 'nos_realisation/admin_liste_realisation.php',
    'header_img' => 'header_img/header_img.php',
    'brochure' => 'admin&photo&video&b/ajouter_brochure.php',
    'photo' => 'admin&photo&video&b/ajouter_photo.php',
    'video' => 'admin&photo&video&b/ajouter_video.php',
    'formation' => 'admin_formation/admin_ajout_formation.php',
    'session' => 'admin_formation/admin_ajout_session.php',
    'inscriptions' => 'admin_formation/admin_liste_inscriptions.php',
    'lien_logo' => 'tableau_bord/lien_logo.php',
    'contact_footer' => 'tableau_bord/contact_footer.php',
    'liste_langue' => 'tableau_bord/liste_langue.php',
    'liste_legal' => 'tableau_bord/liste_legal.php',
    'liste_lien' => 'tableau_bord/liste_lien.php',
    'liste_reseaux' => 'tableau_bord/liste_reseaux.php',
    'partenaire_ejms' => 'partenaire_ejms/partenaire_ejms.php',

     'nos_statistique' => 'nos_statistique/admin_statistique.php',


    'parametres' => 'parametres/parametres.php',
];

// Fallback
if (!array_key_exists($page, $pages)) {
    $filepath = $page . '.php';
    if (file_exists($filepath)) {
        $pages[$page] = $filepath;
    } else {
        $page = 'dashboard';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panneau d'administration</title>
    <style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
    color: #333;
    line-height: 1.65;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

.container {
    display: flex;
    min-height: 100vh;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    background: #f9fafb;
}

.sidebar {
    background: linear-gradient(145deg, #192638, #1f2a40);
    color: #fff;
    width: 260px;
    padding: 30px 25px 35px;
    box-shadow:
        4px 0 20px rgba(0, 0, 0, 0.12),
        inset 0 0 8px rgba(255, 255, 255, 0.05);
    transition: background-color 0.35s ease, box-shadow 0.35s ease;
    position: relative;
    display: flex;
    flex-direction: column;
    border-radius: 0 15px 15px 0;
}

.sidebar h2 {
    font-size: 26px;
    margin-bottom: 28px;
    font-weight: 800;
    text-align: center;
    color: #00d1b2;
    letter-spacing: 1.4px;
    user-select: none;
    text-shadow: 0 0 8px #00d1b2aa;
}

.sidebar nav ul {
    list-style: none;
}

.sidebar nav ul li {
    margin-bottom: 16px;
}

.sidebar a {
    color: #d1d9e6;
    text-decoration: none;
    font-size: 17.5px;
    padding: 14px 18px;
    display: block;
    border-radius: 10px;
    transition:
        background-color 0.3s cubic-bezier(0.4, 0, 0.2, 1),
        color 0.3s cubic-bezier(0.4, 0, 0.2, 1),
        box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-weight: 600;
    box-shadow: inset 0 0 0 0 transparent;
    user-select: none;
}

.sidebar a:hover,
.sidebar a:focus {
    background-color: #00d1b2;
    color: #1f2a40;
    box-shadow:
        inset 0 0 14px rgba(0, 209, 178, 0.65),
        0 0 12px rgba(0, 209, 178, 0.4);
    outline: none;
}

details > summary {
    cursor: pointer;
    padding: 14px 18px;
    background-color: #2d3b50;
    border-radius: 10px;
    transition:
        background-color 0.3s ease,
        color 0.3s ease,
        box-shadow 0.3s ease;
    position: relative;
    font-weight: 700;
    color: #a9b4d1;
    user-select: none;
    list-style: none;
    box-shadow: inset 0 0 0 0 transparent;
}

details > summary:hover,
details > summary:focus {
    background-color: #1c2739;
    color: #c2d3f8;
    box-shadow: inset 0 0 8px #00d1b2cc;
    outline: none;
}

details[open] > summary {
    background-color: #00b89c;
    color: #1f2a40;
    font-weight: 800;
    box-shadow:
        inset 0 0 14px rgba(0, 184, 156, 0.8),
        0 0 12px rgba(0, 184, 156, 0.5);
}

details summary::marker {
    content: "";
}

details summary::after {
    content: "▼";
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.85rem;
    color: inherit;
    transition: transform 0.35s ease;
    user-select: none;
    text-shadow: 0 0 2px rgba(0,0,0,0.3);
}

details[open] summary::after {
    transform: translateY(-50%) rotate(180deg);
}

details ul {
    padding-left: 24px;
    margin-top: 14px;
    max-height: 600px; /* évite trop grand si beaucoup d’items */
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: #00d1b2 transparent;
    transition: max-height 0.4s ease;
}

details ul::-webkit-scrollbar {
    width: 7px;
}

details ul::-webkit-scrollbar-thumb {
    background-color: #00d1b2;
    border-radius: 12px;
    box-shadow: inset 0 0 4px #009a83;
}

.main-content {
    flex: 1;
    padding: 40px 50px;
    background-color: #f4f6f8;
    box-shadow: inset 0 0 25px #e0e0e0;
    min-height: 100vh;
    overflow-y: auto;
    border-radius: 0 15px 15px 0;
    color: #2a2a2a;
    font-size: 18px;
    line-height: 1.7;
    user-select: text;
}
.burger {
    display: none;
    background: linear-gradient(135deg, #1f2a40, #2d3b50);
    color: #fff;
    padding: 14px 24px;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
    position: fixed;
    top: 15px;
    left: 15px;
    border-radius: 12px;
    z-index: 1100;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    user-select: none;
    transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
}

.burger:hover {
    background-color: #00d1b2;
    transform: scale(1.05);
    box-shadow: 0 6px 16px rgba(0, 209, 178, 0.4);
}

.close-sidebar {
    display: none;
    background: transparent;
    border: none;
    color: #fff;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
    margin-bottom: 25px;
    text-align: right;
    width: 100%;
    user-select: none;
    transition: color 0.3s ease, transform 0.2s ease;
}

.close-sidebar:hover {
    color: #00d1b2;
    transform: scale(1.1);
}

@media (max-width: 768px) {
    .burger {
        display: block;
    }

    .container {
        flex-direction: column;
    }

    .sidebar {
        position: fixed;
        left: -100%;
        top: 0;
        height: 100%;
        width: 75%;
        max-width: 280px;
        background: #1f2a40;
        z-index: 1000;
        transition: left 0.35s ease-in-out;
        overflow-y: auto;
        padding-top: 80px;
        box-shadow: 5px 0 20px rgba(0, 0, 0, 0.35);
        border-right: 2px solid #00d1b2;
        border-top-right-radius: 20px;
        border-bottom-right-radius: 20px;
    }

    .sidebar.active {
        left: 0;
    }

    .close-sidebar {
        display: block;
        position: absolute;
        top: 15px;
        right: 20px;
    }

    .main-content {
        padding: 30px 24px;
    }
}

    </style>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.remove('active');
        }
    </script>
</head>
<body>

<div class="burger" onclick="toggleSidebar()">☰ Menu</div>

<div class="container">
    <!-- Menu latéral -->
    <!-- Aucun changement dans le <head> à part le style. Tu peux garder le tien -->
<!-- Voici uniquement la nouvelle <aside class="sidebar"> améliorée -->

<aside class="sidebar" id="sidebar">
    <button class="close-sidebar" onclick="closeSidebar()">← Fermer</button>
    <h2>🧑‍💻 Panneau Admin</h2>
    <nav>
        <ul>
            <li><a href="?page=dashboard">🏠 Tableau de bord</a></li>

            <li>
                <details>
                    <summary>📄 Gestion de contenu</summary>
                    <ul>
                        <li><a href="?page=menus">📋 Menus</a></li>
                        <li><a href="?page=sous_menus">📂 Sous-menus</a></li>
                        <li><a href="?page=services">🛠️ Services</a></li>
                        <li><a href="?page=actualites">📰 Actualités</a></li>
                        <li><a href="?page=nos_realisation">📸 Réalisations</a></li>
                        <li><a href="?page=partenaire_ejms">🤝 Partenaires EJMS</a></li>
                         <li><a href="?page=nos_statistique">📊 Statistique EJMS</a></li>
                    </ul>
                </details>
            </li>

            <li>
                <details>
                    <summary>ℹ️ À propos de nous</summary>
                    <ul>
                        <li><a href="?page=a_propos">🏛️ Présentation</a></li>
                        <li><a href="?page=activite">📌 Activités</a></li>
                        <li><a href="?page=equipe">👥 Équipe</a></li>
                        <li><a href="?page=fondateur">🧑‍🏫 Fondateur</a></li>
                        <li><a href="?page=stats">📊 Statistiques</a></li>
                    </ul>
                </details>
            </li>

            <li>
                <details>
                    <summary>🎞️ Médias</summary>
                    <ul>
                        <li><a href="?page=logo_img">🎨 Logo</a></li>
                        <li><a href="?page=header_img">🏞️ En-tête</a></li>
                        <li><a href="?page=brochure">📘 Brochures</a></li>
                        <li><a href="?page=photo">📷 Photos</a></li>
                        <li><a href="?page=video">🎥 Vidéos</a></li>
                    </ul>
                </details>
            </li>

            <li>
                <details>
                    <summary>🎓 Formations</summary>
                    <ul>
                        <li><a href="?page=formation">🧑‍🏫 Formations</a></li>
                        <li><a href="?page=session">📆 Sessions</a></li>
                        <li><a href="?page=inscriptions">📝 Inscriptions</a></li>
                    </ul>
                </details>
            </li>

            <li>
                <details>
                    <summary>📂 Documents</summary>
                    <ul>
                        <li><a href="?page=pdf_essai">📄 PDF </a></li>
                    </ul>
                </details>
            </li>

            <li>
                <details>
                    <summary>🔻 Pied de page</summary>
                    <ul>
                        <li><a href="?page=contact_footer">📞 Contacts</a></li>
                        <li><a href="?page=lien_logo">🔗 Lien Logo</a></li>
                        <li><a href="?page=liste_langue">🈯 Langues</a></li>
                        <li><a href="?page=liste_legal">📜 Mentions légales</a></li>
                        <li><a href="?page=liste_lien">🔗 Liens utiles</a></li>
                        <li><a href="?page=liste_reseaux">🌐 Réseaux sociaux</a></li>
                    </ul>
                </details>
            </li>

            <li><a href="?page=parametres">⚙️ Paramètres</a></li>
        </ul>
    </nav>
</aside>


    <!-- Contenu principal -->
  <!-- Contenu principal -->
<main class="main-content" style="padding: 2rem; font-family: 'Segoe UI', sans-serif;">
    <?php
    require_once '../includes/db.php'; // connexion DB

    // Fonction pour compter les éléments d'une table
    function getCount($table) {
        global $pdo;
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            return $stmt->fetchColumn();
        } catch (Exception $e) {
            return 0; // En cas d’erreur (table inexistante par exemple)
        }
    }

    if ($page === 'dashboard') {
        // Liste complète des tables correspondant à ton menu (à adapter si les noms changent)
        $stats = [
            ['label' => 'Menus', 'table' => 'menus', 'icon' => '📋', 'bg' => '#e0f7fa'],
            ['label' => 'Sous-menus', 'table' => 'sous_menus', 'icon' => '📂', 'bg' => '#d0f0fd'],
            ['label' => 'Services', 'table' => 'services', 'icon' => '🛠️', 'bg' => '#e8f5e9'],
            ['label' => 'Actualités', 'table' => 'actualites', 'icon' => '📰', 'bg' => '#fff3e0'],
            ['label' => 'Réalisations', 'table' => 'nos_realisation', 'icon' => '📸', 'bg' => '#fef6e4'],
            ['label' => 'Présentation', 'table' => 'a_propos', 'icon' => '🏛️', 'bg' => '#f3e5f5'],
            ['label' => 'Activités', 'table' => 'domaines_activite', 'icon' => '📌', 'bg' => '#fce4ec'],
            ['label' => 'Équipe', 'table' => 'equipe', 'icon' => '👥', 'bg' => '#e1f5fe'],
            ['label' => 'Fondateur', 'table' => 'mot_fondateur', 'icon' => '🧑‍🏫', 'bg' => '#ede7f6'],
            ['label' => 'Statistiques', 'table' => 'nos_statistiques', 'icon' => '📊', 'bg' => '#fff9c4'],
            ['label' => 'Logo', 'table' => 'ejms_config', 'icon' => '🎨', 'bg' => '#ede7f6'],
            ['label' => 'En-tête', 'table' => 'header_images', 'icon' => '🏞️', 'bg' => '#d7ccc8'],
            ['label' => 'Brochures', 'table' => 'brochures', 'icon' => '📘', 'bg' => '#f0f4c3'],
            ['label' => 'Photos', 'table' => 'photos', 'icon' => '📷', 'bg' => '#c8e6c9'],
            ['label' => 'Vidéos', 'table' => 'videos', 'icon' => '🎥', 'bg' => '#ffcdd2'],
            ['label' => 'Formations', 'table' => 'catalogue_formations', 'icon' => '🧑‍🏫', 'bg' => '#bbdefb'],
            ['label' => 'Sessions', 'table' => 'planning_sessions', 'icon' => '📆', 'bg' => '#d1c4e9'],
            ['label' => 'Inscriptions', 'table' => 'inscriptions', 'icon' => '📝', 'bg' => '#c5cae9'],
            ['label' => 'PDF', 'table' => 'ejms_config', 'icon' => '📄', 'bg' => '#f8bbd0'],
            ['label' => 'Contacts Footer', 'table' => 'footer_contacts', 'icon' => '📞', 'bg' => '#b2dfdb'],
            ['label' => 'Lien Logo', 'table' => 'parametres', 'icon' => '🔗', 'bg' => '#d7ccc8'],
            ['label' => 'Langues', 'table' => 'footer_languages', 'icon' => '🈯', 'bg' => '#fff9c4'],
            ['label' => 'Mentions légales', 'table' => 'footer_legal', 'icon' => '📜', 'bg' => '#cfd8dc'],
            ['label' => 'Liens utiles', 'table' => 'footer_links', 'icon' => '🔗', 'bg' => '#e1bee7'],
            ['label' => 'Réseaux sociaux', 'table' => 'footer_socials', 'icon' => '🌐', 'bg' => '#dcedc8'],
            ['label' => 'Paramètres', 'table' => 'parametres', 'icon' => '⚙️', 'bg' => '#f0f4c3'],
            ['label' => 'partenaires', 'table' => 'partenaires', 'icon' => '🤝', 'bg' => '#f0f4c3'],
            ['label' => 'statistique EJMS', 'table' => 'nos_statistiques', 'icon' => '📊', 'bg' => '#f0f4c3'],
        ];


        echo "<h1 style='font-size: 2.5rem; margin-bottom: 1rem;'>📊 Tableau de bord complet</h1>";
        echo "<p style='margin-bottom: 2rem;'>Bienvenue dans l’espace d’administration. Voici un aperçu complet des données enregistrées.</p>";

        echo "<div style='display: flex; flex-wrap: wrap; gap: 1.5rem;'>";

        foreach ($stats as $stat) {
            $count = getCount($stat['table']);
            echo "<div style='flex: 1 1 220px; background: {$stat['bg']}; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); text-align: center;'>";
            echo "<div style='font-size: 2.5rem;'>{$stat['icon']}</div>";
            echo "<h2 style='margin: 0.5rem 0; font-size: 1.8rem; color: #333;'>{$count}</h2>";
            echo "<p style='margin: 0; color: #666; font-size: 1.1rem;'>{$stat['label']}</p>";
            echo "</div>";
        }

        echo "</div>";

        echo "<div style='margin-top: 2.5rem;'>";
        echo "<h3 style='font-size: 1.3rem;'>🔍 Aperçu rapide</h3>";
        echo "<ul style='list-style: none; padding-left: 0;'>";
        echo "<li>✔️ Gérer facilement tous les contenus du site.</li>";
        echo "<li>⚙️ Navigation fluide via le menu latéral.</li>";
        echo "<li>🔐 Accès sécurisé réservé aux administrateurs.</li>";
        echo "</ul>";
        echo "</div>";
    } else {
        $filepath = $pages[$page];
        if ($filepath && file_exists($filepath)) {
            include $filepath;
        } else {
            echo "<h2>Erreur 404</h2><p>La page demandée est introuvable.</p>";
        }
    }
    ?>
</main>


</div>


<script>
    function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('active');
}
function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.remove('active');
}

</script>
</body>
</html>
