<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db = "yvone";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Filtres de recherche
$search_service = isset($_GET['service']) ? $conn->real_escape_string($_GET['service']) : "";
$search_donateur = isset($_GET['donateur']) ? $conn->real_escape_string($_GET['donateur']) : "";
$search_date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : "";
$search_date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : "";

// Requête principale
$sql = "SELECT v.*, d.nom AS nom_donnateur, s.nom AS service_nom FROM versement v
        LEFT JOIN donnateur d ON v.donnateur_id = d.id
        LEFT JOIN service s ON v.service_id = s.id
        WHERE 1=1";

if (!empty($search_service)) {
    $sql .= " AND s.nom LIKE '%$search_service%'";
}
if (!empty($search_donateur)) {
    $sql .= " AND d.nom LIKE '%$search_donateur%'";
}
if (!empty($search_date_debut)) {
    $sql .= " AND v.date_versement >= '$search_date_debut'";
}
if (!empty($search_date_fin)) {
    $sql .= " AND v.date_versement <= '$search_date_fin'";
}

$sql .= " ORDER BY v.date_versement DESC";
$result = $conn->query($sql);

$total_montant_cdf = 0;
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
<main class="col-md-10 ms-sm-auto col-lg-10 px-md-4 py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Liste des Versements</h2>
    <div>
         <?php if($_SESSION['role']=='Administrateur'){ ?>   
      <a href="ajouter-versement.php" class="btn btn-success me-2">
        <i class="bi bi-plus-circle"></i> Ajouter
      </a>
      <?php } ?>
      <a href="imprimer-versement.php" class="btn btn-outline-primary">
        <i class="bi bi-printer"></i> Imprimer
      </a>
    </div>
  </div>

  <!-- Formulaire de recherche -->
  <form method="GET" class="mb-4">
    <div class="row g-2">
      <div class="col-md-2">
        <input type="text" name="service" class="form-control" placeholder="Service..." value="<?= htmlspecialchars($search_service) ?>">
      </div>
      <div class="col-md-2">
        <input type="text" name="donateur" class="form-control" placeholder="Nom du client..." value="<?= htmlspecialchars($search_donateur) ?>">
      </div>
      <div class="col-md-2">
        <input type="date" name="date_debut" class="form-control" value="<?= htmlspecialchars($search_date_debut) ?>">
      </div>
      <div class="col-md-2">
        <input type="date" name="date_fin" class="form-control" value="<?= htmlspecialchars($search_date_fin) ?>">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-secondary w-100">
          <i class="bi bi-search"></i> Rechercher
        </button>
      </div>
    </div>
  </form>

  <!-- Tableau -->
  <div class="card shadow-sm">
  <div class="card-header fw-bold">Détails des Versements</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped mb-0 align-middle text-nowrap">
        <thead class="table-light text-center">
          <tr>
            <th style="width: 10%;">Date</th>
            <th style="width: 15%;">N° Pièce</th>
            <th style="width: 20%; text-align: left;">Demandeur</th>
            <th style="width: 20%; text-align: left;">Service</th>
            <th style="width: 15%; text-align: right;">Montant</th>
            <th style="width: 10%; text-align: center;">Devise</th>
            <?php if ($_SESSION['role'] == 'Administrateur') : ?>
              <th style="width: 10%; text-align: center;">Actions</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <?php if ($row['devise'] == 'CDF') $total_montant_cdf += $row['montant']; ?>
              <tr>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['date_versement'])) ?></td>
                <td class="text-center"><?= htmlspecialchars($row['numeropiece']) ?></td>
                <td><?= htmlspecialchars($row['nom_donnateur'] ?? 'Inconnu') ?></td>
                <td><?= htmlspecialchars($row['service_nom'] ?? $row['service_id']) ?></td>
                <td class="text-end"><?= number_format($row['montant'], 2, ',', '.') ?></td>
                <td class="text-center"><?= htmlspecialchars($row['devise']) ?></td>
                <?php if ($_SESSION['role'] == 'Administrateur') : ?>
                  <td class="text-center">
                    <a href="edit_versement.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Éditer">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <a href="../controllers/delete_versement.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?')">
                      <i class="bi bi-trash"></i>
                     <a href="./versement_recu.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary" title="Imprimer le reçu de versement">
                        <i class="bi bi-money"></i> Reçu
                    </a>

                    </a>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endwhile; ?>
            <tr class="table-secondary fw-bold">
              <td colspan="4" class="text-end">Total (CDF) :</td>
              <td class="text-end"><?= number_format($total_montant_cdf, 2, ',', '.') ?></td>
              <td class="text-center">CDF</td>
              <?php if ($_SESSION['role'] == 'Administrateur') : ?>
                <td></td>
              <?php endif; ?>
            </tr>
          <?php else: ?>
            <tr><td colspan="<?= ($_SESSION['role'] == 'Administrateur') ? 7 : 6 ?>" class="text-center text-muted">Aucun versement trouvé.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</main>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
