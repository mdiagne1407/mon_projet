<?php
session_start();
require_once "../config/database.php";

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM produits WHERE id=?");
$stmt->execute([$id]);

header("Location: products.php");
exit;