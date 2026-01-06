<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$msg = "";
$status = "";

if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $cat = $_POST['categorie'];

    if ($name && $prix !== "" && $quantite !== "" && $cat) {
        $stmt = $pdo->prepare("
            INSERT INTO produits (name, description, prix, quantite, categorie_id)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $desc, $prix, $quantite, $cat]);

        $msg = "Le produit d'exception a été ajouté à l'inventaire.";
        $status = "success";
    } else {
        $msg = "Veuillez renseigner tous les champs obligatoires.";
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Acquisition | Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-hover: #F9E4B7;
            --dark-bg: #0A0A0A;
            --dark-surface: #141414;
            --text-gray: #888;
            --border: #2A2A2A;
        }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--dark-surface);
            padding: 40px;
            border: 1px solid var(--border);
            border-radius: 4px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold);
            text-align: center;
            margin-bottom: 30px;
        }

        .alert {
            padding: 15px;
            text-align: center;
            margin-bottom: 25px;
            font-size: 0.9rem;
            border-radius: 2px;
        }
        .alert-success { background: rgba(0, 255, 100, 0.05); color: #00ff64; border: 1px solid #00ff64; }
        .alert-error { background: rgba(255, 0, 0, 0.05); color: #ff6b6b; border: 1px solid #ff6b6b; }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--gold);
            margin-bottom: 10px;
        }

        input, textarea, select {
            width: 100%;
            background: #0F0F0F;
            border: 1px solid var(--border);
            padding: 12px 15px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            border-radius: 2px;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.3s;
        }

        input:focus, textarea:focus, select:focus {
            border-color: var(--gold);
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            background: var(--gold);
            color: #000;
            border: none;
            padding: 18px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: var(--gold-hover);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

        .link-back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.3s;
        }

        .link-back:hover {
            color: var(--gold);
        }

        /* Styling the dropdown options */
        select option {
            background: var(--dark-surface);
            color: #fff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Nouveau Produit</h2>

    <?php if ($msg): ?>
        <div class="alert <?= $status === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Désignation</label>
            <input type="text" name="name" placeholder="Ex: Montre Chronographe Or" required>
        </div>

        <div class="form-group">
            <label>Description de l'article</label>
            <textarea name="description" placeholder="Détails du produit..."></textarea>
        </div>

        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 2;">
                <label>Prix (FCFA)</label>
                <input type="number" name="prix" step="0.01" placeholder="0" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Quantité</label>
                <input type="number" name="quantite" placeholder="0" required>
            </div>
        </div>

        <div class="form-group">
            <label>Catégorie</label>
            <select name="categorie" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>">
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" name="add" class="btn-submit">
            Enregistrer dans la collection
        </button>
    </form>

    <a href="dashboard.php" class="link-back">⬅ Annuler et retourner</a>
</div>

</body>
</html>