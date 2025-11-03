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
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$mouvement = [
    'date_mouvement' => date('Y-m-d'),
    'libelle' => '',
    'type_mouvement' => '',
    'service' => '',
    'montant' => '',
];

// Récupération des données existantes pour édition
if ($id > 0) {
    $result = $conn->query("SELECT * FROM mouvements WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $mouvement = $result->fetch_assoc();
    } else {
        $message = "<div class='alert alert-warning'>Aucun mouvement trouvé avec cet ID.</div>";
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_mouvement = $_POST['date_mouvement'];
    $libelle = $conn->real_escape_string($_POST['libelle']);
    $type_mouvement = $_POST['type_mouvement'];
    $service = $conn->real_escape_string($_POST['service']);
    $montant = floatval($_POST['montant']);

    if ($id > 0) {
        // Mise à jour
        $sql = "UPDATE mouvements SET 
                date_mouvement = '$date_mouvement',
                libelle = '$libelle',
                type_mouvement = '$type_mouvement',
                service = '$service',
                montant = '$montant'
                WHERE id = $id";
        if ($conn->query($sql)) {
            $message = "<div class='alert alert-success'>Mouvement mis à jour avec succès !</div>";
        } else {
            $message = "<div class='alert alert-danger'>Erreur de mise à jour : " . $conn->error . "</div>";
        }
    } else {
        // Insertion
        $sql = "INSERT INTO mouvements (date_mouvement, libelle, type_mouvement, service, montant)
                VALUES ('$date_mouvement', '$libelle', '$type_mouvement', '$service', '$montant')";
        if ($conn->query($sql)) {
            $message = "<div class='alert alert-success'>Mouvement ajouté avec succès !</div>";
        } else {
            $message = "<div class='alert alert-danger'>Erreur : " . $conn->error . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= $id > 0 ? 'Modifier' : 'Ajouter' ?> un Mouvement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h2 class="mb-4"><?= $id > 0 ? 'Modifier' : 'Ajouter' ?> un Mouvement</h2>
  <?= $message ?>

  <form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label for="date_mouvement" class="form-label">Date</label>
      <input type="date" name="date_mouvement" id="date_mouvement" class="form-control" required value="<?= $mouvement['date_mouvement'] ?>">
    </div>
    <div class="mb-3">
      <label for="libelle" class="form-label">Libellé</label>
      <input type="text" name="libelle" id="libelle" class="form-control" required value="<?= htmlspecialchars($mouvement['libelle']) ?>">
    </div>
    <div class="mb-3">
      <label for="type_mouvement" class="form-label">Type de mouvement</label>
      <select name="type_mouvement" id="type_mouvement" class="form-select" required>
        <option value="">-- Sélectionner --</option>
        <option value="Recette" <?= $mouvement['type_mouvement'] == 'Recette' ? 'selected' : '' ?>>Recette</option>
        <option value="Dépense" <?= $mouvement['type_mouvement'] == 'Dépense' ? 'selected' : '' ?>>Dépense</option>
      </select>
    </div>
    <div class="mb-3">
      <label for="service" class="form-label">Service</label>
      <select name="service" id="service" class="form-select" required>
        <option value="">-- Sélectionner un service --</option>
        <?php
        $services = [
          "État civil", "Urbanisme","Habitat","Affaire social","Budget","Culture et art","Energie","Hygiène","Economie","Decentralisation","Developpement rural et communautaire","Droits Humains","Tourisme","Travaux public","Engins sans Moteurs","Genre familles et enfant", "Industrie","Transport","ONEM","Fonction Public","DGM","ANR","PMA","Contentieux Juridique","Commerce extérieur","Population"];
        foreach ($services as $srv) {
          $selected = ($srv == $mouvement['service']) ? "selected" : "";
          echo "<option value=\"$srv\" $selected>$srv</option>";
        }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label for="montant" class="form-label">Montant (CDF)</label>
      <input type="number" name="montant" id="montant" class="form-control" required min="0" value="<?= $mouvement['montant'] ?>">
    </div>
    <div class="d-flex justify-content-between">
      <a href="entrees.php" class="btn btn-secondary">Retour</a>
      <button type="submit" class="btn btn-primary"><?= $id > 0 ? 'Mettre à jour' : 'Enregistrer' ?></button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
