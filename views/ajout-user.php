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
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['mdp']; // Sécurisation du mot de passe
    $role = $conn->real_escape_string($_POST['role']);

    $sql = "INSERT INTO user (username, mdp, role) VALUES ('$username', '$password', '$role')";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>Utilisateur ajouté avec succès !</div>";
    } else {
        $message = "<div class='alert alert-danger'>Erreur : " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un Mouvement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Ajouter un Utilisateur</h2>
  <?= $message ?>

  <form method="POST" class="card p-4 shadow-sm">
  <div class="mb-3">
    <label for="#" class="form-label">Nom d'utilisateur</label>
    <input type="text" name="username" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="#" class="form-label">Mot de passe</label>
    <input type="password" name="mdp" class="form-control" required>
  </div>
  <div class="mb-3">
    <label for="#" class="form-label">Role</label>
    <select name="role" class="form-select" required>
      <option value="">-- Sélectionner --</option>
      <option value="Administrateur">Administrateur</option>
      <option value="utilisateur">utilisateur</option>
    </select>
  </div>

  <div class="d-flex justify-content-between">
    <a href="utilisateurs.php" class="btn btn-secondary">Retour</a>
    <button type="submit" class="btn btn-success">Enregistrer</button>
  </div>
</form>

<!-- Script pour afficher/masquer le champ service -->


</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
