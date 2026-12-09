
<?php
session_start();

$conn = new mysqli(
    "localhost", 
    "root", 
    "", 
    "hotel_reservation"
);

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

$erreur = "";

if (isset($_POST['email'], $_POST['pass'])) {
    $email = trim($_POST['email']);
    $pass  = trim($_POST['pass']);

    $stmt = $conn->prepare("SELECT id, emaail, passwd FROM admin WHERE emaail = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        if ($pass == $admin['passwd']) {
            $_SESSION['admin_id']    = $admin['id'];
            $_SESSION['admin_email'] = $admin['emaail'];
            $_SESSION['role']        = 'admin';
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $erreur = "Mot de passe incorrect ❌";
        }
    } else {
        $erreur = "Email non trouvé ❌";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Espace Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --cream: #f5f0e8;
            --green: #2d4a3e;
            --gold:  #c9a96e;
            --dark:  #1a1a1a;
            --text:  #3d3d3d;
        }

        body {
            font-family: 'Jost', sans-serif;
            background: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 60px;
            background: rgba(255,255,255,0.04);
            border-bottom: 1px solid rgba(201,169,110,0.2);
        }

        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 600;
            color: white;
            text-decoration: none;
        }

        .nav-back {
            color: var(--gold);
            text-decoration: none;
            font-size: 13px;
            transition: opacity .3s;
        }
        .nav-back:hover { opacity: .7; }

        .login-wrapper {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .login-box { width: 100%; max-width: 440px; }

        .login-icon { text-align: center; font-size: 48px; margin-bottom: 16px; }

        .login-box h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 34px;
            color: white;
            text-align: center;
            margin-bottom: 6px;
        }

        .sous-titre {
            text-align: center;
            font-size: 13px;
            color: var(--gold);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 36px;
        }

        .card-form {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(201,169,110,0.25);
            border-radius: 12px;
            padding: 40px;
        }

        .champ { margin-bottom: 20px; }

        .champ label {
            display: block;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .champ input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 6px;
            color: white;
            font-family: 'Jost', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border .3s;
        }

        .champ input::placeholder { color: rgba(255,255,255,0.3); }
        .champ input:focus { border-color: var(--gold); }

        .btn-connexion {
            width: 100%;
            padding: 13px;
            background: var(--gold);
            color: var(--dark);
            border: none;
            border-radius: 6px;
            font-family: 'Jost', sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background .3s;
            margin-top: 8px;
        }
        .btn-connexion:hover { background: white; }

        .erreur {
            background: rgba(192,57,43,0.15);
            border: 1px solid rgba(192,57,43,0.4);
            color: #e74c3c;
            border-radius: 6px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: rgba(255,255,255,0.3);
        }

        @media (max-width: 480px) {
            nav { padding: 16px 20px; }
            .card-form { padding: 28px 20px; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.html" class="nav-logo">Mariva Suites</a>
        <a href="acceuil.html" class="nav-back">← Espace Client</a>
    </nav>

    <div class="login-wrapper">
        <div class="login-box">

            <div class="login-icon">🔐</div>
            <h1>Espace Administrateur</h1>
            <p class="sous-titre">Accès réservé au personnel</p>

            <div class="card-form">

                <?php if (!empty($erreur)): ?>
                    <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
                <?php endif; ?>

                <form action="acceuil_admin.php" method="POST">

                    <div class="champ">
                        <label>Email administrateur</label>
                        <input type="email" name="email" placeholder="admin@gmail.com" required>
                    </div>

                    <div class="champ">
                        <label>Mot de passe</label>
                        <input type="password" name="pass" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-connexion">Accéder au panneau</button>

                </form>
            </div>

        </div>
    </div>

    <footer>
        &copy; 2026 Mariva Suites — Panneau d'administration
    </footer>

</body>
</html>