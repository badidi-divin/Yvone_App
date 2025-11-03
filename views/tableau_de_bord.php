<?php 
session_start();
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
  <img src="logo.png" alt="Logo" class="logo" />

  <div class="row">
    <?php require_once('menu.php'); ?>

    <main class="col-md-10 ms-sm-auto col-lg-10 px-md-4 py-4">
      <br />
      <h2 class="mb-4">Tableau de Bord, Bienvenue <?= htmlspecialchars($_SESSION['username'] ?? 'Invité') ?> (<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)</h2>

      <!-- Formulaire de filtre période -->
      <form method="GET" class="row g-3 mb-4">
        <div class="col-auto">
          <label for="date_debut" class="form-label">Date début</label>
          <input type="date" class="form-control" id="date_debut" name="date_debut" value="<?= htmlspecialchars($_GET['date_debut'] ?? '') ?>" />
        </div>
        <div class="col-auto">
          <label for="date_fin" class="form-label">Date fin</label>
          <input type="date" class="form-control" id="date_fin" name="date_fin" value="<?= htmlspecialchars($_GET['date_fin'] ?? '') ?>" />
        </div>
        <div class="col-auto align-self-end">
          <button type="submit" class="btn btn-primary mb-3">Filtrer</button>
          <a href="tableau_de_bord.php" class="btn btn-secondary mb-3">Réinitialiser</a>
        </div>
      </form>

      <?php
      // Connexion à la base
      $conn = new mysqli("localhost", "root", "", "yvone");
      if ($conn->connect_error) {
          die("Erreur de connexion : " . $conn->connect_error);
      }
      $conn->set_charset("utf8mb4");

      // Préparer les filtres de date pour les requêtes SQL
      $whereVersement = "1";
      $whereDepense = "1";

      if (!empty($_GET['date_debut'])) {
          $date_debut = $conn->real_escape_string($_GET['date_debut']);
          $whereVersement .= " AND date_versement >= '$date_debut 00:00:00'";
          $whereDepense .= " AND date_depense >= '$date_debut'";
      }
      if (!empty($_GET['date_fin'])) {
          $date_fin = $conn->real_escape_string($_GET['date_fin']);
          $whereVersement .= " AND date_versement <= '$date_fin 23:59:59'";
          $whereDepense .= " AND date_depense <= '$date_fin'";
      }

      // Total services
      $sqlServices = "SELECT COUNT(*) AS total_services, SUM(montant) AS somme_services FROM service";
      $res = $conn->query($sqlServices);
      $dataServices = $res->fetch_assoc();

      // Total demandeurs
      $sqlDemandeurs = "SELECT COUNT(*) AS total_demandeurs FROM donnateur";
      $res = $conn->query($sqlDemandeurs);
      $dataDemandeurs = $res->fetch_assoc();

      // Sommes des versements (séparé devise) avec filtre date
      $sqlVersements = "
        SELECT 
          SUM(CASE WHEN devise = 'CDF' THEN montant ELSE 0 END) AS total_cdf,
          SUM(CASE WHEN devise = 'USD' THEN montant ELSE 0 END) AS total_usd
        FROM versement
        WHERE $whereVersement
      ";
      $res = $conn->query($sqlVersements);
      $dataVersements = $res->fetch_assoc();

      // Sommes des dépenses (séparé devise) avec filtre date
      $sqlDepenses = "
        SELECT 
          SUM(CASE WHEN devise = 'CDF' THEN montant ELSE 0 END) AS total_cdf,
          SUM(CASE WHEN devise = 'USD' THEN montant ELSE 0 END) AS total_usd
        FROM depenses
        WHERE $whereDepense
      ";
      $res = $conn->query($sqlDepenses);
      $dataDepenses = $res->fetch_assoc();

      // Soldes (différence)
      $solde_cdf = $dataVersements['total_cdf'] - $dataDepenses['total_cdf'];
      $solde_usd = $dataVersements['total_usd'] - $dataDepenses['total_usd'];

      // Formatage nombres
      function formatMontant($val) {
          return number_format($val ?? 0, 2, ',', ' ');
      }

      // Activités récentes versements (limit 5)
      $sqlRecentVersements = "
        SELECT v.date_versement, v.montant, v.devise, d.nom AS nom_donnateur, d.prenom, s.nom AS nom_service
        FROM versement v
        LEFT JOIN donnateur d ON v.donnateur_id = d.id
        LEFT JOIN service s ON v.service_id = s.id
        WHERE $whereVersement
        ORDER BY v.date_versement DESC
        LIMIT 5
      ";
      $res = $conn->query($sqlRecentVersements);
      $recentVersements = [];
      while ($row = $res->fetch_assoc()) {
          $recentVersements[] = $row;
      }

      // Activités récentes dépenses (limit 5)
      $sqlRecentDepenses = "
        SELECT date_depense, description, montant, devise
        FROM depenses
        WHERE $whereDepense
        ORDER BY date_depense DESC
        LIMIT 5
      ";
      $res = $conn->query($sqlRecentDepenses);
      $recentDepenses = [];
      while ($row = $res->fetch_assoc()) {
          $recentDepenses[] = $row;
      }
      ?>

      <div class="row mb-4">
        <div class="col-md-3 mb-3">
          <div class="card text-white bg-primary shadow rounded">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-briefcase-fill"></i> Total Services</h5>
              <p class="card-text fs-4"><?= (int)$dataServices['total_services'] ?></p>
              <small>Montant total services : <?= formatMontant($dataServices['somme_services']) ?> CDF</small>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-3">
          <div class="card text-white bg-info shadow rounded">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-people-fill"></i> Total Demandeurs</h5>
              <p class="card-text fs-4"><?= (int)$dataDemandeurs['total_demandeurs'] ?></p>
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-3">
          <div class="card text-white bg-success shadow rounded">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-currency-dollar"></i> Versements Totaux</h5>
              <p class="card-text fs-5"><?= formatMontant($dataVersements['total_cdf']) ?> CDF</p>
             
            </div>
          </div>
        </div>

        <div class="col-md-3 mb-3">
          <div class="card text-white bg-danger shadow rounded">
            <div class="card-body">
              <h5 class="card-title"><i class="bi bi-wallet2"></i> Dépenses Totales</h5>
              <p class="card-text fs-5"><?= formatMontant($dataDepenses['total_cdf']) ?> CDF</p>
              
            </div>
          </div>
        </div>

      </div>

      <div class="row mb-5">
        <div class="col-md-6 mb-3">
          <div class="card bg-warning shadow rounded">
            <div class="card-body">
              <h5 class="card-title text-dark"><i class="bi bi-calculator"></i> Solde (CDF)</h5>
              <p class="card-text fs-4 text-dark"><?= formatMontant($solde_cdf) ?> CDF</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Activités récentes -->
      <div class="row">
        <div class="col-md-6">
          <h4>Activités récentes des Versements</h4>
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Date</th>
                <th>Donnateur</th>
                <th>Service</th>
                <th>Montant</th>
                <th>Devise</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentVersements as $v): ?>
              <tr>
                <td><?= htmlspecialchars($v['date_versement']) ?></td>
                <td><?= htmlspecialchars($v['nom_donnateur'] . ' ' . ($v['prenom'] ?? '')) ?></td>
                <td><?= htmlspecialchars($v['nom_service']) ?></td>
                <td><?= formatMontant($v['montant']) ?></td>
                <td><?= htmlspecialchars($v['devise']) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($recentVersements)): ?>
              <tr><td colspan="5" class="text-center">Aucun versement récent trouvé.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="col-md-6">
          <h4>Activités récentes des Dépenses</h4>
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Montant</th>
                <th>Devise</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentDepenses as $d): ?>
              <tr>
                <td><?= htmlspecialchars($d['date_depense']) ?></td>
                <td><?= htmlspecialchars($d['description']) ?></td>
                <td><?= formatMontant($d['montant']) ?></td>
                <td><?= htmlspecialchars($d['devise']) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($recentDepenses)): ?>
              <tr><td colspan="4" class="text-center">Aucune dépense récente trouvée.</td></tr>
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
