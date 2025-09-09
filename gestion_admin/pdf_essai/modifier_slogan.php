<?php
require_once '../includes/db.php';

if (!isset($_GET['id'])) {
    header('Location: liste_slogan.php');
    exit;
}
$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM ejms_config WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    echo "Slogan introuvable.";
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slogan = trim($_POST['slogan']);
    $pdf = $_FILES['pdf'];

    $pdf_path = $data['pdf_url'];

    if (empty($slogan)) {
        $error = "Le slogan ne peut pas être vide.";
    } else {
        if ($pdf['size'] > 0 && $pdf['error'] === 0) {
            $targetDir = 'uploads/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $target = $targetDir . basename($pdf['name']);

            if (move_uploaded_file($pdf['tmp_name'], $target)) {
                $pdf_path = $target;
            } else {
                $error = "Erreur lors de l'upload du fichier PDF.";
            }
        }

        if (!$error) {
            $update = $pdo->prepare("UPDATE ejms_config SET slogan = ?, pdf_url = ? WHERE id = ?");
            $success = $update->execute([$slogan, $pdf_path, $id]);

            if ($success) {
                $message = "Slogan modifié avec succès.";
                header("refresh:2;url=liste_slogan.php");
            } else {
                $error = "Erreur lors de la mise à jour en base.";
            }
        }
    }
}
?>

<!-- Style local à cette section uniquement -->
<style>
    .slogan-edit-container {
        padding: 40px;
        max-width: 700px;
        margin: auto;
        font-family: 'Segoe UI', sans-serif;
    }

    .slogan-edit-container h2 {
        color: #4CAF50;
        margin-bottom: 20px;
        position: relative;
    }

    .slogan-edit-container h2::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background-color: #ff7f00;
        margin-top: 8px;
        border-radius: 2px;
    }

    .slogan-edit-container form {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.07);
    }

    .slogan-edit-container label {
        font-weight: 600;
        display: block;
        margin-bottom: 6px;
        color: #555;
    }

    .slogan-edit-container textarea {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 16px;
        resize: vertical;
        margin-bottom: 20px;
    }

    .slogan-edit-container input[type="file"] {
        margin-bottom: 20px;
    }

    .slogan-edit-container button {
        background-color: #4CAF50;
        color: white;
        font-size: 16px;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .slogan-edit-container button:hover {
        background-color: #43a047;
    }

    .slogan-edit-container .message {
        background-color: #dff0d8;
        color: #3c763d;
        padding: 12px 20px;
        border-radius: 6px;
        margin-bottom: 20px;
        border: 1px solid #d6e9c6;
    }

    .slogan-edit-container .error {
        background-color: #f2dede;
        color: #a94442;
        padding: 12px 20px;
        border-radius: 6px;
        margin-bottom: 20px;
        border: 1px solid #ebccd1;
    }

    .slogan-edit-container .back-link {
        display: inline-block;
        margin-top: 15px;
        color: #ff7f00;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .slogan-edit-container .back-link:hover {
        color: #cc6600;
    }
</style>

<div class="slogan-edit-container">
    <h2>Modifier le slogan</h2>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php elseif ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" novalidate>
        <label for="slogan">Slogan :</label>
        <textarea id="slogan" name="slogan" rows="5" required><?= htmlspecialchars($data['slogan']) ?></textarea>

        <label for="pdf">Fichier PDF (laisser vide si inchangé) :</label>
        <input type="file" id="pdf" name="pdf" accept="application/pdf" />

        <button type="submit">Enregistrer</button>
    </form>

    <a href="admin.php?page=pdf_essai/liste_slogan" class="back-link">← Retour à la liste des slogans</a>
</div>
