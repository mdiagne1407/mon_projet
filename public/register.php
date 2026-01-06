<?php
session_start();
require_once "../config/database.php";

$message = "";
$status = ""; // Pour différencier succès et erreur

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($email) && !empty($password)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            $message = "Compte créé avec succès. Bienvenue parmi nous.";
            $status = "success";
        } catch (PDOException $e) {
            $message = "Cet email est déjà utilisé.";
            $status = "error";
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
        $status = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F9E4B7;
            --dark-bg: #0A0A0A;
            --dark-card: #141414;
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
        }

        .register-card {
            background: var(--dark-card);
            width: 100%;
            max-width: 450px;
            padding: 50px 40px;
            border-radius: 4px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 30px 60px rgba(0,0,0,0.7);
            text-align: center;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--gold);
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .alert {
            padding: 12px;
            font-size: 0.85rem;
            margin-bottom: 25px;
            border-radius: 2px;
            border: 1px solid;
        }

        .alert-success {
            background: rgba(0, 255, 100, 0.05);
            color: #00ff64;
            border-color: #00ff64;
        }

        .alert-error {
            background: rgba(255, 0, 0, 0.05);
            color: #ff6b6b;
            border-color: #ff6b6b;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--gold);
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1px solid #333;
            padding: 10px 0;
            color: #fff;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }

        input:focus {
            border-color: var(--gold);
        }

        .btn-submit {
            width: 100%;
            background: var(--gold);
            color: #000;
            border: none;
            padding: 15px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background: var(--gold-light);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
        }

        .links-container {
            margin-top: 30px;
            border-top: 1px solid #222;
            padding-top: 20px;
        }

        .btn-link {
            display: block;
            text-decoration: none;
            color: var(--text-gray);
            font-size: 0.8rem;
            margin-bottom: 12px;
            transition: color 0.3s;
        }

        .btn-link:hover {
            color: var(--gold);
        }

        .sep {
            color: var(--gold);
            font-size: 1.2rem;
            margin-bottom: 10px;
            display: block;
        }
    </style>
</head>
<body>

<div class="register-card">
    <span class="sep">◈</span>
    <h2>Inscription</h2>

    <?php if (!empty($message)): ?>
        <div class="alert <?= $status === 'success' ? 'alert-success' : 'alert-error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="username" placeholder="Saissisez votre nom" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Saisissez votre email" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="Saisissez votre mot de passe" required>
        </div>

        <button type="submit" name="register" class="btn-submit">
            Créer mon compte
        </button>
    </form>

    <div class="links-container">
        <a href="login.php" class="btn-link">Déjà membre ? Se connecter</a>
        <a href="../index.php" class="btn-link">⬅ Retour au catalogue</a>
    </div>
</div>

</body>
</html>