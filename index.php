<?php
require_once "config/database.php";

try {
    $stmt = $pdo->query("
        SELECT p.*, c.name AS categorie
        FROM produits p
        JOIN categories c ON p.categorie_id = c.id
    ");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Boutique Multi-Services | UniverselMarket</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold-primary: #D4AF37;
            --gold-soft: #F9E4B7;
            --dark-deep: #0A0A0A;
            --dark-surface: #1A1A1A;
            --text-main: #FFFFFF;
            --text-muted: #A0A0A0;
        }

        body {
            background-color: var(--dark-deep);
            color: var(--text-main);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- Animations CSS --- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        .navbar {
            padding: 20px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            background: rgba(10, 10, 10, 0.95);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--gold-primary);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 800;
        }

        .container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 20px;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 80px;
            padding: 40px 20px;
        }

        .welcome-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.8rem;
            font-weight: 800;
            margin-bottom: 25px;
            transition: transform 0.1s ease-out;
        }

        .welcome-title span { color: var(--gold-primary); }

        .store-description {
            max-width: 700px;
            margin: 0 auto;
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.8;
        }

        /* --- CORRECTION DU TABLEAU --- */
        .table-wrapper {
            background: var(--dark-surface);
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #222;
            box-shadow: 0 20px 40px rgba(0,0,0,0.8);
            animation: fadeInUp 1s ease-out 0.5s both;
            overflow-x: auto; /* Permet le défilement sur mobile si le tableau est trop large */
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px;
        }

        th { 
            color: var(--gold-primary); 
            padding: 15px; 
            text-transform: uppercase; 
            border-bottom: 2px solid #333; 
            font-size: 0.85rem; 
            text-align: left; /* Alignement propre à gauche */
            letter-spacing: 1px;
        }

        td { 
            padding: 15px; 
            border-bottom: 1px solid #222; 
            vertical-align: middle; /* Centre le contenu verticalement */
        }

        /* --- Style des données --- */
        .product-name { font-weight: 600; color: #fff; }
        .category-name { color: var(--text-muted); font-size: 0.9rem; font-style: italic; }
        .price-tag { color: var(--gold-soft); font-family: 'Playfair Display'; font-weight: bold; font-size: 1.1rem; }

        .btn {
            text-decoration: none;
            padding: 10px 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            display: inline-block;
            font-size: 0.7rem;
            border-radius: 4px;
        }

        .btn-add { background: var(--gold-primary); color: var(--dark-deep); }
        .btn-edit { border: 1px solid var(--gold-primary); color: var(--gold-primary); }
        .btn-edit:hover { background: var(--gold-primary); color: var(--dark-deep); transform: scale(1.05); }

    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">UniverselMarket</div>
    <div class="nav-buttons">
        <a href="public/login.php" class="btn btn-edit">Connexion</a>
        <a href="public/register.php" class="btn btn-add">Inscription</a>
    </div>
</nav>

<div class="container">

    <div class="welcome-section reveal" id="welcomeSection">
        <h1 class="welcome-title" id="mainTitle">Tout ce dont vous avez besoin <span>au même endroit</span></h1>
        <p class="store-description">
            De l'<strong>alimentation fraîche</strong> aux derniers <strong>appareils technologiques</strong>, nous sélectionnons le meilleur pour votre quotidien. Qualité, diversité et service premium pour tous vos achats.
        </p>
    </div>

    <h2 style="text-align:center; font-family:'Playfair Display'; margin-bottom:40px; color: var(--gold-primary);">Notre Catalogue Complet</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Désignation</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th style="text-align:right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr><td colspan="4" style="text-align:center; padding: 30px;">Aucun produit disponible actuellement.</td></tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td class="product-name"><?= htmlspecialchars($p['name']) ?></td>
                        <td class="category-name"><?= htmlspecialchars($p['categorie']) ?></td>
                        <td class="price-tag"><?= number_format($p['prix'], 0, ',', ' ') ?> FCFA</td>
                        <td style="text-align:right;">
                            <a href="product_detail.php?id=<?= $p['id'] ?>" class="btn btn-edit">Détails</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const revealElement = document.querySelector('.reveal');
        setTimeout(() => { if(revealElement) revealElement.classList.add('active'); }, 200);
    });

    const title = document.getElementById('mainTitle');
    document.addEventListener('mousemove', (e) => {
        if(title) {
            let x = (window.innerWidth / 2 - e.pageX) / 50;
            let y = (window.innerHeight / 2 - e.pageY) / 50;
            title.style.transform = `translateX(${x}px) translateY(${y}px)`;
        }
    });

    const rows = document.querySelectorAll('tr');
    rows.forEach(row => {
        row.addEventListener('mouseenter', () => {
            if(!row.closest('thead')) { // Ne pas animer l'en-tête
                row.style.transition = "all 0.3s";
                row.style.backgroundColor = "rgba(212, 175, 55, 0.08)";
            }
        });
        row.addEventListener('mouseleave', () => {
            row.style.backgroundColor = "transparent";
        });
    });
</script>

</body>
</html>