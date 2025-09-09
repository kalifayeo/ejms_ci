<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'ejms_ci';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_image'])) {
        $image_url = $_POST['image_url'];
        $description = $_POST['description'];

        $stmt = $pdo->prepare("INSERT INTO header_images (image_url, description) VALUES (?, ?)");
        $stmt->execute([$image_url, $description]);
        echo "<p style='color:green; font-weight:bold; text-align:center;'>✅ Image ajoutée avec succès.</p>";
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_image'])) {
        $id = $_POST['id'];

        $stmt = $pdo->prepare("DELETE FROM header_images WHERE id = ?");
        $stmt->execute([$id]);
        echo "<p style='color:red; font-weight:bold; text-align:center;'>🗑️ Image supprimée avec succès.</p>";
    }

    $stmt = $pdo->query("SELECT * FROM header_images ORDER BY created_at DESC");
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p style='color:red;'>Erreur de connexion : " . $e->getMessage() . "</p>";
}
?>

<h1 style="text-align:center; font-size:2.2rem; color:#e65100; margin-bottom:40px;">🖼️ Administration des Images du Header</h1>

<h2 style="margin-top:40px; margin-bottom:20px; font-size:1.5rem; color:#f57c00;">➕ Ajouter une nouvelle image</h2>

<form method="POST" style="background-color:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); max-width:600px; margin:0 auto 40px auto;">
    <label for="image_url" style="font-weight:600; display:block; margin-bottom:6px;">URL de l'image :</label>
    <input type="text" id="image_url" name="image_url" required style="width:100%; padding:10px; border:2px solid #ccc; border-radius:8px; margin-bottom:20px;">

    <label for="description" style="font-weight:600; display:block; margin-bottom:6px;">Description :</label>
    <input type="text" id="description" name="description" required style="width:100%; padding:10px; border:2px solid #ccc; border-radius:8px; margin-bottom:20px;">

    <button type="submit" name="add_image" style="background-color:#43a047; color:#fff; padding:10px 20px; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Ajouter l'image</button>
</form>

<h2 style="margin-top:40px; font-size:1.5rem; color:#f57c00;">📋 Liste des images</h2>
<div class="image-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px; margin-top:20px;">
    <?php foreach ($images as $image): ?>
        <div class="image-card" style="background-color:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); padding:16px; text-align:center;">
            <img src="<?= htmlspecialchars($image['image_url']); ?>" alt="Image" style="max-width:100%; max-height:150px; object-fit:cover; border-radius:8px; margin-bottom:12px;">
            <p style="font-size:0.95rem; margin-bottom:12px; color:#555;"><?= htmlspecialchars($image['description']); ?></p>
            <form action="admin.php?page=header_img" method="POST">
                <input type="hidden" name="id" value="<?= $image['id']; ?>">
                <button type="submit" name="delete_image" class="delete-btn" style="background-color:#e53935; color:#fff; padding:10px 20px; border:none; border-radius:8px; font-weight:600; cursor:pointer;">Supprimer</button>
            </form>
        </div>
    <?php endforeach; ?>
</div>
