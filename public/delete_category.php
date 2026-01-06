<?php
session_start();
require_once "../config/database.php";

$id = $_GET['id'];

// Vérifier produits liés
$stmt = $pdo->prepare("SELECT COUNT(*) FROM produits WHERE categorie_id=?");
$stmt->execute([$id]);
$count = $stmt->fetchColumn();

if ($count > 0) {
    die("Suppression impossible : produits associés");
}

$stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
$stmt->execute([$id]);

header("Location: categories.php");
exit;