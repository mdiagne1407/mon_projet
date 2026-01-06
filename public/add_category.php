<?php
session_start();
require_once "../config/database.php";

// Sécurité : Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$msg = "";
$status = "";

if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);

    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $desc]);
        $msg = "La nouvelle catégorie a été enregistrée avec succès.";
        $status = "success";
    } else {
        $msg = "Le nom de la catégorie est obligatoire.";
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Catégorie | Prestige</title>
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

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--gold);
            text-align: center;
            margin-bottom: 35px;
            letter-spacing: 1px;
        }

        .alert {
            padding: 15px;
            text-align: center;
            margin-bottom: 25px;
            font-size: 0.85rem;
            border-radius: 2px;
            border: 1px solid;
        }
        .alert-success { background: rgba(0, 255, 100, 0.05); color: #00ff64; border-color: #00ff64; }
        .alert-error { background: rgba(255, 0, 0, 0.05); color: #ff6b6b; border-color: #ff6b6b; }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--gold);
            margin-bottom: 8px;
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
            height: 120px;
            resize: none;
        }

        .btn-submit {
            width: 100%;
            background: var(--gold);
            color: #000;
            border: none;
            padding: 16px;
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

        /* Décoration supérieure */
        .deco-line {
            width: 50px;
            height: 2px;
            background: var(--gold);
            margin: 0 auto 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="deco-line"></div>
    <h2>Nouvelle Catégorie</h2>

    <?php if ($msg): ?>
        <div class="alert <?= $status === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nom du département</label>
            <input type="text" name="name" placeholder="Ex: Joaillerie, Maroquinerie..." required>
        </div>

        <div class="form-group">
            <label>Description du catalogue</label>
            <textarea name="description" placeholder="Brève description de cette collection..."></textarea>
        </div>

        <button type="submit" name="add" class="btn-submit">
            Créer la catégorie
        </button>
    </form>

    <a href="categories.php" class="link-back">⬅ Revenir à la liste</a>
</div>

</body>
</html>