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

$errors = [];
$success = false;

// Vérifie si l'ID est présent
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID invalide.");
}

// Charger les données existantes
$stmt = $conn->prepare("SELECT * FROM depenses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$depense = $result->fetch_assoc();
if (!$depense) {
    die("Dépense introuvable.");
}

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_depense = trim($_POST['date_depense'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $montant = floatval($_POST['montant'] ?? 0);
    $devise = trim($_POST['devise'] ?? 'CDF');
    $categorie = trim($_POST['categorie'] ?? '');
    $mode_paiement = trim($_POST['mode_paiement'] ?? '');
    $beneficiaire = trim($_POST['beneficiaire'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // Vérification
    if (empty($date_depense)) $errors[] = "La date est requise.";
    if (empty($description)) $errors[] = "La description est requise.";
    if ($montant <= 0) $errors[] = "Le montant doit être supérieur à 0.";

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE depenses SET date_depense = ?, description = ?, montant = ?, devise = ?, categorie = ?, mode_paiement = ?, beneficiaire = ?, notes = ? WHERE id = ?");
        $stmt->bind_param("ssdsssssi", $date_depense, $description, $montant, $devise, $categorie, $mode_paiement, $beneficiaire, $notes, $id);
        if ($stmt->execute()) {
            $success = true;
            // Recharger les nouvelles données
            $depense = [
                'date_depense' => $date_depense,
                'description' => $description,
                'montant' => $montant,
                'devise' => $devise,
                'categorie' => $categorie,
                'mode_paiement' => $mode_paiement,
                'beneficiaire' => $beneficiaire,
                'notes' => $notes,
            ];
        } else {
            $errors[] = "Erreur lors de la mise à jour : " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une dépense</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h2>Modifier la Dépense</h2>

    <?php if ($success): ?>
        <div class="alert alert-success">Dépense modifiée avec succès.</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Date</label>
            <input type="date" name="date_depense" class="form-control" value="<?= htmlspecialchars($depense['date_depense']) ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Montant</label>
            <input type="number" step="0.01" name="montant" class="form-control" value="<?= htmlspecialchars($depense['montant']) ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control" value="<?= htmlspecialchars($depense['description']) ?>">
        </div>

        <div class="col-md-6">
            <label class="form-label">Devise</label>
            <select name="devise" class="form-select">
                <option value="CDF" <?= $depense['devise'] == 'CDF' ? 'selected' : '' ?>>CDF</option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Catégorie</label>
            <select name="categorie" class="form-select">
                <?php
                $cats = ['Loyer', 'Transport', 'Salaire', 'Électricité', 'Internet', 'Autres'];
                foreach ($cats as $cat) {
                    $selected = $depense['categorie'] == $cat ? 'selected' : '';
                    echo "<option value='$cat' $selected>$cat</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Mode de paiement</label>
            <select name="mode_paiement" class="form-select">
                <?php
                $modes = ['Espèces', 'Mobile Money', 'Virement bancaire', 'Chèque'];
                foreach ($modes as $mode) {
                    $selected = $depense['mode_paiement'] == $mode ? 'selected' : '';
                    echo "<option value='$mode' $selected>$mode</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Bénéficiaire</label>
            <input type="text" name="beneficiaire" class="form-control" value="<?= htmlspecialchars($depense['beneficiaire']) ?>">
        </div>

        <div class="col-md-12">
            <label class="form-label">Notes</label>
            <textarea name="notes" class="form-control"><?= htmlspecialchars($depense['notes']) ?></textarea>
        </div>

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Modifier</button>
            <a href="sorties.php" class="btn btn-secondary ms-2">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>
