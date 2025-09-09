<?php
// Démarre la mise en tampon dès le début du script
ob_start();

require_once '../includes/db.php';

$editMode = false;
$errors = [];
$actualite = [
    'id' => '',
    'titre' => '',
    'slug' => '',
    'categorie' => '',
    'auteur' => '',
    'date_publication' => date('Y-m-d'),
    'contenu' => '',
    'resume' => '',
    'image' => '',
    'galerie_images' => '',
    'video_url' => '',
    'fichier_joint' => '',
    'tags' => '',
    'nombre_vues' => 0,
    'status_publication' => 'brouillon',
    'commentaires_actives' => 1,
];

// Charger les données existantes si ID fourni
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $editMode = true;
    $stmt = $pdo->prepare("SELECT * FROM actualites WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $actualite = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$actualite) {
        // Affichage d'erreur sans empêcher la suite du script,
        // mais évite toute sortie avant header si tu veux rediriger.
        echo "<div class='error'>Actualité introuvable.</div>";
        ob_end_flush(); // envoie tampon
        exit; // arrête le script
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sécurisation des données POST
    foreach ($actualite as $key => $value) {
        if (isset($_POST[$key])) {
            $actualite[$key] = htmlspecialchars(trim($_POST[$key]));
        }
    }

    // Upload image principale
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], 'actualite_ejms/actualites/' . $imageName);
        $actualite['image'] = $imageName;
    }

    // Upload fichier joint
    if (!empty($_FILES['fichier_joint']['name'])) {
        $fileName = time() . '_' . basename($_FILES['fichier_joint']['name']);
        move_uploaded_file($_FILES['fichier_joint']['tmp_name'], 'actualite_ejms/fichiers/' . $fileName);
        $actualite['fichier_joint'] = $fileName;
    }

    // Slug auto
    $actualite['slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $actualite['titre'])));

    if ($editMode) {
        // Mise à jour
        $stmt = $pdo->prepare("UPDATE actualites SET 
            titre = ?, slug = ?, categorie = ?, auteur = ?, date_publication = ?, contenu = ?, resume = ?, 
            image = ?, galerie_images = ?, video_url = ?, fichier_joint = ?, tags = ?, 
            nombre_vues = ?, status_publication = ?, commentaires_actives = ?, updated_at = NOW()
            WHERE id = ?");
        $stmt->execute([
            $actualite['titre'], $actualite['slug'], $actualite['categorie'], $actualite['auteur'], $actualite['date_publication'],
            $actualite['contenu'], $actualite['resume'], $actualite['image'], $actualite['galerie_images'], $actualite['video_url'],
            $actualite['fichier_joint'], $actualite['tags'], $actualite['nombre_vues'], $actualite['status_publication'],
            $actualite['commentaires_actives'], $actualite['id']
        ]);
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO actualites 
            (titre, slug, categorie, auteur, date_publication, contenu, resume, image, galerie_images, video_url, 
            fichier_joint, tags, nombre_vues, status_publication, commentaires_actives, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute([
            $actualite['titre'], $actualite['slug'], $actualite['categorie'], $actualite['auteur'], $actualite['date_publication'],
            $actualite['contenu'], $actualite['resume'], $actualite['image'], $actualite['galerie_images'], $actualite['video_url'],
            $actualite['fichier_joint'], $actualite['tags'], $actualite['nombre_vues'], $actualite['status_publication'],
            $actualite['commentaires_actives']
        ]);
    }

}

// Ici le HTML + CSS (après la logique PHP, donc pas de sortie avant header)

ob_end_flush();
?>
<style>
    /* Pas de style sur body ni margin globale ici */
    h1 {
        text-align: center;
        color: #f39c12;
        margin-bottom: 40px;
    }

    form {
        background: white;
        padding: 30px;
        max-width: 900px;
        margin: 0 auto;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    label {
        display: block;
        margin-top: 20px;
        font-weight: bold;
        color: #333;
    }

    input[type="text"],
    input[type="file"],
    input[type="number"],
    input[type="date"],
    textarea,
    select {
        width: 100%;
        padding: 10px 12px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #fff;
        font-size: 15px;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .info {
        font-size: 13px;
        color: #666;
        margin-top: 4px;
        margin-bottom: 10px;
    }

    .btn {
        background-color: #27ae60;
        color: white;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 25px;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background-color: #219150;
    }

    img {
        margin-top: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    a {
        color: #f39c12;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
</style>

<h1><?= $editMode ? "Modifier" : "Ajouter" ?> une Actualité</h1>

<form action="" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= htmlspecialchars($actualite['id']) ?>">

    <label>Titre</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($actualite['titre']) ?>" required>
    <div class="info">Ex: "Lancement de la nouvelle application mobile"</div>

    <label>Catégorie</label>
    <input type="text" name="categorie" value="<?= htmlspecialchars($actualite['categorie']) ?>">
    <div class="info">Ex: "Technologie", "Événement", etc.</div>

    <label>Auteur</label>
    <input type="text" name="auteur" value="<?= htmlspecialchars($actualite['auteur']) ?>">

    <label>Date de publication</label>
    <input type="date" name="date_publication" value="<?= htmlspecialchars($actualite['date_publication']) ?>">

    <label>Résumé</label>
    <textarea name="resume"><?= htmlspecialchars($actualite['resume']) ?></textarea>
    <div class="info">Courte description visible sur la page d'accueil</div>

    <label>Contenu</label>
    <textarea name="contenu"><?= htmlspecialchars($actualite['contenu']) ?></textarea>

    <label>Image principale</label>
    <input type="file" name="image" accept="image/*">
    <?php if ($actualite['image']): ?>
        <p><img src="actualite_ejms/actualites/<?= htmlspecialchars($actualite['image']) ?>" width="120" alt="Image actuelle"></p>
    <?php endif; ?>

    <label>Galerie d'images (séparées par des virgules)</label>
    <input type="text" name="galerie_images" value="<?= htmlspecialchars($actualite['galerie_images']) ?>">
    <div class="info">Ex: image1.jpg, image2.jpg</div>

    <label>URL de la vidéo</label>
    <input type="text" name="video_url" value="<?= htmlspecialchars($actualite['video_url']) ?>">
    <div class="info">Ex: lien YouTube ou Vimeo</div>

    <label>Fichier joint</label>
    <input type="file" name="fichier_joint">
    <?php if ($actualite['fichier_joint']): ?>
        <p><a href="actualite_ejms/fichiers/<?= htmlspecialchars($actualite['fichier_joint']) ?>" target="_blank">Voir le fichier existant</a></p>
    <?php endif; ?>

    <label>Tags (séparés par des virgules)</label>
    <input type="text" name="tags" value="<?= htmlspecialchars($actualite['tags']) ?>">
    <div class="info">Ex: innovation, conférence, santé</div>

    <label>Nombre de vues</label>
    <input type="number" name="nombre_vues" value="<?= (int)$actualite['nombre_vues'] ?>">

    <label>Status de publication</label>
    <select name="status_publication">
        <option value="publie" <?= $actualite['status_publication'] == 'publie' ? 'selected' : '' ?>>Publié</option>
        <option value="brouillon" <?= $actualite['status_publication'] == 'brouillon' ? 'selected' : '' ?>>Brouillon</option>
    </select>

    <label>Commentaires autorisés</label>
    <select name="commentaires_actives">
        <option value="1" <?= $actualite['commentaires_actives'] ? 'selected' : '' ?>>Oui</option>
        <option value="0" <?= !$actualite['commentaires_actives'] ? 'selected' : '' ?>>Non</option>
    </select>

    <button class="btn" type="submit"><?= $editMode ? "Mettre à jour" : "Ajouter" ?> l'actualité</button>
    
    <a href="admin.php?page=actualite_ejms/admin_liste_actualite" class="back-link">⬅️ Retour à la liste des menus</a>
</form>

