
<?php
session_start();

if (!isset($_SESSION['id_client'])) {
    header("Location: acceuil.html");
    exit();
}

$conn = new mysqli(
   "localhost", 
    "root", 
    "", 
    "hotel_reservation"
);
if ($conn->connect_error) die("Erreur connexion : " . $conn->connect_error);

$id_client = $_SESSION['id_client'];
$message = "";

// ── Récupérer les infos du client ──
$stmt = $conn->prepare("SELECT * FROM client WHERE id_client = ?");
$stmt->bind_param("i", $id_client);
$stmt->execute();
$client = $stmt->get_result()->fetch_assoc();

// ── Mise à jour du profil ──
if (isset($_POST['modifier'])) {
    $nom       = trim($_POST['nom']);
    $prenom    = trim($_POST['prenom']);
    $email     = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $adresse   = trim($_POST['adresse']);

    $stmt2 = $conn->prepare("UPDATE client SET nom=?, prenom=?, email=?, telephone=?, adresse=? WHERE id_client=?");
    $stmt2->bind_param("sssssi", $nom, $prenom, $email, $telephone, $adresse, $id_client);

    if ($stmt2->execute()) {
        $_SESSION['nom'] = $nom;
        $message = "✅ Profil mis à jour avec succès !";
        // Rafraîchir les données
        $client['nom']       = $nom;
        $client['prenom']    = $prenom;
        $client['email']     = $email;
        $client['telephone'] = $telephone;
        $client['adresse']   = $adresse;
    } else {
        $message = "❌ Une erreur est survenue.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Mon Profil</title>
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
            background: var(--cream);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 60px;
            background: var(--green);
            color: white;
        }

        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 600;
            color: white;
            text-decoration: none;
        }

        .nav-right { display: flex; align-items: center; gap: 20px; }

        .nav-back {
            color: white;
            text-decoration: none;
            font-size: 13px;
            opacity: .8;
            transition: opacity .3s;
        }
        .nav-back:hover { opacity: 1; color: var(--gold); }

        .btn-logout {
            background: transparent;
            border: 1px solid var(--gold);
            color: var(--gold);
            padding: 8px 18px;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            font-size: 13px;
            transition: all .3s;
        }
        .btn-logout:hover { background: var(--gold); color: var(--dark); }

        .page-header {
            background: var(--green);
            color: white;
            padding: 40px 60px 50px;
        }

        .page-header p {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .page-header h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 38px;
        }

        .content {
            padding: 50px 60px;
            flex-grow: 1;
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        /* ── Carte avatar ── */
        .avatar-card {
            background: white;
            border-radius: 10px;
            padding: 36px 28px;
            box-shadow: 0 2px 16px rgba(0,0,0,.07);
            text-align: center;
            min-width: 220px;
        }

        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--green);
            color: white;
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .avatar-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            color: var(--dark);
        }

        .avatar-card p {
            font-size: 12px;
            color: var(--gold);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .info-item {
            margin-top: 20px;
            font-size: 13px;
            text-align: left;
            border-top: 1px solid #f0ebe0;
            padding-top: 16px;
        }

        .info-item label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--gold);
            margin-bottom: 3px;
        }

        /* ── Formulaire ── */
        .form-card {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 2px 16px rgba(0,0,0,.07);
            flex-grow: 1;
        }

        .form-card h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            color: var(--dark);
            margin-bottom: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .champ { display: flex; flex-direction: column; gap: 6px; }
        .champ.full { grid-column: 1 / -1; }

        .champ label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--gold);
        }

        .champ input {
            padding: 10px 14px;
            border: 1px solid #e0d8cc;
            border-radius: 6px;
            font-family: 'Jost', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border .3s;
            background: #faf7f2;
        }

        .champ input:focus {
            border-color: var(--green);
            background: white;
        }

        .champ input[readonly] {
            background: #f0ebe0;
            color: #999;
            cursor: not-allowed;
        }

        .btn-save {
            margin-top: 28px;
            background: var(--green);
            color: white;
            border: none;
            padding: 13px 32px;
            border-radius: 6px;
            font-family: 'Jost', sans-serif;
            font-size: 15px;
            cursor: pointer;
            transition: background .3s;
        }

        .btn-save:hover { background: var(--gold); color: var(--dark); }

        .message-ok  { background: #e6f4ea; color: #2d6a4f; border: 1px solid #b7dfca; border-radius: 6px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px; }
        .message-err { background: #fdecea; color: #c0392b; border: 1px solid #f5c6cb; border-radius: 6px; padding: 12px 16px; margin-bottom: 20px; font-size: 14px; }

        footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 24px;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            nav, .page-header { padding-left: 20px; padding-right: 20px; }
            .content { flex-direction: column; padding: 24px 20px; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.html" class="nav-logo">Mariva Suites</a>
        <div class="nav-right">
            <a href="dashboard.php" class="nav-back">← Retour au dashboard</a>
            <form action="logout.php" method="post" style="margin:0;">
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="page-header">
        <p>Espace client</p>
        <h1>👤 Mon Profil</h1>
    </div>

    <div class="content">

        <!-- Avatar card -->
        <div class="avatar-card">
            <div class="avatar">
                <?= strtoupper(substr($client['prenom'], 0, 1) . substr($client['nom'], 0, 1)) ?>
            </div>
            <h3><?= htmlspecialchars($client['prenom'] . ' ' . $client['nom']) ?></h3>
            <p>Client</p>

            <div class="info-item">
                <label>Membre depuis</label>
                <?= date('d/m/Y', strtotime($client['date_inscription'])) ?>
            </div>

            <div class="info-item">
                <label>Date de naissance</label>
                <?= date('d/m/Y', strtotime($client['date_naissance'])) ?>
            </div>
        </div>

        <!-- Formulaire modification -->
        <div class="form-card">
            <h2>Modifier mes informations</h2>

            <?php if (!empty($message)): ?>
                <div class="<?= str_starts_with($message, '✅') ? 'message-ok' : 'message-err' ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form action="mon_profil.php" method="POST">
                <div class="form-grid">

                    <div class="champ">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="<?= htmlspecialchars($client['prenom']) ?>" required>
                    </div>

                    <div class="champ">
                        <label>Nom</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($client['nom']) ?>" required>
                    </div>

                    <div class="champ full">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($client['email']) ?>" required>
                    </div>

                    <div class="champ">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" value="<?= htmlspecialchars($client['telephone']) ?>">
                    </div>

                    <div class="champ">
                        <label>Date de naissance</label>
                        <input type="text" value="<?= date('d/m/Y', strtotime($client['date_naissance'])) ?>" readonly>
                    </div>

                    <div class="champ full">
                        <label>Adresse</label>
                        <input type="text" name="adresse" value="<?= htmlspecialchars($client['adresse']) ?>">
                    </div>

                </div>

                <button type="submit" name="modifier" class="btn-save">Enregistrer les modifications</button>
            </form>
        </div>

    </div>

    <footer>
        &copy; 2026 Mariva Suites — Tous droits réservés.
    </footer>

</body>
</html>
<?php $conn->close(); ?>