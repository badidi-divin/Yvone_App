<?php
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
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $numero_piece_identite = trim($_POST['numero_piece_identite']);
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);

    if (!empty($nom) && !empty($numero_piece_identite)) {
        // Requête préparée
        $stmt = $conn->prepare("INSERT INTO donnateur (nom, prenom, numero_piece_identite, telephone, adresse) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nom, $prenom, $numero_piece_identite, $telephone, $adresse);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Donnateur ajouté avec succès !</div>";
        } else {
            $message = "<div class='alert alert-danger'>Erreur : " . $conn->error . "</div>";
        }

        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>Les champs obligatoires (*) doivent être remplis.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un Donnateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Ajouter</h2>
  <?= $message ?>

  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Nom *</label>
      <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Prénom</label>
      <input type="text" name="prenom" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Numéro de pièce d'identité *</label>
      <input type="text" name="numero_piece_identite" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Téléphone</label>
      <input type="text" name="telephone" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Adresse</label>
      <textarea name="adresse" class="form-control" rows="3"></textarea>
    </div>
    <div class="d-flex justify-content-between">
      <a href="client.php" class="btn btn-secondary">Retour</a>
      <button type="submit" class="btn btn-success">Enregistrer</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
