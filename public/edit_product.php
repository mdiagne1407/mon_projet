<?php
session_start();
require_once "../config/database.php";

// Vérification de sécurité
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: products.php");
    exit;
}

// Récupération du produit actuel
$stmt = $pdo->prepare("SELECT * FROM produits WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    die("Produit introuvable.");
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Traitement de la mise à jour
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("
        UPDATE produits
        SET name=?, description=?, prix=?, quantite=?, categorie_id=?
        WHERE id=?
    ");
    $stmt->execute([
        $_POST['name'],
        $_POST['description'],
        $_POST['prix'],
        $_POST['quantite'],
        $_POST['categorie'],
        $id
    ]);

    header("Location: products.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Édition Prestige | <?= htmlspecialchars($p['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F9E4B7;
            --dark-bg: #0A0A0A;
            --dark-card: #141414;
            --text-muted: #888;
            --border-color: #2A2A2A;
        }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            background: var(--dark-card);
            padding: 45px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.8);
        }

        .edit-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .edit-header span {
            color: var(--gold);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 3px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: #fff;
            margin: 10px 0 0 0;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gold);
            margin-bottom: 8px;
        }

        input, textarea, select {
            width: 100%;
            background: #0D0D0D;
            border: 1px solid var(--border-color);
            padding: 14px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            border-radius: 2px;
            box-sizing: border-box;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus, select:focus {
            border-color: var(--gold);
            background: #111;
            box-shadow: 0 0 8px rgba(212, 175, 55, 0.1);
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        .row {
            display: flex;
            gap: 20px;
        }

        .row .form-group {
            flex: 1;
        }

        .btn-update {
            width: 100%;
            background: var(--gold);
            color: #000;
            border: none;
            padding: 18px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.4s;
            margin-top: 10px;
            font-size: 0.9rem;
        }

        .btn-update:hover {
            background: var(--gold-light);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
            transform: translateY(-2px);
        }

        .link-back {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .link-back:hover {
            color: var(--gold);
        }

        /* Style spécifique pour le select */
        select option {
            background: #1A1A1A;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="edit-header">
        <span>Modification de l'article</span>
        <h2>Édition Boutique</h2>
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Nom de l'article</label>
            <input type="text" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Description détaillée</label>
            <textarea name="description"><?= htmlspecialchars($p['description']) ?></textarea>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Prix (FCFA)</label>
                <input type="number" name="prix" step="0.01" value="<?= $p['prix'] ?>" required>
            </div>

            <div class="form-group">
                <label>Stock disponible</label>
                <input type="number" name="quantite" value="<?= $p['quantite'] ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Catégorie de luxe</label>
            <select name="categorie" required>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $p['categorie_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" name="update" class="btn-update">
            Confirmer les modifications
        </button>
    </form>

    <a href="category_products.php?id=<?= $p['categorie_id'] ?>" class="link-back">⬅ Revenir à l'inventaire</a>
</div>

</body>
</html>