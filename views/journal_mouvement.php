<?php
require('fpdf/fpdf.php');

// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "yvone");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Assurez-vous que l'encodage utilisé est UTF-8 (pour accepter les accents)
$conn->set_charset('utf8mb4');

// Récupération du type
$type = $_GET['type'] ?? 'tous';

// Requête SQL
$sql = "SELECT * FROM mouvements";
if ($type != 'tous') {
    $type = $conn->real_escape_string($type);
    $sql .= " WHERE type_mouvement = '$type'";
}
$sql .= " ORDER BY date_mouvement DESC";

// Résultat
$result = $conn->query($sql);

// PDF personnalisé
class PDF extends FPDF {
    function Header() {
        // Logo réduit
        $this->Image('logo.png', 135, 6, 25); // Centré (A4 paysage = 297mm de large)
        $this->Ln(20);
        
        // Titre principal
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, utf8_decode('Maison Communale de LIMETE'), 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer() {
        // Signature du bourgmestre
        $this->SetY(-30);
        $this->SetFont('Arial', '', 11);
        $this->Cell(0, 10, utf8_decode('Fait à Limete, le ' . date('d/m/Y')), 0, 1, 'R');
        $this->Cell(0, 10, 'Le Bourgmestre', 0, 1, 'R');
        $this->Cell(0, 10, '_______________________', 0, 0, 'R');
    }
}

// Création PDF
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddPage();

// Sous-titre
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Journal des Mouvements - ' . ucfirst($type), 0, 1, 'C');
$pdf->Ln(3);

// En-têtes tableau
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(30, 10, 'Date', 1, 0, 'C', true);
$pdf->Cell(70, 10, 'Libelle', 1, 0, 'C', true);
$pdf->Cell(35, 10, 'Type', 1, 0, 'C', true);
$pdf->Cell(60, 10, 'Service', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Montant (CDF)', 1, 1, 'C', true);

// Données + total
$pdf->SetFont('Arial', '', 10);
$total = 0;

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(30, 8, date('d/m/Y', strtotime($row['date_mouvement'])), 1);
    $pdf->Cell(70, 8, utf8_decode($row['libelle']), 1);
    $pdf->Cell(35, 8, $row['type_mouvement'], 1);
    $pdf->Cell(60, 8, utf8_decode($row['service']), 1);
    $pdf->Cell(40, 8, number_format($row['montant'], 2, ',', ' '), 1, 1, 'R');
    $total += $row['montant'];
}

// Total général
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(195, 10, 'TOTAL', 1, 0, 'R');
$pdf->Cell(40, 10, number_format($total, 2, ',', ' ') . ' CDF', 1, 1, 'R');

// Export
$pdf->Output('I', 'journal_mouvement.pdf');
