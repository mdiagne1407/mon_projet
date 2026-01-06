<?php
session_start();
require_once "../config/database.php";

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Accès refusé : Identifiants invalides.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Privée | Prestige</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4AF37;
            --gold-hover: #F9E4B7;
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

        .login-card {
            background: var(--dark-card);
            width: 100%;
            max-width: 400px;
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
            margin-bottom: 40px;
            letter-spacing: 1px;
        }

        .error {
            background: rgba(255, 0, 0, 0.1);
            color: #ff6b6b;
            padding: 12px;
            border: 1px solid #ff6b6b;
            font-size: 0.85rem;
            margin-bottom: 25px;
            border-radius: 2px;
        }

        .form-group {
            text-align: left;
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

        input {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1px solid #333;
            padding: 10px 0;
            color: #fff;
            font-size: 1rem;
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
            margin-top: 20px;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background: var(--gold-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

        .links-container {
            margin-top: 30px;
            border-top: 1px solid #222;
            padding-top: 20px;
        }

        .btn-back {
            display: block;
            text-decoration: none;
            color: var(--text-gray);
            font-size: 0.8rem;
            margin-bottom: 12px;
            transition: color 0.3s;
        }

        .btn-back:hover {
            color: var(--gold);
        }

        /* Effet décoratif */
        .decoration {
            font-size: 1.5rem;
            color: var(--gold);
            margin-bottom: 10px;
            display: block;
        }
    </style>
</head>
<body>

<div class="login-card">
    <span class="decoration">✧</span>
    <h2>Espace Membre</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Saisissez votre email" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="Saisissez votre mot de passe" required>
        </div>

        <button type="submit" name="login" class="btn-submit">
            Se connecter
        </button>
    </form>

    <div class="links-container">
        <a href="register.php" class="btn-back">
            Devenir membre exclusif
        </a>
        <a href="../index.php" class="btn-back">
            ⬅ Retour au catalogue
        </a>
    </div>
</div>

</body>
</html>