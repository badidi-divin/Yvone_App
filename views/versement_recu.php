<?php
// ../controllers/versement_recu.php

session_start();
require_once '../controllers/convertir_nombre_en_lettres.php'; // Si vous avez cette fonction
$host = "localhost";
$user = "root";
$pass = "";
$db = "yvone";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID invalide.");
}

$id = intval($_GET['id']);

$sql = "SELECT v.*, d.nom AS nom_donnateur, s.nom AS service_nom 
        FROM versement v 
        LEFT JOIN donnateur d ON v.donnateur_id = d.id 
        LEFT JOIN service s ON v.service_id = s.id 
        WHERE v.id = $id";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Versement introuvable.");
}

$row = $result->fetch_assoc();
$montant_lettres = function_exists('nombreEnLettres') ? nombreEnLettres($row['montant']) : "";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Versement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 40px; }
        .recu-container { border: 1px solid #ccc; padding: 30px; max-width: 800px; margin: auto; }
        .recu-header { text-align: center; position: relative; }
        .recu-header img { position: absolute; top: 0; left: 0; width: 100px; }
        .recu-title { font-size: 24px; font-weight: bold; margin-bottom: 20px; }
        .recu-content { margin-top: 20px; }
        .signature { margin-top: 60px; text-align: right; }
        .btn-print { margin-top: 20px; text-align: center; }
        .text-label { font-weight: bold; }
    </style>
</head>
<body onload="window.print()">

<div class="recu-container">
    <div class="recu-header">
        <img src="./logo.png" alt="Logo">
        <div class="recu-title">REÇU DE VERSEMENT</div>
        <div><?= date('d/m/Y', strtotime($row['date_versement'])) ?></div>
    </div>

    <div class="recu-content mt-4">
        <p><span class="text-label">Numéro de pièce :</span> <?= htmlspecialchars($row['numeropiece']) ?></p>
        <p><span class="text-label">Nom du donneur :</span> <?= htmlspecialchars($row['nom_donnateur']) ?></p>
        <p><span class="text-label">Service concerné :</span> <?= htmlspecialchars($row['service_nom']) ?></p>
        <p><span class="text-label">Montant :</span> <?= number_format($row['montant'], 2, ',', '.') . ' ' . $row['devise'] ?></p>
        <?php if ($montant_lettres): ?>
            <p><span class="text-label">Montant en lettres :</span> <?= ucfirst($montant_lettres) . 'Franc Congolais' ?></p>
        <?php endif; ?>
        <p><span class="text-label">Date :</span> <?= date('d F Y', strtotime($row['date_versement'])) ?></p>
    </div>

    <div class="signature">
        <p>Fait à Kinshasa, le <?= date('d/m/Y') ?></p>
        <p><strong>Signature :</strong> ____________________________</p>
        <p><strong>Nom du responsable</strong></p>
    </div>
</div>

</body>
</html>
