<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("
    SELECT p.*, c.name AS categorie
    FROM produits p
    JOIN categories c ON p.categorie_id = c.id
    ORDER BY p.id DESC
");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Inventaire | Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-hover: #F9E4B7;
            --dark-bg: #0A0A0A;
            --dark-surface: #161616;
            --text-gray: #A0A0A0;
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

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            border-bottom: 1px solid #222;
            padding-bottom: 20px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold);
            margin: 0;
        }

        /* --- Table Style --- */
        .table-wrapper {
            background: var(--dark-surface);
            border-radius: 4px;
            border: 1px solid #222;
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
            padding: 18px 15px;
            color: var(--gold);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            border-bottom: 1px solid #333;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #222;
            font-size: 0.9rem;
            color: #eee;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        /* --- Status & Badges --- */
        .stock-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stock-ok { background: rgba(46, 204, 113, 0.1); color: var(--success); }
        .stock-empty { background: rgba(231, 76, 60, 0.1); color: var(--danger); }

        /* --- Boutons --- */
        .btn {
            text-decoration: none;
            padding: 8px 16px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            border-radius: 2px;
            display: inline-block;
        }

        .btn-add {
            background: var(--gold);
            color: #000;
            border: 1px solid var(--gold);
        }

        .btn-add:hover {
            background: transparent;
            color: var(--gold);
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
            color: #888;
        }

        .btn-delete:hover {
            border-color: var(--danger);
            color: var(--danger);
            background: rgba(231, 76, 60, 0.05);
        }

        .link-back {
            display: inline-block;
            margin-top: 30px;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s;
        }

        .link-back:hover {
            color: var(--gold);
        }

        .price-text {
            font-family: 'Playfair Display', serif;
            font-weight: bold;
            color: var(--gold-hover);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-flex">
        <h2>Gestion Inventaire</h2>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th style="text-align:center;">Stock</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td style="font-weight: 600;"><?= htmlspecialchars($p['name']) ?></td>
                    <td style="color: var(--text-gray);"><?= htmlspecialchars($p['categorie']) ?></td>
                    <td class="price-text"><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</td>
                    <td style="text-align:center;">
                        <span class="stock-badge <?= $p['quantite'] > 0 ? 'stock-ok' : 'stock-empty' ?>">
                            <?= $p['quantite'] ?>
                        </span>
                    </td>
                    <td style="text-align:right;">
                        <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-edit">Modifier</a>
                        <a href="delete_product.php?id=<?= $p['id'] ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('Confirmer la suppression définitive de cet article ?')">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 50px; color: var(--text-gray);">
                        Aucun produit dans l'inventaire.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="dashboard.php" class="link-back">⬅ Retour au tableau de bord</a>
</div>

</body>
</html>