<?php
// bon_sortie_caisse.php

session_start();
require_once '../controllers/convertir_nombre_en_lettres.php'; // Si cette fonction existe
$host = "localhost";
$user = "root";
$pass = "";
$db = "yvone";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID de dépense invalide.");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM depenses WHERE id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    die("Dépense introuvable.");
}

$row = $result->fetch_assoc();
$montant_lettres = function_exists('nombreEnLettres') ? nombreEnLettres($row['montant']) : "";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bon de Sortie Caisse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 40px; }
        .recu-container { border: 1px solid #ccc; padding: 30px; max-width: 800px; margin: auto; }
        .recu-header { text-align: center; position: relative; }
        .recu-header img { position: absolute; top: 0; left: 0; width: 100px; }
        .recu-title { font-size: 24px; font-weight: bold; margin-bottom: 20px; }
        .recu-content { margin-top: 20px; }
        .signature { margin-top: 60px; }
        .text-label { font-weight: bold; }
    </style>
</head>
<body onload="window.print()">

<div class="recu-container">
    <div class="recu-header">
        <img src="./logo.png" alt="Logo">
        <div class="recu-title">BON DE SORTIE DE CAISSE</div>
        <div><?= date('d/m/Y', strtotime($row['date_depense'])) ?></div>
    </div>

    <div class="recu-content mt-4">
        <p><span class="text-label">Numéro de pièce :</span> D-<?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?></p>
        <p><span class="text-label">Bénéficiaire :</span> <?= htmlspecialchars($row['beneficiaire']) ?></p>
        <p><span class="text-label">Description :</span> <?= htmlspecialchars($row['description']) ?></p>
        <p><span class="text-label">Catégorie :</span> <?= htmlspecialchars($row['categorie']) ?></p>
        <p><span class="text-label">Mode de paiement :</span> <?= htmlspecialchars($row['mode_paiement']) ?></p>
        <p><span class="text-label">Montant :</span> <?= number_format($row['montant'], 2, ',', '.') . ' ' . $row['devise'] ?></p>
        <?php if ($montant_lettres): ?>
            <p><span class="text-label">Montant en lettres :</span> <?= ucfirst($montant_lettres) . ' Franc Congolais' ?></p>
        <?php endif; ?>
        <?php if (!empty($row['notes'])): ?>
            <p><span class="text-label">Notes :</span> <?= nl2br(htmlspecialchars($row['notes'])) ?></p>
        <?php endif; ?>
    </div>

    <div class="signature d-flex justify-content-between mt-5">
        <div>
            <p><strong>Signature du bénéficiaire</strong></p>
            <p>__________________________</p>
        </div>
        <div>
            <p><strong>Signature de la caisse</strong></p>
            <p>__________________________</p>
        </div>
    </div>

    <div class="text-end mt-3">
        <p>Fait à Kinshasa, le <?= date('d/m/Y') ?></p>
    </div>
</div>

</body>
</html>
