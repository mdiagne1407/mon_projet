<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$cat_id = $_GET['id'] ?? null;

// Récupérer la catégorie
$stmtCat = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmtCat->execute([$cat_id]);
$category = $stmtCat->fetch();

if (!$category) {
    header("Location: categories.php");
    exit;
}

// Récupérer les produits de cette catégorie
$stmtProd = $pdo->prepare("SELECT * FROM produits WHERE categorie_id = ? ORDER BY name ASC");
$stmtProd->execute([$cat_id]);
$products = $stmtProd->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collection <?= htmlspecialchars($category['name']) ?> | Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-soft: #F9E4B7;
            --dark-bg: #0A0A0A;
            --dark-surface: #161616;
            --text-muted: #888;
            --danger: #e74c3c;
            --success: #2ecc71;
        }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* --- Header Section --- */
        .category-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .category-header span {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 0.8rem;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            margin: 10px 0;
            color: #fff;
        }

        .cat-description {
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            font-style: italic;
        }

        /* --- Table Styling --- */
        .table-wrapper {
            background: var(--dark-surface);
            border: 1px solid #222;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: rgba(212, 175, 55, 0.05);
            padding: 20px 15px;
            color: var(--gold);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            border-bottom: 1px solid #333;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid #222;
            font-size: 0.9rem;
        }

        .price-cell {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--gold-soft);
            font-size: 1.1rem;
        }

        .stock-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .stock-in { background: rgba(46, 204, 113, 0.1); color: var(--success); }
        .stock-out { background: rgba(231, 76, 60, 0.1); color: var(--danger); }

        /* --- Buttons --- */
        .btn {
            text-decoration: none;
            padding: 8px 15px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            transition: 0.3s;
            border-radius: 2px;
            display: inline-block;
        }

        .btn-edit {
            border: 1px solid var(--gold);
            color: var(--gold);
            margin-right: 5px;
        }

        .btn-edit:hover {
            background: var(--gold);
            color: #000;
        }

        .btn-delete {
            border: 1px solid #444;
            color: #777;
        }

        .btn-delete:hover {
            border-color: var(--danger);
            color: var(--danger);
        }

        .empty-state {
            padding: 60px;
            text-align: center;
            color: var(--text-muted);
            font-style: italic;
        }

        .link-back {
            display: inline-block;
            margin-top: 30px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .link-back:hover {
            color: var(--gold);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="category-header">
        <span>Collection privée</span>
        <h2><?= htmlspecialchars($category['name']) ?></h2>
        <?php if ($category['description']): ?>
            <p class="cat-description"><?= htmlspecialchars($category['description']) ?></p>
        <?php endif; ?>
    </div>

    <div class="table-wrapper">
        <?php if (count($products) === 0): ?>
            <div class="empty-state">
                <p>Aucune pièce d'exception n'est actuellement référencée dans cette collection.</p>
                <a href="add_product.php" class="btn btn-edit" style="margin-top: 15px;">+ Ajouter un produit</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Désignation</th>
                        <th>Description</th>
                        <th>Prix</th>
                        <th style="text-align:center;">Stock</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td style="font-weight: 600;"><?= htmlspecialchars($p['name']) ?></td>
                        <td style="color: var(--text-muted); font-size: 0.85rem;">
                            <?= mb_strimwidth(htmlspecialchars($p['description']), 0, 50, "...") ?>
                        </td>
                        <td class="price-cell"><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</td>
                        <td style="text-align:center;">
                            <span class="stock-badge <?= $p['quantite'] > 0 ? 'stock-in' : 'stock-out' ?>">
                                <?= $p['quantite'] ?>
                            </span>
                        </td>
                        <td style="text-align:right;">
                            <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-edit">Modifier</a>
                            <a href="delete_product.php?id=<?= $p['id'] ?>" 
                               class="btn btn-delete"
                               onclick="return confirm('Supprimer ce produit ?')">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <a href="categories.php" class="link-back">⬅ Retour aux catégories</a>
</div>

</body>
</html>