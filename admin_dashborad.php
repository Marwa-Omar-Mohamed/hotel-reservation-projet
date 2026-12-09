
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: acceuil_admin.html");
    exit();
}

$conn = new mysqli(
    "localhost", 
    "root", 
    "", 
    "hotel_reservation"
);
if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

$nb_clients      = $conn->query("SELECT COUNT(*) AS nb FROM client")->fetch_assoc()['nb'];
$nb_chambres     = $conn->query("SELECT COUNT(*) AS nb FROM chambre")->fetch_assoc()['nb'];
$nb_reservations = $conn->query("SELECT COUNT(*) AS nb FROM reservation")->fetch_assoc()['nb'];
$nb_en_attente   = $conn->query("SELECT COUNT(*) AS nb FROM reservation WHERE statut='en attente'")->fetch_assoc()['nb'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mariva Suites — Admin</title>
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

        /* ── NAV ── */
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 60px;
            background: var(--dark);
            color: white;
            border-bottom: 2px solid var(--gold);
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 24px;
            font-weight: 600;
            color: white;
            text-decoration: none;
        }

        .badge-admin-nav {
            background: var(--gold);
            color: var(--dark);
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-email {
            font-size: 13px;
            color: rgba(255,255,255,0.6);
        }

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
            text-decoration: none;
        }
        .btn-logout:hover { background: var(--gold); color: var(--dark); }

        /* ── HEADER ── */
        .page-header {
            background: var(--dark);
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

        /* ── STATS ── */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            background: var(--green);
        }

        .stat-item {
            padding: 24px 30px;
            text-align: center;
            color: white;
            border-right: 1px solid rgba(255,255,255,0.1);
        }

        .stat-item:last-child { border-right: none; }

        .stat-number {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            color: var(--gold);
            display: block;
        }

        .stat-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: .7;
            margin-top: 4px;
        }

        /* ── CARDS ── */
        .content {
            padding: 50px 60px;
            flex-grow: 1;
        }

        .section-label {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            color: var(--dark);
            margin-bottom: 36px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 32px 28px;
            box-shadow: 0 2px 16px rgba(0,0,0,.07);
            transition: transform .3s, box-shadow .3s;
            text-decoration: none;
            color: var(--text);
            display: flex;
            flex-direction: column;
            gap: 12px;
            border-bottom: 3px solid transparent;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 28px rgba(0,0,0,.12);
            border-bottom-color: var(--gold);
        }

        .card-icon { font-size: 32px; }

        .card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            color: var(--dark);
        }

        .card p {
            font-size: 13px;
            opacity: .7;
            line-height: 1.6;
        }

        .card-arrow {
            margin-top: auto;
            font-size: 13px;
            color: var(--gold);
            font-weight: 600;
        }

        /* ── FOOTER ── */
        footer {
            background: var(--dark);
            color: rgba(255,255,255,0.4);
            text-align: center;
            padding: 24px;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            nav, .page-header, .content { padding-left: 20px; padding-right: 20px; }
            .stats-bar { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <!-- NAV -->
    <nav>
        <div class="nav-left">
            <a href="A.html" class="nav-logo">Mariva Suites</a>
            <span class="badge-admin-nav">Admin</span>
        </div>
        <div class="nav-right">
            <span class="nav-email">👤 <?= htmlspecialchars($_SESSION['admin_email']) ?></span>
            <form action="logout.php" method="post" style="margin:0;">
                <button type="submit" class="btn-logout">Déconnexion</button>
            </form>
        </div>
    </nav>

    <!-- HEADER -->
    <div class="page-header">
        <p>Panneau d'administration</p>
        <h1>Tableau de bord ✦</h1>
    </div>

    <!-- STATS -->
    <div class="stats-bar">
        <div class="stat-item">
            <span class="stat-number"><?= $nb_clients ?></span>
            <div class="stat-label">Clients</div>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= $nb_chambres ?></span>
            <div class="stat-label">Chambres</div>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= $nb_reservations ?></span>
            <div class="stat-label">Réservations</div>
        </div>
        <div class="stat-item">
            <span class="stat-number"><?= $nb_en_attente ?></span>
            <div class="stat-label">En attente</div>
        </div>
    </div>

    <!-- ACTIONS -->
    <div class="content">
        <p class="section-label">Gestion</p>
        <h2 class="section-title">Que voulez-vous gérer ?</h2>

        <div class="cards-grid">

            <a href="clients_admin.php" class="card">
                <div class="card-icon">👥</div>
                <h3>Clients</h3>
                <p>Consultez et gérez la liste de tous les clients enregistrés.</p>
                <div class="card-arrow">Gérer les clients →</div>
            </a>

            <a href="chambres_admin.php" class="card">
                <div class="card-icon">🛏️</div>
                <h3>Chambres</h3>
                <p>Ajoutez, modifiez ou supprimez les chambres et suites.</p>
                <div class="card-arrow">Gérer les chambres →</div>
            </a>

            <a href="reservations_admin.php" class="card">
                <div class="card-icon">📋</div>
                <h3>Réservations</h3>
                <p>Suivez toutes les réservations, changez leurs statuts.</p>
                <div class="card-arrow">Gérer les réservations →</div>
            </a>

        </div>
    </div>

    <footer>
        &copy; 2026 Mariva Suites — Panneau d'administration
    </footer>

</body>
</html>