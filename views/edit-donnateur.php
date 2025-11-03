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
$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID invalide.");
}

// Chargement des données existantes
$stmt = $conn->prepare("SELECT * FROM donnateur WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$donnateur = $result->fetch_assoc();

if (!$donnateur) {
    die("Donnateur non trouvé.");
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $numero_piece_identite = trim($_POST['numero_piece_identite']);
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);

    if (!empty($nom) && !empty($numero_piece_identite)) {
        // Requête UPDATE
        $stmt = $conn->prepare("UPDATE donnateur SET nom = ?, prenom = ?, numero_piece_identite = ?, telephone = ?, adresse = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $nom, $prenom, $numero_piece_identite, $telephone, $adresse, $id);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Donnateur mis à jour avec succès !</div>";
            // Recharge les données modifiées
            $donnateur = [
                'nom' => $nom,
                'prenom' => $prenom,
                'numero_piece_identite' => $numero_piece_identite,
                'telephone' => $telephone,
                'adresse' => $adresse
            ];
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
  <title>Modifier le Donnateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4">Modifier</h2>
  <?= $message ?>

  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label class="form-label">Nom *</label>
      <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($donnateur['nom']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Prénom</label>
      <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($donnateur['prenom']) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Numéro de pièce d'identité *</label>
      <input type="text" name="numero_piece_identite" class="form-control" value="<?= htmlspecialchars($donnateur['numero_piece_identite']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Téléphone</label>
      <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($donnateur['telephone']) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Adresse</label>
      <textarea name="adresse" class="form-control" rows="3"><?= htmlspecialchars($donnateur['adresse']) ?></textarea>
    </div>
    <div class="d-flex justify-content-between">
      <a href="client.php" class="btn btn-secondary">Retour</a>
      <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
