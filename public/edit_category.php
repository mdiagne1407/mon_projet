<?php
session_start();
require_once "../config/database.php";

// Sécurité : Vérifier l'accès admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: categories.php");
    exit;
}

// Récupération de la catégorie
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) {
    die("Catégorie introuvable.");
}

// Traitement de la mise à jour
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);

    if ($name) {
        $stmt = $pdo->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
        $stmt->execute([$name, $desc, $id]);

        header("Location: categories.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Édition Département | Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F9E4B7;
            --dark-bg: #0A0A0A;
            --dark-surface: #141414;
            --border: #2A2A2A;
            --text-gray: #888;
        }

        body {
            background-color: var(--dark-bg);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            width: 100%;
            background: var(--dark-surface);
            padding: 50px 40px;
            border: 1px solid var(--border);
            border-radius: 4px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.8);
        }

        .edit-label {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 0.7rem;
            display: block;
            text-align: center;
            margin-bottom: 10px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: #fff;
            text-align: center;
            margin: 0 0 40px 0;
        }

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

        input, textarea {
            width: 100%;
            background: #0D0D0D;
            border: 1px solid var(--border);
            padding: 14px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            border-radius: 2px;
            box-sizing: border-box;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus {
            border-color: var(--gold);
            background: #111;
        }

        textarea {
            height: 140px;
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
            background: var(--gold-light);
            box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
            transform: translateY(-2px);
        }

        .link-back {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.8rem;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .link-back:hover {
            color: var(--gold);
        }

        .deco-icon {
            text-align: center;
            color: var(--gold);
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="deco-icon">✧</div>
    <span class="edit-label">Mise à jour</span>
    <h2>Modifier la Catégorie</h2>

    <form method="POST">
        <div class="form-group">
            <label>Nom du département</label>
            <input type="text" name="name" 
                   value="<?= htmlspecialchars($cat['name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Description du catalogue</label>
            <textarea name="description"><?= htmlspecialchars($cat['description']) ?></textarea>
        </div>

        <button type="submit" name="update" class="btn-submit">
            Enregistrer les modifications
        </button>
    </form>

    <a href="categories.php" class="link-back">⬅ Annuler les changements</a>
</div>

</body>
</html>