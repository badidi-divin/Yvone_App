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

$search_categorie = isset($_GET['categorie']) ? $conn->real_escape_string($_GET['categorie']) : "";
$search_beneficiaire = isset($_GET['beneficiaire']) ? $conn->real_escape_string($_GET['beneficiaire']) : "";
$search_date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : "";
$search_date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : "";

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

$total_montant = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Liste des Dépenses</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { background-color: #f8f9fa; }
    .container-fluid { padding: 20px 30px; max-width: 1200px; }
    .header {
      display: flex;
      align-items: center;
      margin-bottom: 30px;
      border-bottom: 2px solid #0d6efd;
      padding-bottom: 10px;
    }
    .header img {
      max-height: 80px;
      margin-right: 20px;
    }
    .header h1 {
      font-weight: 700;
      color: #0d6efd;
      font-size: 1.8rem;
    }
    table thead { background-color: #0d6efd; color: white; }
    .signature {
      margin-top: 50px;
      width: 320px;
      float: right;
      text-align: center;
      font-style: italic;
      font-size: 0.95rem;
      color: #444;
    }
    .signature hr {
      margin-top: 40px;
      border-color: #0d6efd;
      width: 60%;
    }
    @media print {
      body * { visibility: hidden; }
      #printable, #printable * { visibility: visible; }
      #printable { position: absolute; left: 0; top: 0; width: 100%; }
      #printable .btn, #printable form { display: none !important; }
      .signature { float: none; margin: 40px auto 0; }
      .header { border-bottom: none; margin-bottom: 20px; }
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div id="printable">
    <header class="header">
      <img src="logo.png" alt="Logo" />
      <h1>Liste des Dépenses</h1>
    </header>

    <div class="card shadow-sm">
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover table-striped align-middle mb-0">
        <thead class="table-light text-center">
          <tr>
            <th scope="col">Date</th>
            <th scope="col">Description</th>
            <th scope="col">Montant</th>
            <th scope="col">Devise</th>
            <th scope="col">Catégorie</th>
            <th scope="col">Mode</th>
            <th scope="col">Bénéficiaire</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <?php $total_montant += $row['montant']; ?>
              <tr>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['date_depense'])) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td class="text-end"><?= number_format($row['montant'], 2, ',', '.') ?></td>
                <td class="text-center"><?= htmlspecialchars($row['devise']) ?></td>
                <td><?= htmlspecialchars($row['categorie']) ?></td>
                <td><?= htmlspecialchars($row['mode_paiement']) ?></td>
                <td><?= htmlspecialchars($row['beneficiaire']) ?></td>
              </tr>
            <?php endwhile; ?>
            <!-- Ligne du total -->
            <tr class="table-secondary fw-bold">
              <td colspan="2" class="text-end">Total :</td>
              <td class="text-end"><?= number_format($total_montant, 2, ',', '.') ?></td>
              <td class="text-center">CDF</td>
              <td colspan="3"></td>
            </tr>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center text-muted">Aucune dépense trouvée.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>


    <div class="signature">
      <p>Fait à Kinshasa, le <?= date('d / m / Y') ?></p>
      <br><br><br>
      <p>Signature</p>
      <hr />
    </div>
  </div>

  <!-- Formulaire de recherche -->
  <aside class="mt-4">
    <form method="GET" class="mb-3" style="max-width: 320px;">
      <input type="text" name="categorie" class="form-control mb-2" placeholder="Catégorie..." value="<?= htmlspecialchars($search_categorie) ?>">
      <input type="text" name="beneficiaire" class="form-control mb-2" placeholder="Bénéficiaire..." value="<?= htmlspecialchars($search_beneficiaire) ?>">
      <input type="date" name="date_debut" class="form-control mb-2" value="<?= htmlspecialchars($search_date_debut) ?>">
      <input type="date" name="date_fin" class="form-control mb-3" value="<?= htmlspecialchars($search_date_fin) ?>">
      <button type="submit" class="btn btn-secondary w-100">Rechercher</button>
    </form>
    <button type="button" class="btn btn-outline-primary w-100" onclick="window.print()">Imprimer</button>
  </aside>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
