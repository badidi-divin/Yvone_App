<?php
session_start();
// Connexion à la base de données
$host = "localhost";
$user = "root";
$pass = "";
$db = "yvone";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$message = "";

// Vérifie que l'ID est fourni
if (!isset($_GET['id'])) {
    die("ID de service non fourni.");
}
$id = intval($_GET['id']);

// Récupération des données actuelles
$sql_select = "SELECT * FROM service WHERE id = $id";
$result = $conn->query($sql_select);
if ($result->num_rows !== 1) {
    die("Service non trouvé.");
}
$service = $result->fetch_assoc();

// Traitement du formulaire de mise à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $conn->real_escape_string($_POST['nom']);
    $montant = floatval($_POST['montant']);

    $sql_update = "UPDATE service SET nom = '$nom', montant = '$montant' WHERE id = $id";

    if ($conn->query($sql_update)) {
        $message = "<div class='alert alert-success'>Service mis à jour avec succès !</div>";
        // Recharger les données mises à jour
        $service['nom'] = $nom;
        $service['montant'] = $montant;
    } else {
        $message = "<div class='alert alert-danger'>Erreur : " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier un Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Modifier le Service</h2>
  <?= $message ?>

  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Nom du service</label>
      <input type="text" name="nom" value="<?= htmlspecialchars($service['nom']) ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Montant</label>
      <input type="number" name="montant" step="0.01" value="<?= htmlspecialchars($service['montant']) ?>" class="form-control" required>
    </div>
    <div class="d-flex justify-content-between">
      <a href="service.php" class="btn btn-secondary">Retour</a>
      <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
