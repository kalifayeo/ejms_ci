<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil | Changer le fond</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
      transition: background-color 0.6s ease;
    }

    /* Bouton personnalisé pour NumCenterSolution - EN BAS À DROITE */
    #ncs-color-toggle {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      transition: background-color 0.3s ease;
      z-index: -1; /* Pour l’effet en arrière-plan */
    }

    #ncs-color-toggle:hover {
      background-color: #0056b3;
    }

    #ncs-color-toggle .ncs-icon-btn {
      pointer-events: none;
    }

    /* Si tu veux que le bouton reste cliquable tout en étant visuellement en arrière-plan */
    #ncs-color-toggle {
      z-index: 9999;
    }
  </style>
</head>
<body>

  <!-- Bouton fixe en bas à droite pour changer le fond -->
  <button id="ncs-color-toggle" onclick="ncsChangerCouleur()" title="Changer la couleur du fond">
    <i class="fas fa-palette ncs-icon-btn"></i>
  </button>

  <script>
    const ncsCouleurs = ['#f0f0f0', '#ff9999', '#99ff99', '#9999ff', '#ffff99', '#ffa07a'];
    let ncsIndex = 0;

    function ncsChangerCouleur() {
      ncsIndex = (ncsIndex + 1) % ncsCouleurs.length;
      document.body.style.backgroundColor = ncsCouleurs[ncsIndex];
    }
  </script>

</body>
</html>
