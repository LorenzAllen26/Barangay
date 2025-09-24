<?php
session_start();
include '../db.php';
require '../fpdf.php'; // Ensure fpdf.php is in parent folder
if (!isset($_SESSION['admin_id'])) header('Location: login.php');

$id = $_GET['id'];

// Fetch request details
$stmt = $pdo->prepare("SELECT r.*, u.full_name, u.address FROM requests r JOIN users u ON r.user_id = u.id WHERE r.id = ?");
$stmt->execute([$id]);
$req = $stmt->fetch();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(40, 10, 'Barangay Clearance');
$pdf->Ln(20);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'To Whom It May Concern:');
$pdf->Ln();
$pdf->Cell(40, 10, 'This certifies that ' . $req['full_name'] . ' residing at ' . $req['address'] . ' is cleared for ' . $req['purpose'] . '.');
$pdf->Ln();
$pdf->Cell(40, 10, 'Issued on: ' . date('Y-m-d'));
$pdf->Output('D', 'clearance_' . $id . '.pdf'); // Download as PDF
?>