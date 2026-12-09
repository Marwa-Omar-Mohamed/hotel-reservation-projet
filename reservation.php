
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
// ── Récupérer id_chambre depuis POST ou GET ──
$id_chambre = 0;
if (isset($_POST['id_chambre'])) {
    $id_chambre = intval($_POST['id_chambre']);
} elseif (isset($_GET['id_chambre'])) {
    $id_chambre = intval($_GET['id_chambre']);
}

if ($id_chambre === 0) {
    header("Location: chambres.php");
    exit();
}

// ── Récupérer les infos de la chambre ──
$stmt = $conn->prepare("SELECT * FROM chambre WHERE id_chambre = ?");
$stmt->bind_param("i", $id_chambre);
$stmt->execute();
$chambre = $stmt->get_result()->fetch_assoc();

if (!$chambre) {
    header("Location: chambres.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Réservation</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Jost:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        :root { --cream:#f5f0e8; --green:#2d4a3e; --gold:#c9a96e; --dark:#1a1a1a; --text:#3d3d3d; }

        body { font-family:'Jost',sans-serif; background:var(--cream); color:var(--text); min-height:100vh; display:flex; flex-direction:column; }

        nav { display:flex; align-items:center; justify-content:space-between; padding:20px 60px; background:var(--green); }
        .nav-logo { font-family:'Cormorant Garamond',serif; font-size:24px; font-weight:600; color:white; text-decoration:none; }
        .nav-right { display:flex; align-items:center; gap:20px; }
        .nav-back { color:white; text-decoration:none; font-size:13px; opacity:.8; transition:opacity .3s; }
        .nav-back:hover { opacity:1; color:var(--gold); }
        .btn-logout { background:transparent; border:1px solid var(--gold); color:var(--gold); padding:8px 18px; border-radius:4px; cursor:pointer; font-family:'Jost',sans-serif; font-size:13px; transition:all .3s; }
        .btn-logout:hover { background:var(--gold); color:var(--dark); }

        .page-header { background:var(--green); color:white; padding:40px 60px 50px; }
        .page-header p { font-size:12px; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:8px; }
        .page-header h1 { font-family:'Cormorant Garamond',serif; font-size:38px; }

        .content { padding:50px 60px; flex-grow:1; display:flex; gap:40px; align-items:flex-start; }

        /* ── Carte chambre ── */
        .chambre-card {
            background:white;
            border-radius:10px;
            box-shadow:0 2px 16px rgba(0,0,0,.07);
            overflow:hidden;
            min-width:280px;
            max-width:300px;
        }

        .chambre-card-header {
            background:var(--green);
            color:white;
            padding:24px;
        }

        .chambre-card-header h3 {
            font-family:'Cormorant Garamond',serif;
            font-size:22px;
            margin-bottom:4px;
        }

        .chambre-card-body { padding:24px; display:flex; flex-direction:column; gap:14px; }

        .info-ligne { display:flex; justify-content:space-between; font-size:14px; border-bottom:1px solid #f0ebe0; padding-bottom:10px; }
        .info-ligne:last-child { border-bottom:none; padding-bottom:0; }
        .info-ligne span:first-child { opacity:.6; }
        .info-ligne span:last-child { font-weight:600; color:var(--dark); }

        .prix-highlight { font-family:'Cormorant Garamond',serif; font-size:28px; color:var(--gold); text-align:center; padding:16px; border-top:1px solid #f0ebe0; }

        /* ── Formulaire ── */
        .form-card { background:white; border-radius:10px; padding:40px; box-shadow:0 2px 16px rgba(0,0,0,.07); flex-grow:1; }

        .form-card h2 { font-family:'Cormorant Garamond',serif; font-size:28px; color:var(--dark); margin-bottom:28px; }

        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }

        .champ { display:flex; flex-direction:column; gap:6px; }
        .champ.full { grid-column:1/-1; }

        .champ label { font-size:12px; text-transform:uppercase; letter-spacing:1px; color:var(--gold); }

        .champ input, .champ textarea {
            padding:12px 14px;
            border:1px solid #e0d8cc;
            border-radius:6px;
            font-family:'Jost',sans-serif;
            font-size:14px;
            outline:none;
            background:#faf7f2;
            transition:border .3s;
        }

        .champ input:focus, .champ textarea:focus { border-color:var(--green); background:white; }
        .champ textarea { resize:vertical; min-height:80px; }

        .btn-valider {
            margin-top:28px;
            width:100%;
            padding:14px;
            background:var(--green);
            color:white;
            border:none;
            border-radius:6px;
            font-family:'Jost',sans-serif;
            font-size:16px;
            cursor:pointer;
            transition:background .3s;
        }
        .btn-valider:hover { background:var(--gold); color:var(--dark); }

        footer { background:var(--dark); color:rgba(255,255,255,.4); text-align:center; padding:24px; font-size:13px; }

        @media(max-width:768px) {
            nav,.page-header { padding-left:20px; padding-right:20px; }
            .content { flex-direction:column; padding:24px 20px; }
            .chambre-card { max-width:100%; min-width:unset; width:100%; }
            .form-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="index.html" class="nav-logo">Mariva Suites</a>
        <div class="nav-right">
            <a href="chambres.php" class="nav-back">← Retour aux chambres</a>
            <form action="logout.php" method="post" style="margin:0;">
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </nav>

    <div class="page-header">
        <p>Espace client</p>
        <h1>📅 Réserver une chambre</h1>
    </div>

    <div class="content">

        <!-- Récap chambre -->
        <div class="chambre-card">
            <div class="chambre-card-header">
                <h3>Chambre <?= htmlspecialchars($chambre['numero']) ?></h3>
                <p style="opacity:.8; font-size:14px;"><?= htmlspecialchars($chambre['type_chambre']) ?></p>
            </div>
            <div class="chambre-card-body">
                <div class="info-ligne">
                    <span>Capacité</span>
                    <span><?= $chambre['capacite'] ?> personnes</span>
                </div>
                <div class="info-ligne">
                    <span>Étage</span>
                    <span>Étage <?= $chambre['etage'] ?></span>
                </div>
                <div class="info-ligne">
                    <span>Statut</span>
                    <span><?= htmlspecialchars($chambre['statut']) ?></span>
                </div>
                <?php if (!empty($chambre['description'])): ?>
                <div class="info-ligne" style="flex-direction:column; gap:6px;">
                    <span>Description</span>
                    <span style="font-size:13px; opacity:.7;"><?= htmlspecialchars($chambre['description']) ?></span>
                </div>
                <?php endif; ?>
            </div>
            <div class="prix-highlight"><?= number_format($chambre['prix_nuit'] / 178, 2) ?> $ / nuit</div>
        </div>

        <!-- Formulaire -->
        <div class="form-card">
            <h2>Vos informations de séjour</h2>

            <form action="valider_reservation.php" method="POST">
                <input type="hidden" name="id_chambre" value="<?= $id_chambre ?>">

                <div class="form-grid">

                    <div class="champ">
                        <label>Date d'arrivée</label>
                        <input type="date" name="date_arrivee"
                               min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="champ">
                        <label>Date de départ</label>
                        <input type="date" name="date_depart"
                               min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                    </div>

                    <div class="champ full">
                        <label>Nombre de personnes (max. <?= $chambre['capacite'] ?>)</label>
                        <input type="number" name="nb_personnes"
                               min="1" max="<?= $chambre['capacite'] ?>" required>
                    </div>

                    <div class="champ full">
                        <label>Observations (optionnel)</label>
                        <textarea name="observations" placeholder="Demandes spéciales, allergies, heure d'arrivée..."></textarea>
                    </div>

                </div>

                <button type="submit" class="btn-valider">✦ Confirmer la réservation</button>

            </form>
        </div>

    </div>

    <footer>&copy; 2024 Mariva Suites — Tous droits réservés.</footer>

</body>
</html>
<?php $conn->close(); ?>