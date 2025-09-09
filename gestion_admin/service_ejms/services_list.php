<?php include '../includes/db.php'; ?>

<style>
  .services-container {
    max-width: 1200px;
    margin: auto;
    padding: 20px;
  }

  .services-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }

  .services-header h2 {
    font-size: 28px;
    color: #2f855a;
    margin-bottom: 10px;
  }

  .add-service-btn {
    background-color: #f97316;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    display: inline-flex;
    align-items: center;
    transition: all 0.3s ease;
  }

  .add-service-btn:hover {
    background-color: #ea580c;
    transform: scale(1.05);
  }

  .add-service-btn::before {
    content: "+";
    font-size: 18px;
    margin-right: 8px;
  }

  .intro-text {
    margin-bottom: 30px;
    color: #555;
    font-size: 16px;
    line-height: 1.6;
  }

  .service-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
  }

  .service-card {
    background: #fff;
    border-left: 6px solid #10b981;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
  }

  .service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
  }

  .service-card img {
    width: 50px;
    height: 50px;
    border-radius: 6px;
    margin-bottom: 15px;
  }

  .service-card h3 {
    margin: 0 0 10px;
    color: #2d3748;
    font-size: 20px;
  }

  .service-card p {
    font-size: 14px;
    color: #4a5568;
  }

  .date-badge {
    background: #10b981;
    color: white;
    padding: 4px 10px;
    font-size: 12px;
    border-radius: 4px;
    position: absolute;
    top: 15px;
    right: 15px;
  }

  .card-actions {
    margin-top: 15px;
  }

  .card-actions a {
    text-decoration: none;
    padding: 8px 14px;
    font-size: 13px;
    border-radius: 4px;
    margin-right: 8px;
    display: inline-block;
    font-weight: 500;
    transition: background 0.3s ease;
  }

  .card-actions a.edit {
    background-color: #2c7a7b;
    color: white;
  }

  .card-actions a.edit:hover {
    background-color: #205e5f;
  }

  .card-actions a.delete {
    background-color: #dc2626;
    color: white;
  }

  .card-actions a.delete:hover {
    background-color: #b91c1c;
  }

  @media (max-width: 600px) {
    .services-header {
      flex-direction: column;
      align-items: flex-start;
    }

    .add-service-btn {
      margin-top: 10px;
    }
  }
</style>

<div class="services-container">
  <div class="services-header">
    <h2>📋 Liste des Services Disponibles</h2>
    <a href="admin.php?page=service_ejms/add_service" class="add-service-btn">Ajouter un service</a>
  </div>

  <div class="intro-text">
    Découvrez ici tous les services proposés par notre équipe. Chaque service est présenté avec une brève description, son icône représentative, et la date à laquelle il a été ajouté. Vous pouvez facilement les modifier ou les supprimer à votre convenance.
  </div>

  <div class="service-list">
    <?php
    $stmt = $pdo->query("SELECT * FROM services ORDER BY date_ajout DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $titre = htmlspecialchars($row['titre']);
        $description = htmlspecialchars(substr($row['description'], 0, 100));
        $icone = htmlspecialchars($row['icone']);
        $date = date("d/m/Y", strtotime($row['date_ajout']));
        $id = $row['id'];

        echo "
        <div class='service-card'>
          <span class='date-badge'>$date</span>
          <img src='service_ejms/uploads/$icone' alt='Icône du service'>
          <h3>$titre</h3>
          <p>$description...</p>
          <div class='card-actions'>
            <a href='admin.php?page=service_ejms/edit_service&id=$id' class='edit'>✏️ Modifier</a>
            <a href='service_ejms/delete_service.php?id=$id' class='delete' onclick=\"return confirm('Supprimer ce service ?')\">🗑️ Supprimer</a>
          </div>
        </div>";
    }
    ?>
  </div>
</div>
