<?php
session_start();

// Connexion à MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db = "yvone";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Traitement de la recherche
$search_nom = isset($_GET['nom']) ? $conn->real_escape_string($_GET['nom']) : "";

// Requête SQL avec filtre
$sql = "SELECT * FROM service WHERE 1=1";

if (!empty($search_nom)) {
    $sql .= " AND nom LIKE '%$search_nom%'";
}

$sql .= " ORDER BY dates DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tableau de Bord - Maison Communale</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <style>
    body { background-color: #f8f9fa; }
    .card-title { font-size: 1.2rem; font-weight: bold; }
    .nav-link.active { background-color: #0d6efd !important; color: white !important; }
    .sidebar { height: 100vh; background-color: #343a40; }
    .sidebar .nav-link { color: #adb5bd; }
    .sidebar .nav-link:hover { color: white; }
    .logo { position: absolute; top: 10px; right: 10px; width: 100px; height: 100px; }
  </style>
</head>
<body>
<div class="container-fluid">


  <div class="row">
    <?php require_once('menu.php'); ?>

    <!-- Contenu principal -->
    <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4 py-4">
      <h2 class="mb-4 d-flex justify-content-between">
        <?php if($_SESSION['role']=='Administrateur'){         ?>     
       
        <a href="ajout-service.php" class="btn btn-success">Ajouter un service</a>
      <?php   } ?>
        <a href="imprimer-service.php" class="btn btn-success">Imprimer</a>

        <form method="GET" class="d-flex">
          <input type="text" name="nom" class="form-control me-2" placeholder="Rechercher un service..." value="<?= htmlspecialchars($search_nom) ?>">
          <button type="submit" class="btn btn-outline-primary">Rechercher</button>
        </form>
      </h2>

      <!-- Tableau des services -->
      <div class="card bg-dark border-0 shadow-sm rounded">
        <div class="card-header bg-primary text-white">
          LISTE DES SERVICES
        </div>
        <div class="card-body p-0">
          <table class="table table-light table-striped mb-0">
            <thead>
              <tr>
                <th>#</th>
                <th>Nom du service</th>
                <th>Montant (CDF)</th>
                <th>Date d'enregistrement</th>
                <?php if($_SESSION['role']=='Administrateur'){ ?>
                  <th>Actions</th>
                <?php } ?>
              </tr>
            </thead>
            <tbody>
              <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                  <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nom']) ?></td>
                    <td><?= number_format($row['montant'], 0, ',', '.') ?> CDF</td>
                    <td><?= date('d/m/Y H:i', strtotime($row['dates'])) ?></td>
                    <?php if($_SESSION['role']=='Administrateur'){ ?>
                    <td>
                      <a href="edit-service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                      <a href="../controllers/supprimer-service.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                    </td>
                    <?php } ?>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="5" class="text-center text-warning">Aucun service trouvé.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
