<?php
require('fpdf/fpdf.php');

// Connexion à la base de données
$host = "localhost";
$user = "root";
$pass = "";
$db = "yvone";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Création du PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Titre
$pdf->Cell(0, 10, utf8_decode('Liste des services'), 0, 1, 'C');
$pdf->Ln(5);

// En-têtes de colonnes
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 200, 200);
$pdf->Cell(10, 10, '#', 1, 0, 'C', true);
$pdf->Cell(100, 10, 'Nom du service', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Montant (CDF)', 1, 1, 'C', true);

// Données
$pdf->SetFont('Arial', '', 12);
$sql = "SELECT * FROM service";
$result = $conn->query($sql);
$num = 1;
while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10, 10, $num++, 1, 0, 'C');
    $pdf->Cell(100, 10, utf8_decode($row['nom']), 1);
    $pdf->Cell(40, 10, number_format($row['montant'], 2, ',', ' ') . ' CDF', 1, 1, 'R');
}

// Sortie du PDF
$pdf->Output('I', 'liste_services.pdf');
?>
