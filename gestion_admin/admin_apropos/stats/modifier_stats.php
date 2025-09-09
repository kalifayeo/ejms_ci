<?php
require_once '../includes/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$titre = $valeur = $icone = "";
$message = "";

// Si on est en mode modification
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM stats_apropos WHERE id = ?");
    $stmt->execute([$id]);
    $stat = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($stat) {
        $titre = $stat['titre'];
        $valeur = $stat['valeur'];
        $icone = $stat['icone'];
    } else {
        $message = "Statistique introuvable.";
    }
}

// Liste des icônes disponibles (ajout de plus d'icônes FontAwesome)
$icons = [
    'fa fa-heart' => 'Cœur',
    'fa fa-cog' => 'Engrenage',
    'fa fa-trophy' => 'Trophée',
    'fa fa-bell' => 'Cloche',
    'fa fa-star' => 'Étoile',
    'fa fa-gear' => 'Réglage',
    'fa fa-home' => 'Maison',
    'fa fa-cloud' => 'Nuage',
    'fa fa-sun' => 'Soleil',
    'fa fa-moon' => 'Lune',
    'fa fa-tree' => 'Arbre',
    'fa fa-users' => 'Utilisateurs',
    'fa fa-rocket' => 'Fusée',
    'fa fa-paint-brush' => 'Pinceau',
    'fa fa-book' => 'Livre'
];

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = $_POST['titre'];
    $valeur = intval($_POST['valeur']);
    $icone = $_POST['icone'];

    if ($id > 0) {
        // Mise à jour
        $stmt = $pdo->prepare("UPDATE stats_apropos SET titre = ?, valeur = ?, icone = ? WHERE id = ?");
        $success = $stmt->execute([$titre, $valeur, $icone, $id]);
        $message = $success ? "Mise à jour réussie !" : "Erreur lors de la mise à jour.";
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO stats_apropos (titre, valeur, icone) VALUES (?, ?, ?)");
        $success = $stmt->execute([$titre, $valeur, $icone]);
        $message = $success ? "Ajout réussi !" : "Erreur lors de l'ajout.";
    }

    // Redirection
    header("Location: admin.php?page=admin_apropos/stats/liste_stats");
    exit;
}
?>

<style>
  :root {
    --orange: #f57c00;
    --orange-dark: #e65100;
    --green: #43a047;
    --green-dark: #2e7d32;
    --bg: #fdfdfd;
    --white: #fff;
    --text: #333;
    --shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  h1 {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 30px;
    color: var(--orange-dark);
  }

  form {
    max-width: 500px;
    margin: 0 auto;
    background-color: var(--white);
    padding: 30px;
    border-radius: 12px;
    box-shadow: var(--shadow);
  }

  label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--orange);
  }

  input[type="text"],
  input[type="number"],
  select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 1rem;
  }

  .btn {
    display: inline-block;
    background-color: var(--green);
    color: var(--white);
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.3s ease, transform 0.2s ease;
    margin-right: 10px;
    border: none;
    cursor: pointer;
  }

  .btn:hover {
    background-color: var(--green-dark);
    transform: translateY(-2px);
  }

  .btn + .btn {
    background-color: var(--orange);
  }

  .btn + .btn:hover {
    background-color: var(--orange-dark);
  }

  p {
    text-align: center;
    margin-bottom: 20px;
    color: var(--green-dark);
    font-weight: 600;
  }
</style>

<h1><?= $id > 0 ? "✏️ Modifier" : "➕ Ajouter" ?> une Statistique</h1>

<?php if ($message): ?>
  <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post">
  <label for="titre">Titre :</label>
  <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($titre) ?>" required>

  <label for="valeur">Valeur :</label>
  <input type="number" name="valeur" id="valeur" value="<?= htmlspecialchars($valeur) ?>" required>

  <label for="icone">Choisir une icône :</label>
  <select name="icone" id="icone" required>
    <?php foreach ($icons as $value => $label): ?>
      <option value="<?= htmlspecialchars($value) ?>" <?= $value === $icone ? 'selected' : '' ?>>
        <?= htmlspecialchars($label) ?> (<?= htmlspecialchars($value) ?>)
      </option>
    <?php endforeach; ?>
  </select>

  <button type="submit" class="btn"><?= $id > 0 ? "Mettre à jour" : "Ajouter" ?></button>
  <a href="admin.php?page=admin_apropos/stats/liste_stats" class="btn">Retour</a>
</form>
