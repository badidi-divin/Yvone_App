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
$search_nom = isset($_GET['nom']) ? trim($_GET['nom']) : '';

// Requête SQL adaptée
$sql = "SELECT * FROM donnateur WHERE 1=1";

if (!empty($search_nom)) {
    $sql .= " AND nom LIKE '%$search_nom%'";
}

// Trier sur la colonne 'dates' (la seule date disponible)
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
    
    <!-- Sidebar -->
    <?php require_once('menu.php'); ?>

    <!-- Contenu principal -->
    <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4 py-4">
      <h2 class="mb-4 d-flex justify-content-between align-items-center">
        <span>Liste des Demandeurs</span>
        <form method="GET" class="d-flex" style="width: 50%;">
          <input type="text" name="nom" class="form-control me-2" placeholder="Rechercher ..." value="<?= htmlspecialchars($search_nom) ?>">
          <button type="submit" class="btn btn-outline-primary">Rechercher</button>
        </form>
      </h2>

      <!-- Tableau des donnateurs -->
      <div class="card bg-dark border-0 shadow-sm rounded">
        <div class="card-header bg-primary text-white">

          LISTE DES DEMANDEURS
           <?php if($_SESSION['role']=='Administrateur'){         ?>   
          <a href="ajout-client.php" class="btn btn-success">Ajouter</a>
          <?php } ?>
        <a href="imprimer-donnateurs.php" class="btn btn-primary">Imprimer</a>
        </div>
        
        <div class="card-body p-0">
          <table class="table table-light table-striped mb-0">
            <thead>
                <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Date de mise à jour</th> <!-- correspond à 'dates' -->
                <?php if(isset($_SESSION['role']) && $_SESSION['role']=='Administrateur'){ ?>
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
                    <td><?= htmlspecialchars($row['prenom']) ?></td>
                    <td><?= htmlspecialchars($row['telephone']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['adresse'])) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($row['dates'])) ?></td>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='Administrateur'){ ?>
                    <td>
                        <a href="edit-donnateur.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Modifier</a>
                        <a href="../controllers/supprimer-donnateur.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
                    </td>
                    <?php } ?>
                    </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr><td colspan="7" class="text-center text-warning">Aucun donnateur trouvé.</td></tr>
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
