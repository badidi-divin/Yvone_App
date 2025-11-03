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
$search_categorie = isset($_GET['categorie']) ? $conn->real_escape_string($_GET['categorie']) : "";
$search_beneficiaire = isset($_GET['beneficiaire']) ? $conn->real_escape_string($_GET['beneficiaire']) : "";
$search_date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : "";
$search_date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : "";

// Requête principale
$sql = "SELECT * FROM depenses WHERE 1=1";

if (!empty($search_categorie)) {
    $sql .= " AND categorie LIKE '%$search_categorie%'";
}
if (!empty($search_beneficiaire)) {
    $sql .= " AND beneficiaire LIKE '%$search_beneficiaire%'";
}
if (!empty($search_date_debut)) {
    $sql .= " AND date_depense >= '$search_date_debut'";
}
if (!empty($search_date_fin)) {
    $sql .= " AND date_depense <= '$search_date_fin'";
}

$sql .= " ORDER BY date_depense DESC";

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
      <h2 class="mb-0">Liste des Dépenses</h2>
      <div>
         <?php if($_SESSION['role']=='Administrateur'){         ?>   
        <a href="ajouter-depense.php" class="btn btn-success me-2">
          <i class="bi bi-plus-circle"></i> Ajouter
        </a>
        <?php } ?>
        <a href="imprimer-depenses.php" class="btn btn-outline-primary">
          <i class="bi bi-printer"></i> Imprimer
        </a>
      </div>
    </div>

    <!-- Formulaire de recherche -->
    <form method="GET" class="mb-4">
      <div class="row g-2">
        <div class="col-md-3">
          <input type="text" name="categorie" class="form-control" placeholder="Catégorie..." value="<?= htmlspecialchars($search_categorie) ?>">
        </div>
        <div class="col-md-3">
          <input type="text" name="beneficiaire" class="form-control" placeholder="Bénéficiaire..." value="<?= htmlspecialchars($search_beneficiaire) ?>">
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
      <div class="card-header fw-bold">Détails des Dépenses</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-striped mb-0 align-middle text-nowrap">
            <thead class="table-light text-center">
              <tr>
                <th style="width: 12%;">Date</th>
                <th style="width: 25%; text-align: left;">Description</th>
                <th style="width: 15%; text-align: left;">Catégorie</th>
                <th style="width: 15%; text-align: left;">Bénéficiaire</th>
                <th style="width: 12%; text-align: right;">Montant</th>
                <th style="width: 10%; text-align: center;">Devise</th>
                <th style="width: 11%; text-align: center;">Mode paiement</th>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'Administrateur') : ?>
                  <th style="width: 10%; text-align: center;">Actions</th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                  <?php if ($row['devise'] == 'CDF') $total_montant_cdf += $row['montant']; ?>
                  <tr>
                    <td class="text-center"><?= date('d/m/Y', strtotime($row['date_depense'])) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= htmlspecialchars($row['categorie'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['beneficiaire'] ?? '-') ?></td>
                    <td class="text-end"><?= number_format($row['montant'], 2, ',', '.') ?></td>
                    <td class="text-center"><?= htmlspecialchars($row['devise']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($row['mode_paiement'] ?? '-') ?></td>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'Administrateur') : ?>
                      <td class="text-center">
                        <a href="edit_depense.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Éditer">
                          <i class="bi bi-pencil"></i>
                        </a>
                        <a href="../controllers/delete_depense.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?')">
                          <i class="bi bi-trash"></i>
                        </a>
                          <a href="./bon_de_sortie.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary" title="Imprimer le reçu de versement">
                        <i class="bi bi-money"></i> Bon de sortie
                    </a>
                      </td>
                    <?php endif; ?>
                  </tr>
                <?php endwhile; ?>
                <tr class="table-secondary fw-bold">
                  <td colspan="4" class="text-end">Total (CDF) :</td>
                  <td class="text-end"><?= number_format($total_montant_cdf, 2, ',', '.') ?></td>
                  <td class="text-center">CDF</td>
                  <td></td>
                  <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'Administrateur') : ?>
                    <td></td>
                  <?php endif; ?>
                </tr>
              <?php else: ?>
                <tr><td colspan="<?= (isset($_SESSION['role']) && $_SESSION['role'] == 'Administrateur') ? 8 : 7 ?>" class="text-center text-muted">Aucune dépense trouvée.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
