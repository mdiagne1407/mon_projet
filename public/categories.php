<?php
session_start();
require_once "../config/database.php";

// Vérification de sécurité
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("
    SELECT c.*, COUNT(p.id) AS total
    FROM categories c
    LEFT JOIN produits p ON p.categorie_id = c.id
    GROUP BY c.id
    ORDER BY c.name ASC
");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Catégories | Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-hover: #F9E4B7;
            --dark-bg: #0A0A0A;
            --dark-surface: #161616;
            --text-gray: #A0A0A0;
            --danger: #e74c3c;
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
            letter-spacing: 1px;
        }

        /* --- Table Styling --- */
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
            background: rgba(212, 175, 55, 0.03);
            padding: 20px 15px;
            color: var(--gold);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 2px;
            border-bottom: 1px solid #333;
        }

        td {
            padding: 20px 15px;
            border-bottom: 1px solid #222;
            font-size: 0.9rem;
            vertical-align: middle;
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.01);
        }

        .cat-name {
            font-weight: 600;
            color: #fff;
            font-size: 1rem;
        }

        .cat-desc {
            color: var(--text-gray);
            font-style: italic;
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .count-badge {
            background: #222;
            color: var(--gold);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        /* --- Buttons --- */
        .btn {
            text-decoration: none;
            padding: 8px 14px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            border-radius: 2px;
            display: inline-block;
            margin-left: 5px;
        }

        .btn-add {
            background: var(--gold);
            color: #000;
            border: 1px solid var(--gold);
        }

        .btn-add:hover {
            background: var(--gold-hover);
        }

        .btn-action {
            border: 1px solid #333;
            color: #ccc;
        }

        .btn-action:hover {
            border-color: var(--gold);
            color: var(--gold);
        }

        .btn-delete {
            border: 1px solid #333;
            color: #666;
        }

        .btn-delete:hover {
            border-color: var(--danger);
            color: var(--danger);
            background: rgba(231, 76, 60, 0.05);
        }

        .footer-links {
            margin-top: 30px;
        }

        .link-back {
            color: var(--text-gray);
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
    <div class="header-flex">
        <h2>Départements & Catégories</h2>
        <a href="add_category.php" class="btn btn-add">+ Nouvelle Catégorie</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Nom du département</th>
                    <th>Description</th>
                    <th style="text-align:center;">Articles</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><span class="cat-name"><?= htmlspecialchars($cat['name']) ?></span></td>
                    <td><div class="cat-desc"><?= htmlspecialchars($cat['description']) ?></div></td>
                    <td style="text-align:center;">
                        <span class="count-badge"><?= $cat['total'] ?></span>
                    </td>
                    <td style="text-align:right;">
                        <a href="category_products.php?id=<?= $cat['id'] ?>" class="btn btn-action">Voir</a>
                        <a href="edit_category.php?id=<?= $cat['id'] ?>" class="btn btn-action">Éditer</a>
                        <a href="delete_category.php?id=<?= $cat['id'] ?>" 
                           class="btn btn-delete"
                           onclick="return confirm('Supprimer cette catégorie ? Cela n\'effacera pas les produits associés mais ils n\'auront plus de catégorie.')">
                            Supprimer
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($categories)): ?>
                <tr>
                    <td colspan="4" style="text-align:center; padding: 50px; color: var(--text-gray);">
                        Aucune catégorie définie.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="footer-links">
        <a href="dashboard.php" class="link-back">⬅ Retour au tableau de bord</a>
    </div>
</div>

</body>
</html>