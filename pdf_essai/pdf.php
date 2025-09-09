<?php
// Connexion à la base de données (à adapter à ton projet)
require_once '../includes/db.php'; // suppose que ce fichier gère la connexion PDO

// Récupérer les données
$stmt = $pdo->query("SELECT slogan, pdf_url FROM ejms_config LIMIT 1");
$data = $stmt->fetch(PDO::FETCH_ASSOC);

// Variables
$slogan = $data['slogan'];
$pdfUrl = $data['pdf_url'];


?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Slogan EJMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(to right, #fef9f4, #e6fff1);
      font-family: 'Poppins', sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }

    /* Message introductif */
    .intro-message {
      max-width: 720px;
      background-color: #fffde7;
      border-left: 6px solid #ff8f00;
      padding: 20px 30px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(255, 143, 0, 0.15);
      color: #555;
      font-size: clamp(16px, 2vw, 20px);
      font-weight: 500;
      text-align: center;
      margin-bottom: 40px;
      line-height: 1.5;
    }

    .ejms-slogan-box {
      background: white;
      padding: 20px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      max-width: 100%;
      width: 100%;
      flex-wrap: nowrap;
      overflow: hidden;
    }

    #ejms-animated-text {
      font-size: clamp(14px, 5vw, 20px);
      font-weight: 600;
      color: #2e7d32;
      white-space: nowrap;
      overflow: hidden;
      border-right: 2px solid #ff8f00;
      padding-right: 6px;
      flex-grow: 1;
    }

    .ejms-pen {
      width: 22px;
      height: 22px;
      flex-shrink: 0;
      animation: ejms-float 0.6s infinite alternate;
    }

    @keyframes ejms-float {
      0% { transform: translateY(0px); }
      100% { transform: translateY(-5px); }
    }

    .ejms-download-btn {
      margin-top: 25px;
      background-color: #ff8f00;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 30px;
      font-size: clamp(13px, 4vw, 16px);
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .ejms-download-btn:hover {
      background-color: #e67600;
      transform: scale(1.05);
    }

    @media (max-width: 400px) {
      .ejms-slogan-box {
        flex-direction: column;
        text-align: center;
        padding: 15px;
        gap: 5px;
      }

      #ejms-animated-text {
        border: none;
        padding-right: 0;
      }

      .ejms-pen {
        margin-top: 8px;
      }
    }

    @media (min-width: 1200px) {
      #ejms-animated-text {
        font-size: clamp(24px, 5vw, 35px);
      }

      .ejms-download-btn {
        font-size: clamp(16px, 4vw, 10px);
      }
    }
  </style>
</head>
<body>

  <div class="intro-message">
    Découvrez notre slogan unique qui incarne l'esprit et l'engagement d’EJMS envers l’excellence et l’innovation.
  </div>

  <div class="ejms-slogan-box">
    <span id="ejms-animated-text"></span>
    <img src="https://cdn-icons-png.flaticon.com/512/1827/1827392.png" class="ejms-pen" alt="stylo">
  </div>

  <a href="<?= htmlspecialchars($pdfUrl) ?>" download>
    <button class="ejms-download-btn">📄 Télécharger la brochure EJMS</button>
  </a>

  <script>
    const textElement = document.getElementById('ejms-animated-text');
    const slogan = <?= json_encode($slogan) ?>;
    let index = 0;
    let direction = 1;

    function typeLoop() {
      if (direction === 1) {
        textElement.textContent = slogan.substring(0, index);
        index++;
        if (index > slogan.length) {
          direction = -1;
          setTimeout(typeLoop, 1500);
          return;
        }
      } else {
        index--;
        textElement.textContent = slogan.substring(0, index);
        if (index === 0) {
          direction = 1;
          setTimeout(typeLoop, 800);
          return;
        }
      }
      setTimeout(typeLoop, 60);
    }

    typeLoop();
  </script>

</body>
</html>
