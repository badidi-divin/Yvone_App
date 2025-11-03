<?php
require('fpdf/fpdf.php');

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "yvone");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Création du PDF
$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);

// Titre
$pdf->Cell(0, 10, iconv("UTF-8", "windows-1252//IGNORE", "Liste des Demandeurs"), 0, 1, 'C');
$pdf->Ln(5);

// En-tête du tableau
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(40, 10, 'Nom', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Prenom', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'N Piece Identite', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Telephone', 1, 0, 'C', true);
$pdf->Cell(100, 10, 'Adresse', 1, 1, 'C', true);

// Données
$pdf->SetFont('Arial', '', 11);
$result = $conn->query("SELECT * FROM donnateur");

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(40, 10, iconv("UTF-8", "windows-1252//IGNORE", $row['nom']), 1);
    $pdf->Cell(40, 10, iconv("UTF-8", "windows-1252//IGNORE", $row['prenom']), 1);
    $pdf->Cell(50, 10, iconv("UTF-8", "windows-1252//IGNORE", $row['numero_piece_identite']), 1);
    $pdf->Cell(40, 10, iconv("UTF-8", "windows-1252//IGNORE", $row['telephone']), 1);
    $pdf->Cell(100, 10, iconv("UTF-8", "windows-1252//IGNORE", $row['adresse']), 1);
    $pdf->Ln();
}

$conn->close();
$pdf->Output('I', 'liste_donnateurs.pdf');
