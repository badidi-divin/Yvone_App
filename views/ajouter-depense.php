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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date_depense = trim($_POST['date_depense'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $montant = floatval($_POST['montant'] ?? 0);
    $devise = trim($_POST['devise'] ?? 'CDF');
    $categorie = trim($_POST['categorie'] ?? '');
    $mode_paiement = trim($_POST['mode_paiement'] ?? '');
    $beneficiaire = trim($_POST['beneficiaire'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $confirm_empty = trim($_POST['confirm_empty'] ?? '');

    // Vérification des champs obligatoires
    if (empty($date_depense)) $errors[] = "La date de la dépense est requise.";
    if (empty($description)) $errors[] = "La description est requise.";
    if ($montant <= 0) $errors[] = "Le montant doit être supérieur à 0.";

    // Total des versements
    $result_total_versements = $conn->query("SELECT SUM(montant) AS total FROM versement");
    $total_versements = $result_total_versements->fetch_assoc()['total'] ?? 0;

    // Total des dépenses
    $result_total_depenses = $conn->query("SELECT SUM(montant) AS total FROM depenses");
    $total_depenses = $result_total_depenses->fetch_assoc()['total'] ?? 0;

    // Solde restant
    $reste_en_caisse = $total_versements - $total_depenses;

    // Vérifications du solde
    if ($montant > $reste_en_caisse) {
        $errors[] = "Le montant de la dépense dépasse le solde disponible en caisse. Solde disponible : " . number_format($reste_en_caisse, 2) . " $devise";
    } elseif ($montant == $reste_en_caisse && $confirm_empty !== 'oui') {
        $errors[] = "Cette dépense va vider totalement la caisse. Veuillez confirmer dans le champ prévu à cet effet.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO depenses (date_depense, description, montant, devise, categorie, mode_paiement, beneficiaire, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsssss", $date_depense, $description, $montant, $devise, $categorie, $mode_paiement, $beneficiaire, $notes);

        if ($stmt->execute()) {
            $success = true;
            $date_depense = $description = $montant = $devise = $categorie = $mode_paiement = $beneficiaire = $notes = '';
        } else {
            $errors[] = "Erreur lors de l'enregistrement : " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une dépense</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h2>Ajouter une Dépense</h2>

    <?php if ($success): ?>
        <div class="alert alert-success">Dépense enregistrée avec succès.</div>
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
            <label for="date_depense" class="form-label">Date</label>
            <input type="date" id="date_depense" name="date_depense" class="form-control" required 
                   value="<?= htmlspecialchars($date_depense ?? date('Y-m-d')) ?>">
        </div>

        <div class="col-md-6">
            <label for="montant" class="form-label">Montant</label>
            <input type="number" step="0.01" name="montant" class="form-control" required 
                   value="<?= htmlspecialchars($montant ?? '') ?>">
        </div>

        <div class="col-md-6">
            <label for="description" class="form-label">Description</label>
            <input type="text" name="description" class="form-control" required 
                   value="<?= htmlspecialchars($description ?? '') ?>">
        </div>

        <div class="col-md-6">
            <label for="devise" class="form-label">Devise</label>
            <select name="devise" class="form-select" required>
                <option value="CDF" <?= (isset($devise) && $devise == 'CDF') ? 'selected' : '' ?>>CDF (Franc Congolais)</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="categorie" class="form-label">Catégorie</label>
            <select name="categorie" class="form-select">
                <option value="">-- Choisir --</option>
                <option value="Loyer" <?= (isset($categorie) && $categorie == 'Loyer') ? 'selected' : '' ?>>Loyer</option>
                <option value="Transport" <?= (isset($categorie) && $categorie == 'Transport') ? 'selected' : '' ?>>Transport</option>
                <option value="Salaire" <?= (isset($categorie) && $categorie == 'Salaire') ? 'selected' : '' ?>>Salaire</option>
                <option value="Électricité" <?= (isset($categorie) && $categorie == 'Électricité') ? 'selected' : '' ?>>Électricité</option>
                <option value="Internet" <?= (isset($categorie) && $categorie == 'Internet') ? 'selected' : '' ?>>Internet</option>
                <option value="Autres" <?= (isset($categorie) && $categorie == 'Autres') ? 'selected' : '' ?>>Autres</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="mode_paiement" class="form-label">Mode de paiement</label>
            <select name="mode_paiement" class="form-select">
                <option value="">-- Choisir --</option>
                <option value="Espèces" <?= (isset($mode_paiement) && $mode_paiement == 'Espèces') ? 'selected' : '' ?>>Espèces</option>
                <option value="Mobile Money" <?= (isset($mode_paiement) && $mode_paiement == 'Mobile Money') ? 'selected' : '' ?>>Mobile Money</option>
                <option value="Virement bancaire" <?= (isset($mode_paiement) && $mode_paiement == 'Virement bancaire') ? 'selected' : '' ?>>Virement bancaire</option>
                <option value="Chèque" <?= (isset($mode_paiement) && $mode_paiement == 'Chèque') ? 'selected' : '' ?>>Chèque</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="beneficiaire" class="form-label">Bénéficiaire</label>
            <input type="text" name="beneficiaire" class="form-control" placeholder="Nom du fournisseur ou employé"
                   value="<?= htmlspecialchars($beneficiaire ?? '') ?>">
        </div>

        <div class="col-md-12">
            <label for="notes" class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="2" 
                      placeholder="Informations supplémentaires"><?= htmlspecialchars($notes ?? '') ?></textarea>
        </div>
            <input type="text" name="confirm_empty" value="oui" hidden>
        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-danger">Enregistrer la dépense</button>
            <a href="sorties.php" class="btn btn-secondary ms-2">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>
