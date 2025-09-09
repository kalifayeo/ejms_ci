<!-- Bouton Scroll -->
<div id="scrollButton">
  <span id="scrollIcon">⬇️</span>
</div>

<style>
  #scrollButton {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: linear-gradient(135deg, #FF7F00, #4CAF50);
    color: white;
    padding: 15px;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    transition: background 0.3s, transform 0.3s;
    animation: pulse 2s infinite;
    z-index: 1000;
  }

  #scrollButton:hover {
    transform: scale(1.15);
    background: linear-gradient(135deg, #FFA500, #45a049);
  }

  #scrollIcon {
    font-size: 28px;
  }

  @keyframes pulse {
    0% {
      box-shadow: 0 0 0 0 rgba(255, 127, 0, 0.7);
    }
    70% {
      box-shadow: 0 0 0 10px rgba(255, 127, 0, 0);
    }
    100% {
      box-shadow: 0 0 0 0 rgba(255, 127, 0, 0);
    }
  }
</style>

<script>
  const scrollButton = document.getElementById('scrollButton');
  const scrollIcon = document.getElementById('scrollIcon');

  let goingDown = true;

  scrollButton.addEventListener('click', () => {
    if (goingDown) {
      window.scrollTo({
        top: document.body.scrollHeight,
        behavior: 'smooth'
      });
    } else {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }
    goingDown = !goingDown;
    scrollIcon.textContent = goingDown ? '⬇️' : '⬆️';
  });
</script>
