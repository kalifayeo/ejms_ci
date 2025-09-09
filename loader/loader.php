<!-- Loader -->
<div class="loader" id="loader">
  <div class="spinner">
    <img src="../IMG/logoejms.png" alt="Logo EJMS" class="logo-loader">
  </div>
</div>

<!-- Script -->
<script>
  window.addEventListener("load", () => {
    document.getElementById("loader").classList.add("hidden");
  });
</script>

<!-- Style -->
<style>
.loader {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: white;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  transition: opacity 0.5s ease-out;
}

.loader.hidden {
  opacity: 0;
  pointer-events: none;
}

.spinner {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: linear-gradient(to right, #f39c12, #27ae60);
  display: flex;
  align-items: center;
  justify-content: center;
  animation: spin 1s linear infinite;
  box-shadow: 0 0 20px rgba(0,0,0,0.1);
  padding: 10px;
}

.logo-loader {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  object-fit: cover;
  background: white;
  box-shadow: 0 0 8px rgba(0,0,0,0.1);
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>
