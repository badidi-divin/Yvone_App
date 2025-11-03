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

$search_service = isset($_GET['service']) ? $conn->real_escape_string($_GET['service']) : "";
$search_donateur = isset($_GET['donateur']) ? $conn->real_escape_string($_GET['donateur']) : "";
$search_date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : "";
$search_date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : "";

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
  <title>Liste des Versements</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { background-color: #f8f9fa; }

    /* Conteneur principal */
    .container-fluid {
      padding: 20px 30px;
      max-width: 1200px;
    }

    /* En-tête avec logo et titre */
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
      object-fit: contain;
    }

    .header h1 {
      font-weight: 700;
      color: #0d6efd;
      margin: 0;
      font-size: 1.8rem;
      user-select: none;
    }

    /* Tableau */
    table thead {
      background-color: #0d6efd;
      color: white;
    }

    /* Signature */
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
      border-width: 1.5px;
      width: 60%;
      margin-left: auto;
      margin-right: auto;
    }

    /* Imprimer - on masque tout sauf le contenu */
    @media print {
      body * {
        visibility: hidden;
      }
      #printable, #printable * {
        visibility: visible;
      }
      #printable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 0;
      }
      /* Boutons et formulaire invisibles à l’impression */
      #printable .btn, #printable form {
        display: none !important;
      }
      .signature {
        float: none;
        margin: 40px auto 0;
      }
      .header {
        border-bottom: none;
        margin-bottom: 20px;
      }
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div id="printable">
    <header class="header">
      <img src="logo.png" alt="Logo de l'entreprise" />
      <h1>Liste des Versements</h1>
    </header>

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-striped align-middle text-nowrap mb-0">
            <thead class="text-center">
              <tr>
                <th style="width: 12%;">Date</th>
                <th style="width: 15%;">N° Pièce</th>
                <th style="width: 25%; text-align: left;">Demandeur</th>
                <th style="width: 25%; text-align: left;">Service</th>
                <th style="width: 13%; text-align: right;">Montant</th>
                <th style="width: 10%; text-align: center;">Devise</th>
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
                  </tr>
                <?php endwhile; ?>
                <tr class="table-secondary fw-bold">
                  <td colspan="4" class="text-end">Total (CDF) :</td>
                  <td class="text-end"><?= number_format($total_montant_cdf, 2, ',', '.') ?></td>
                  <td class="text-center">CDF</td>
                </tr>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-center text-muted">Aucun versement trouvé.</td>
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

  <!-- Formulaire et bouton à droite -->
  <aside class="mt-4">
    <form method="GET" class="mb-3" style="max-width: 320px;">
      <input type="text" name="service" class="form-control mb-2" placeholder="Service..." value="<?= htmlspecialchars($search_service) ?>">
      <input type="text" name="donateur" class="form-control mb-2" placeholder="Nom du client..." value="<?= htmlspecialchars($search_donateur) ?>">
      <input type="date" name="date_debut" class="form-control mb-2" value="<?= htmlspecialchars($search_date_debut) ?>">
      <input type="date" name="date_fin" class="form-control mb-3" value="<?= htmlspecialchars($search_date_fin) ?>">
      <button type="submit" class="btn btn-secondary w-100">Rechercher</button>
    </form>

    <button type="button" class="btn btn-outline-primary w-100" onclick="window.print()">
      Imprimer
    </button>
  </aside>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
