<?php
require_once "config/database.php";

$id = $_GET['id'] ?? null;

$stmt = $pdo->prepare("
    SELECT p.*, c.name AS categorie
    FROM produits p
    JOIN categories c ON p.categorie_id = c.id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> | Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F9E4B7;
            --dark-deep: #0A0A0A;
            --dark-surface: #1A1A1A;
            --text-white: #FFFFFF;
            --text-gray: #A0A0A0;
        }

        body {
            background-color: var(--dark-deep);
            color: var(--text-white);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .product-card {
            background: var(--dark-surface);
            max-width: 800px;
            width: 90%;
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 4px;
            display: flex;
            flex-wrap: wrap;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0,0,0,0.8);
        }

        /* Section visuelle gauche (placeholder si pas d'image) */
        .product-image {
            flex: 1;
            min-width: 300px;
            background: linear-gradient(45deg, #111, #222);
            display: flex;
            align-items: center;
            justify-content: center;
            border-right: 1px solid #222;
        }

        .product-image i {
            color: var(--gold);
            font-size: 5rem;
            opacity: 0.5;
        }

        /* Section contenu droite */
        .product-info {
            flex: 1.2;
            padding: 40px;
            min-width: 300px;
        }

        .category-tag {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin: 0 0 20px 0;
            color: var(--text-white);
        }

        .description {
            color: var(--text-gray);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 30px;
            border-left: 2px solid var(--gold);
            padding-left: 15px;
        }

        .price-box {
            margin-bottom: 30px;
        }

        .price-label {
            display: block;
            font-size: 0.8rem;
            color: var(--text-gray);
            margin-bottom: 5px;
        }

        .price-value {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--gold-light);
            font-weight: 800;
        }

        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 30px;
        }

        .status-in { background: rgba(0, 255, 100, 0.1); color: #00ff64; border: 1px solid #00ff64; }
        .status-out { background: rgba(255, 0, 0, 0.1); color: #ff0000; border: 1px solid #ff0000; }

        .btn-back {
            display: inline-block;
            text-decoration: none;
            color: var(--text-white);
            border: 1px solid var(--text-gray);
            padding: 12px 25px;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            border-color: var(--gold);
            color: var(--gold);
            background: rgba(212, 175, 55, 0.05);
        }

        @media (max-width: 600px) {
            .product-info { padding: 25px; }
            h2 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

<div class="product-card">
    <div class="product-image">
        <span style="font-size: 100px; color: var(--gold); opacity: 0.2;">✧</span>
    </div>

    <div class="product-info">
        <span class="category-tag"><?= htmlspecialchars($product['categorie']) ?></span>
        <h2><?= htmlspecialchars($product['name']) ?></h2>

        <div class="description">
            <?= nl2br(htmlspecialchars($product['description'])) ?>
        </div>

        <div class="price-box">
            <span class="price-label">Prix de vente</span>
            <span class="price-value"><?= number_format($product['prix'], 0, ',', ' ') ?> FCFA</span>
        </div>

        <div>
            <span class="status <?= $product['quantite'] > 0 ? 'status-in' : 'status-out' ?>">
                <?= $product['quantite'] > 0 ? 'En Stock' : 'Épuisé' ?>
            </span>
        </div>

        <a href="index.php" class="btn-back">⬅ Retour à la collection</a>
    </div>
</div>

</body>
</html>