<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Récupération des statistiques
$totalProduits = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$stockTotal = $pdo->query("SELECT SUM(quantite) FROM produits")->fetchColumn();
$ruptureStock = $pdo->query("SELECT COUNT(*) FROM produits WHERE quantite = 0")->fetchColumn();
$nbCat = $totalCategories; // Utilisation de la variable déjà récupérée
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Premium | Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-dark: #A68A2D;
            --dark-bg: #0A0A0A;
            --dark-surface: #161616;
            --danger: #ff4d4d;
        }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* --- Header --- */
        .dashboard-header {
            text-align: center;
            padding: 40px 0;
            border-bottom: 1px solid #222;
            margin-bottom: 40px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--gold);
            margin: 0;
        }

        .dashboard-role {
            color: #888;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 0.8rem;
            margin-top: 10px;
        }

        /* --- Stats Grid --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--dark-surface);
            padding: 30px;
            border-radius: 4px;
            text-align: center;
            border: 1px solid #222;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--gold);
        }

        .stat-card h3 {
            font-size: 2.5rem;
            color: var(--gold);
            margin: 0;
            font-family: 'Playfair Display', serif;
        }

        .stat-card p {
            color: #888;
            margin: 5px 0 0;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .stat-danger h3 {
            color: var(--danger);
        }

        /* --- Action Grid --- */
        .dashboard-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .action-card {
            text-decoration: none;
            background: transparent;
            border: 1px solid var(--gold);
            padding: 25px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            color: var(--gold);
        }

        .action-card h4 {
            margin: 0;
            font-weight: 400;
            letter-spacing: 1px;
        }

        .action-card:hover {
            background: var(--gold);
            color: #000;
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
        }

        .action-card.red {
            border-color: #444;
            color: #888;
        }

        .action-card.red:hover {
            background: var(--danger);
            border-color: var(--danger);
            color: #fff;
        }

        .btn-add-main {
            grid-column: 1 / -1;
            background: var(--gold);
            color: #000;
            padding: 20px;
            text-align: center;
            text-decoration: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            transition: 0.3s;
        }

        .btn-add-main:hover {
            background: #fff;
        }

        .error-msg {
            grid-column: 1 / -1;
            color: var(--danger);
            text-align: center;
            padding: 15px;
            background: rgba(255, 77, 77, 0.1);
            border: 1px solid var(--danger);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="dashboard-header">
        <h2>Espace Privé</h2>
        <p class="dashboard-role"><?= htmlspecialchars($_SESSION['username']) ?> — <?= htmlspecialchars($_SESSION['role']) ?></p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3><?= $totalProduits ?></h3>
            <p>Produits</p>
        </div>

        <div class="stat-card">
            <h3><?= $totalCategories ?></h3>
            <p>Catégories</p>
        </div>

        <div class="stat-card">
            <h3><?= $stockTotal ?? 0 ?></h3>
            <p>Unités en Stock</p>
        </div>

        <div class="stat-card <?= $ruptureStock > 0 ? 'stat-danger' : '' ?>">
            <h3><?= $ruptureStock ?></h3>
            <p>En Rupture</p>
        </div>
    </div>

    <div class="dashboard-actions">

        <?php if ($nbCat > 0): ?>
            <a href="add_product.php" class="btn-add-main">
                + Ajouter un nouveau produit
            </a>
        <?php else: ?>
            <div class="error-msg">
                ⚠ Attention : Vous devez configurer au moins une catégorie avant d'ajouter des produits.
            </div>
        <?php endif; ?>

        <a href="products.php" class="action-card">
            <h4>📦 Inventaire</h4>
        </a>

        <a href="categories.php" class="action-card">
            <h4>📂 Catégories</h4>
        </a>

        <a href="../index.php" class="action-card">
            <h4>👁 Voir la boutique</h4>
        </a>

        <a href="logout.php" class="action-card red">
            <h4>🚪 Déconnexion</h4>
        </a>
    </div>

</div>

</body>
</html>