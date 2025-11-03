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
$search_service = isset($_GET['username']) ? $conn->real_escape_string($_GET['username']) : "";
$search_type = isset($_GET['role']) ? $conn->real_escape_string($_GET['role']) : "";

// Requête SQL avec filtres
$sql = "SELECT * FROM user WHERE 1=1";

if (!empty($search_service)) {
    $sql .= " AND username LIKE '%$search_service%'";
}
if (!empty($search_type)) {
    $sql .= " AND role = '$search_type'";
}
$sql .= " ORDER BY id DESC";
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
    
    <!-- Sidebar -->
    <?php require_once('menu.php'); ?>

    <!-- Contenu principal -->
    <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4 py-4">
      <h2 class="mb-4">
        <a href="ajout-user.php" class="btn btn-success">Ajouter</a>
      </h2>

      <!-- Formulaire de recherche -->
     <!-- Tableau récapitulatif -->
      <div class="card border-0 shadow-sm rounded">
        <div class="card-header bg-primary text-white">
          LISTE DES UTILISATEURS
        </div>
        <div class="card-body p-0">
          <table class="table table-striped mb-0">
            <thead class="table-light">
              <tr>
                <th>Id</th>
                <th>Nom d'utilisateur</th>
                <th>Mot de passe</th>
                <th>Role</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php $id=1;
               if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                  <tr>
                    <td><?= htmlspecialchars($id); ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['mdp']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['role']) ?></span></td>
                    <td><a onclick="return confirm('Etes-vous sûr??')" href="../controllers/userController.php?id=<?= $row['id'];  ?>" class="btn btn-danger">Supprimer</a></td>
                  </tr>
                <?php $id++; 
            endwhile; ?>
              <?php else: ?>
                <tr><td colspan="5" class="text-center">Aucune donnée trouvée.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>
<!-- Modal -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
