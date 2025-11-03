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

$versement_id = $_GET['id'] ?? null;
$errors = [];
$success = false;

// Charger les listes déroulantes
$donateurs = $conn->query("SELECT id, nom FROM donnateur ORDER BY nom");
$services = $conn->query("SELECT id, nom, montant FROM service ORDER BY nom");

// Charger les infos du versement s’il existe
if ($versement_id && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $conn->prepare("SELECT * FROM versement WHERE id = ?");
    $stmt->bind_param("i", $versement_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $versement = $result->fetch_assoc();

    if ($versement) {
        $numeropiece = $versement['numeropiece'];
        $date_versement = $versement['date_versement'];
        $donnateur_id = $versement['donnateur_id'];
        $service_id = $versement['service_id'];
        $montant = $versement['montant'];
        $devise = $versement['devise'];
    } else {
        $errors[] = "Versement introuvable.";
    }
    $stmt->close();
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numeropiece = trim($_POST['numeropiece'] ?? '');
    $date_versement = trim($_POST['date_versement'] ?? '');
    $donnateur_id = $_POST['donnateur_id'] ?? '';
    $service_id = $_POST['service_id'] ?? '';
    $montant = $_POST['montant'] ?? '';
    $devise = trim($_POST['devise'] ?? '');

    if (empty($numeropiece)) $errors[] = "Le numéro de pièce est requis.";
    if (empty($date_versement)) $errors[] = "La date du versement est requise.";
    if (empty($donnateur_id)) $errors[] = "Le donneur est requis.";
    if (empty($service_id)) $errors[] = "Le service est requis.";
    if (!is_numeric($montant) || $montant <= 0) $errors[] = "Le montant doit être un nombre positif.";
    if (empty($devise)) $errors[] = "La devise est requise.";

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE versement SET numeropiece=?, date_versement=?, donnateur_id=?, service_id=?, montant=?, devise=? WHERE id=?");
        $stmt->bind_param("ssiiisi", $numeropiece, $date_versement, $donnateur_id, $service_id, $montant, $devise, $versement_id);
        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = "Erreur lors de la mise à jour : " . $stmt->error;
        }
        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Ajouter un Versement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container py-4">
  <h2>Editer un Versement</h2>

  <?php if ($success): ?>
    <div class="alert alert-success">Versement ajouté avec succès.</div>
  <?php endif; ?>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="POST" class="row g-3">

    <div class="col-md-6">
      <label for="numeropiece" class="form-label">N° Pièce</label>
      <input type="text" id="numeropiece" name="numeropiece" class="form-control" value="<?= htmlspecialchars($numeropiece ?? '') ?>" required>
    </div>

    <div class="col-md-6">
      <label for="date_versement" class="form-label">Date du versement</label>
      <input type="date" id="date_versement" name="date_versement" class="form-control" value="<?= htmlspecialchars($date_versement ?? '') ?>" required>
    </div>

    <div class="col-md-6">
      <label for="donnateur_id" class="form-label">Demandeur</label>
      <select id="donnateur_id" name="donnateur_id" class="form-select" required>
        <option value="">-- Sélectionner --</option>
        <?php
        // On doit refaire la requête car on a consommé le résultat avant
        $donateurs = $conn->query("SELECT id, nom FROM donnateur ORDER BY nom");
        while ($row = $donateurs->fetch_assoc()):
        ?>
          <option value="<?= $row['id'] ?>" <?= (isset($donnateur_id) && $donnateur_id == $row['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($row['nom']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="col-md-6">
      <label for="service_id" class="form-label">Service</label>
      <select id="service_id" name="service_id" class="form-select" required>
        <option value="">-- Sélectionner --</option>
        <?php
        // On refait aussi la requête des services
        $services = $conn->query("SELECT id, nom, montant FROM service ORDER BY nom");
        while ($row = $services->fetch_assoc()):
        ?>
          <option value="<?= $row['id'] ?>" data-montant="<?= $row['montant'] ?>" <?= (isset($service_id) && $service_id == $row['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($row['nom']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="col-md-6">
      <label for="montant" class="form-label">Montant</label>
      <input type="number" step="0.01" min="0" id="montant" name="montant" class="form-control" value="<?= htmlspecialchars($montant ?? '') ?>" required>
    </div>

    <div class="col-md-6">
      <label for="devise" class="form-label">Devise</label>
      <input type="text" id="devise" name="devise" class="form-control" maxlength="3" placeholder="Ex: USD, CDF" value="CDF" value="<?= htmlspecialchars($devise ?? '') ?>" required>
    </div>
    <div class="col-12 mt-3">
        <button type="submit" class="btn btn-warning">Modifier</button>
        <a href="entrees.php" class="btn btn-secondary ms-2">Annuler</a>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const selectService = document.getElementById('service_id');
  const inputMontant = document.getElementById('montant');

  function majMontant() {
    const selectedOption = selectService.options[selectService.selectedIndex];
    if (selectedOption && selectedOption.dataset.montant) {
      inputMontant.value = selectedOption.dataset.montant;
    } else {
      inputMontant.value = ''; // reset si aucun service sélectionné
    }
  }

  selectService.addEventListener('change', majMontant);

  // Mise à jour initiale au chargement
  majMontant();
});
</script>

</body>
</html>
