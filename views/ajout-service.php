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

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $conn->real_escape_string($_POST['nom']);
    $montant = floatval($_POST['montant']);

    $sql = "INSERT INTO service (nom, montant) VALUES ('$nom', '$montant')";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>Service ajouté avec succès !</div>";
    } else {
        $message = "<div class='alert alert-danger'>Erreur : " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un Service</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Ajouter un Service</h2>
  <?= $message ?>

  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Nom du service</label>
      <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Montant</label>
      <input type="number" name="montant" step="0.01" class="form-control" required>
    </div>
    <div class="d-flex justify-content-between">
      <a href="service.php" class="btn btn-secondary">Retour</a>
      <button type="submit" class="btn btn-success">Enregistrer</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
