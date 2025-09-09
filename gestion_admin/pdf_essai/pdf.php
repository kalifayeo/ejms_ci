<?php
require_once '../../includes/db.php';

$stmt = $pdo->query("SELECT slogan, pdf_url FROM ejms_config LIMIT 1");
$data = $stmt->fetch(PDO::FETCH_ASSOC);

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

    .ejms-slogan-box {
      background: white;
      padding: 12px 16px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      max-width: 100%;
      width: 100%;
      flex-wrap: nowrap;
      overflow: hidden;
    }

    #ejms-animated-text {
      font-size: clamp(12px, 3vw, 16px);
      font-weight: 500;
      color: #2e7d32;
      white-space: nowrap;
      overflow: hidden;
      border-right: 1.5px solid #ff8f00;
      padding-right: 4px;
      flex-grow: 1;
    }

    .ejms-pen {
      width: 18px;
      height: 18px;
      flex-shrink: 0;
      animation: ejms-float 0.6s infinite alternate;
    }

    @keyframes ejms-float {
      0% { transform: translateY(0px); }
      100% { transform: translateY(-4px); }
    }

    .ejms-download-btn {
      margin-top: 20px;
      background-color: #ff8f00;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 25px;
      font-size: clamp(11px, 3vw, 14px);
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .ejms-download-btn:hover {
      background-color: #e67600;
      transform: scale(1.03);
    }

    @media (max-width: 400px) {
      .ejms-slogan-box {
        flex-direction: column;
        text-align: center;
        padding: 10px;
        gap: 4px;
      }

      #ejms-animated-text {
        border: none;
        padding-right: 0;
      }

      .ejms-pen {
        margin-top: 6px;
      }
    }

    @media (min-width: 1200px) {
      #ejms-animated-text {
        font-size: clamp(18px, 3vw, 22px);
      }

      .ejms-download-btn {
        font-size: clamp(12px, 2vw, 13px);
      }
    }
  </style>
</head>
<body>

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
